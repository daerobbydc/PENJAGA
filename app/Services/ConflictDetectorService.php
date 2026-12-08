<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\KelasKuliah;
use App\Models\Ruangan;

class ConflictDetectorService
{
    /**
     * Detect conflicts across all schedules in database
     */
    public function detectAll(): int
    {
        $all = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi'])->get();
        $conflictCount = 0;

        // Reset conflict & joint class status
        foreach ($all as $item) {
            $item->has_conflict = false;
            $item->conflict_reasons = [];
            $item->is_joint_class = false;
            $item->joint_class_info = [];
        }

        // Check each pair
        $n = count($all);
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $a = $all[$i];
                $b = $all[$j];

                // Must be on the same day
                if ($a->hari !== $b->hari) {
                    continue;
                }

                // Check time overlap
                if (! $this->isTimeOverlapping($a->jam_mulai, $a->jam_selesai, $b->jam_mulai, $b->jam_selesai)) {
                    continue;
                }

                // Check for intentional Joint Class (Kelas Gabungan Lintas Prodi)
                $hasGabungWord = str_contains(mb_strtolower(($a->raw_ruang ?? '').' '.($b->raw_ruang ?? '')), 'gabung');
                $sameLecturer = ($a->dosen_id && $b->dosen_id && $a->dosen_id === $b->dosen_id);
                $sameRoom = ($a->ruangan_id && $b->ruangan_id && $a->ruangan_id === $b->ruangan_id);
                $isVirtualOrJointRoom = in_array($a->ruangan?->kode_siakad, ['13', '20']) || in_array($b->ruangan?->kode_siakad, ['13', '20']);

                // Joint Class Condition: Same Lecturer AND (Same Room OR Room 20 OR 'gabung' noted in Excel)
                if ($sameLecturer && ($sameRoom || $hasGabungWord || $isVirtualOrJointRoom)) {
                    $a->is_joint_class = true;
                    $b->is_joint_class = true;

                    $ruangNama = $a->ruangan?->nama ?? $b->ruangan?->nama ?? $a->raw_ruang ?? 'Ruang Bersama';
                    $infoA = "Kelas Gabungan bersama {$b->nama_kelas} [{$b->prodi?->kode}] di {$ruangNama}";
                    $infoB = "Kelas Gabungan bersama {$a->nama_kelas} [{$a->prodi?->kode}] di {$ruangNama}";

                    $infosA = $a->joint_class_info ?? [];
                    $infosA[] = $infoA;
                    $a->joint_class_info = array_values(array_unique($infosA));

                    $infosB = $b->joint_class_info ?? [];
                    $infosB[] = $infoB;
                    $b->joint_class_info = array_values(array_unique($infosB));

                    // Joint class is intentional, not a conflict!
                    continue;
                }

                // 1. Room Clash (Skip Online '13' and Gabung '20')
                if ($sameRoom) {
                    $ruangKode = $a->ruangan?->kode_siakad;
                    if ($ruangKode !== '13' && $ruangKode !== '20') {
                        $mkB = $b->mataKuliah?->nama_mk ?: ($b->raw_mk ?: 'MK tidak diketahui');
                        $mkA = $a->mataKuliah?->nama_mk ?: ($a->raw_mk ?: 'MK tidak diketahui');

                        $reasonA = "Bentrok Ruangan ({$a->ruangan?->nama}) dengan {$b->nama_kelas} – {$mkB} [{$b->jam_mulai}-{$b->jam_selesai}]";
                        $reasonB = "Bentrok Ruangan ({$b->ruangan?->nama}) dengan {$a->nama_kelas} – {$mkA} [{$a->jam_mulai}-{$a->jam_selesai}]";

                        $a->has_conflict = true;
                        $reasonsA = $a->conflict_reasons ?? [];
                        $reasonsA[] = $reasonA;
                        $a->conflict_reasons = array_values(array_unique($reasonsA));

                        $b->has_conflict = true;
                        $reasonsB = $b->conflict_reasons ?? [];
                        $reasonsB[] = $reasonB;
                        $b->conflict_reasons = array_values(array_unique($reasonsB));
                    }
                }

                // 2. Real Lecturer Clash (Same Lecturer in different rooms / overlapping different courses)
                if ($sameLecturer) {
                    $roomDescA = $a->ruangan?->nama ?: ($a->raw_ruang ?: 'Ruang tidak terdefinisi');
                    $roomDescB = $b->ruangan?->nama ?: ($b->raw_ruang ?: 'Ruang tidak terdefinisi');
                    $mkB = $b->mataKuliah?->nama_mk ?: ($b->raw_mk ?: 'MK tidak diketahui');
                    $mkA = $a->mataKuliah?->nama_mk ?: ($a->raw_mk ?: 'MK tidak diketahui');

                    $reasonA = "Bentrok Dosen ({$a->dosen?->nama}) – mengajar {$b->nama_kelas} ({$mkB}) pada {$b->jam_mulai}-{$b->jam_selesai} di {$roomDescB}";
                    $reasonB = "Bentrok Dosen ({$b->dosen?->nama}) – mengajar {$a->nama_kelas} ({$mkA}) pada {$a->jam_mulai}-{$a->jam_selesai} di {$roomDescA}";

                    $a->has_conflict = true;
                    $reasonsA = $a->conflict_reasons ?? [];
                    $reasonsA[] = $reasonA;
                    $a->conflict_reasons = array_values(array_unique($reasonsA));

                    $b->has_conflict = true;
                    $reasonsB = $b->conflict_reasons ?? [];
                    $reasonsB[] = $reasonB;
                    $b->conflict_reasons = array_values(array_unique($reasonsB));
                }
            }
        }

        // Save updated items
        foreach ($all as $item) {
            if ($item->isDirty(['has_conflict', 'conflict_reasons', 'is_joint_class', 'joint_class_info'])) {
                $item->save();
            }
            if ($item->has_conflict) {
                $conflictCount++;
            }
        }

        return $conflictCount;
    }

    /**
     * Check conflicts for a candidate schedule in real-time
     */
    public function checkCandidate(array $data, ?int $ignoreId = null): array
    {
        $hari = (int) ($data['hari'] ?? 0);
        $jamMulai = trim($data['jam_mulai'] ?? '');
        $jamSelesai = trim($data['jam_selesai'] ?? '');
        $dosenId = ! empty($data['dosen_id']) ? (int) $data['dosen_id'] : null;
        $ruanganId = ! empty($data['ruangan_id']) ? (int) $data['ruangan_id'] : null;
        $prodiId = ! empty($data['prodi_id']) ? (int) $data['prodi_id'] : null;
        $namaKelas = trim($data['nama_kelas'] ?? '');

        if (! $hari || ! $jamMulai || ! $jamSelesai || (! $dosenId && ! $ruanganId && ! $namaKelas)) {
            return [
                'checked' => false,
                'has_conflict' => false,
                'conflicts' => [],
                'is_joint_class' => false,
                'joint_info' => [],
            ];
        }

        $query = Jadwal::with(['mataKuliah', 'dosen', 'ruangan', 'prodi'])
            ->where('hari', $hari);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        $existingList = $query->get();

        $conflicts = [];
        $jointInfo = [];
        $isJointClass = false;

        foreach ($existingList as $b) {
            if (! $this->isTimeOverlapping($jamMulai, $jamSelesai, $b->jam_mulai, $b->jam_selesai)) {
                continue;
            }

            $sameLecturer = ($dosenId && $b->dosen_id && $dosenId === (int) $b->dosen_id);
            $sameRoom = ($ruanganId && $b->ruangan_id && $ruanganId === (int) $b->ruangan_id);
            $isVirtualOrJointRoom = in_array($b->ruangan?->kode_siakad, ['13', '20']);
            $hasGabungWord = str_contains(mb_strtolower(($b->raw_ruang ?? '')), 'gabung');

            // 1. Check for intentional Joint Class (Kelas Gabungan Lintas Prodi)
            if ($sameLecturer && ($sameRoom || $hasGabungWord || $isVirtualOrJointRoom)) {
                $isJointClass = true;
                $ruangNama = $b->ruangan?->nama ?? $b->raw_ruang ?? 'Ruang Bersama';
                $jointInfo[] = "Kelas Gabungan bersama {$b->nama_kelas} [{$b->prodi?->kode}] di {$ruangNama} ({$b->jam_mulai} - {$b->jam_selesai})";

                continue;
            }

            // 2. Room Clash (Skip Online '13' and Gabung '20')
            if ($sameRoom) {
                $ruangKode = $b->ruangan?->kode_siakad;
                if ($ruangKode !== '13' && $ruangKode !== '20') {
                    $mkB = $b->mataKuliah?->nama_mk ?: ($b->raw_mk ?: 'Mata Kuliah');
                    $conflicts[] = [
                        'type' => 'ruangan',
                        'title' => "Bentrok Ruangan ({$b->ruangan?->nama})",
                        'message' => "Ruang {$b->ruangan?->nama} sudah digunakan oleh kelas {$b->nama_kelas} – {$mkB} [{$b->prodi?->kode}] pukul {$b->jam_mulai} - {$b->jam_selesai}.",
                        'ruangan' => $b->ruangan?->nama,
                        'kelas' => $b->nama_kelas,
                        'mata_kuliah' => $mkB,
                        'prodi' => $b->prodi?->kode,
                        'waktu' => "{$b->jam_mulai} - {$b->jam_selesai}",
                    ];
                }
            }

            // 3. Real Lecturer Clash
            if ($sameLecturer) {
                $roomDesc = $b->ruangan?->nama ?: ($b->raw_ruang ?: 'Ruang tidak terdefinisi');
                $mkB = $b->mataKuliah?->nama_mk ?: ($b->raw_mk ?: 'Mata Kuliah');
                $conflicts[] = [
                    'type' => 'dosen',
                    'title' => "Bentrok Dosen ({$b->dosen?->nama})",
                    'message' => "Dosen {$b->dosen?->nama} sedang mengajar kelas {$b->nama_kelas} – {$mkB} di {$roomDesc} [{$b->prodi?->kode}] pukul {$b->jam_mulai} - {$b->jam_selesai}.",
                    'dosen' => $b->dosen?->nama,
                    'kelas' => $b->nama_kelas,
                    'mata_kuliah' => $mkB,
                    'ruangan' => $roomDesc,
                    'prodi' => $b->prodi?->kode,
                    'waktu' => "{$b->jam_mulai} - {$b->jam_selesai}",
                ];
            }

            // 4. Student Class Overlap (same class in same prodi has 2 lectures at same time)
            if ($namaKelas && $prodiId && (int) $b->prodi_id === $prodiId && strcasecmp(trim($b->nama_kelas), $namaKelas) === 0) {
                $mkB = $b->mataKuliah?->nama_mk ?: ($b->raw_mk ?: 'Mata Kuliah');
                $conflicts[] = [
                    'type' => 'kelas',
                    'title' => "Bentrok Jadwal Kelas ({$namaKelas})",
                    'message' => "Kelas {$namaKelas} sudah memiliki jadwal mata kuliah {$mkB} pada jam {$b->jam_mulai} - {$b->jam_selesai}.",
                    'kelas' => $namaKelas,
                    'mata_kuliah' => $mkB,
                    'waktu' => "{$b->jam_mulai} - {$b->jam_selesai}",
                ];
            }
        }

        // 5. Room Capacity Validation
        $capacityWarning = null;
        if ($ruanganId) {
            $ruang = Ruangan::find($ruanganId);
            $targetKapasitas = ! empty($data['kapasitas']) ? (int) $data['kapasitas'] : 0;

            if (! $targetKapasitas && $namaKelas && $prodiId) {
                $targetKapasitas = (int) KelasKuliah::where('prodi_id', $prodiId)
                    ->where('nama_kelas', $namaKelas)
                    ->value('jumlah_mahasiswa');
            }

            if ($ruang && $ruang->kapasitas > 0 && $targetKapasitas > 0) {
                if (! in_array($ruang->kode_siakad, ['13', '20'])) {
                    if ($targetKapasitas > $ruang->kapasitas) {
                        $diff = $targetKapasitas - $ruang->kapasitas;
                        $capacityWarning = [
                            'type' => 'kapasitas',
                            'severity' => 'warning',
                            'title' => "Kapasitas Melebihi Ruangan ({$ruang->nama})",
                            'message' => "Jumlah mahasiswa ({$targetKapasitas} orang) melebihi kapasitas ruangan {$ruang->nama} ({$ruang->kapasitas} kursi). Kurang {$diff} kursi.",
                            'ruangan' => $ruang->nama,
                            'kapasitas_ruang' => $ruang->kapasitas,
                            'jumlah_mahasiswa' => $targetKapasitas,
                            'kurang_kursi' => $diff,
                        ];
                        $conflicts[] = $capacityWarning;
                    }
                }
            }
        }

        $hardConflicts = array_filter($conflicts, fn ($c) => ($c['type'] ?? '') !== 'kapasitas');

        return [
            'checked' => true,
            'has_conflict' => count($hardConflicts) > 0,
            'has_capacity_warning' => $capacityWarning !== null,
            'capacity_warning' => $capacityWarning,
            'conflicts' => $conflicts,
            'is_joint_class' => $isJointClass,
            'joint_info' => array_values(array_unique($jointInfo)),
        ];
    }

    public function isTimeOverlapping(string $startA, string $endA, string $startB, string $endB): bool
    {
        if (! $startA || ! $endA || ! $startB || ! $endB) {
            return false;
        }

        $toMinutes = function (string $t) {
            $t = str_replace('.', ':', trim($t));
            $parts = explode(':', $t);
            if (count($parts) < 2) {
                return 0;
            }

            return ((int) ($parts[0] ?? 0)) * 60 + ((int) ($parts[1] ?? 0));
        };

        $minStartA = $toMinutes($startA);
        $minEndA = $toMinutes($endA);
        $minStartB = $toMinutes($startB);
        $minEndB = $toMinutes($endB);

        if ($minStartA >= $minEndA || $minStartB >= $minEndB) {
            return false;
        }

        return ($minStartA < $minEndB) && ($minStartB < $minEndA);
    }
}
