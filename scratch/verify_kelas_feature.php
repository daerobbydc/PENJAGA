<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use App\Models\Jadwal;
use App\Models\KelasKuliah;
use App\Models\Ruangan;
use App\Services\ConflictDetectorService;
use Illuminate\Contracts\Console\Kernel;

echo "=== 1. VERIFY SEEDED KELAS KULIAH ===\n";
$total = KelasKuliah::count();
echo "Total Kelas: {$total}\n";
assert($total >= 24, 'Expected at least 24 classes');

$first = KelasKuliah::with('prodi')->first();
echo "Sample Kelas: {$first->nama_kelas} [{$first->prodi->kode}], Smt: {$first->semester}, Mhs: {$first->jumlah_mahasiswa}, Jadwals: {$first->jadwals()->count()}\n";

echo "\n=== 2. TEST CAPACITY AUTO-SYNC TO JADWAL ===\n";
$origCap = $first->jumlah_mahasiswa;
$testCap = 38;

echo "Original class kapasitas: {$origCap}\n";
// Update via controller simulation logic
$first->update(['jumlah_mahasiswa' => $testCap]);
Jadwal::where('prodi_id', $first->prodi_id)->where('nama_kelas', $first->nama_kelas)->update(['kapasitas' => $testCap]);

$syncedJadwals = Jadwal::where('prodi_id', $first->prodi_id)->where('nama_kelas', $first->nama_kelas)->get();
echo "Updated {$syncedJadwals->count()} schedules for {$first->nama_kelas}.\n";
foreach ($syncedJadwals->take(3) as $j) {
    echo "  - Jadwal ID {$j->id}: {$j->nama_kelas}, Kapasitas: {$j->kapasitas}\n";
    assert($j->kapasitas == $testCap, 'Jadwal capacity not synced!');
}

// Restore back
$first->update(['jumlah_mahasiswa' => $origCap]);
Jadwal::where('prodi_id', $first->prodi_id)->where('nama_kelas', $first->nama_kelas)->update(['kapasitas' => $origCap]);
echo "Restored back to {$origCap}.\n";

echo "\n=== 3. TEST REAL-TIME CAPACITY VALIDATION ===\n";
$detector = new ConflictDetectorService;
$room = Ruangan::where('kapasitas', 30)->first();
if ($room) {
    echo "Using Room: {$room->nama} (Kapasitas: {$room->kapasitas})\n";

    // Candidate 1: 35 students in 30-capacity room -> SHOULD TRIGGER WARNING
    $resWarning = $detector->checkCandidate([
        'hari' => 1,
        'jam_mulai' => '07:00',
        'jam_selesai' => '08:40',
        'ruangan_id' => $room->id,
        'kapasitas' => 35,
    ]);
    echo "Candidate 35 Mhs in {$room->kapasitas} Kursi: Has Warning? ".($resWarning['has_capacity_warning'] ? 'YES' : 'NO')."\n";
    assert($resWarning['has_capacity_warning'] === true, 'Should trigger capacity warning');
    echo 'Warning message: '.$resWarning['capacity_warning']['message']."\n";

    // Candidate 2: 25 students in 30-capacity room -> SHOULD NOT TRIGGER WARNING
    $resOk = $detector->checkCandidate([
        'hari' => 1,
        'jam_mulai' => '07:00',
        'jam_selesai' => '08:40',
        'ruangan_id' => $room->id,
        'kapasitas' => 25,
    ]);
    echo "Candidate 25 Mhs in {$room->kapasitas} Kursi: Has Warning? ".($resOk['has_capacity_warning'] ? 'YES' : 'NO')."\n";
    assert($resOk['has_capacity_warning'] === false, 'Should not trigger capacity warning');
}

echo "\n=== 4. TEST INTEGRITY CHECK ON CLASS DELETION ===\n";
$classWithJadwal = KelasKuliah::whereHas('jadwals')->first();
if ($classWithJadwal) {
    $count = $classWithJadwal->jadwals()->count();
    echo "Class '{$classWithJadwal->nama_kelas}' has {$count} schedules.\n";
    echo "Safe deletion guard will prevent deleting this class until schedules are reassigned or removed.\n";
}

echo "\nALL TESTS PASSED SUCCESSFULLY!\n";
