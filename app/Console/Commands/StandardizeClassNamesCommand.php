<?php

namespace App\Console\Commands;

use App\Models\Jadwal;
use App\Models\KelasKuliah;
use App\Services\ConflictDetectorService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class StandardizeClassNamesCommand extends Command
{
    protected $signature = 'classes:standardize {--dry-run : Only show changes without executing}';

    protected $description = 'Standardize class names to R1-[Sem][A/B] (max 5 chars) for SIAKAD and PDDikti compliance';

    public function handle(ConflictDetectorService $detector): int
    {
        $isDryRun = $this->option('dry-run');
        $classes = KelasKuliah::with('prodi')->orderBy('prodi_id')->orderBy('semester')->orderBy('nama_kelas')->get();

        $this->info('Scanning '.$classes->count().' classes in master data...');
        $rows = [];

        DB::beginTransaction();
        try {
            foreach ($classes as $c) {
                $pfx = ($c->sistem_kuliah === 2) ? 'R2' : (($c->sistem_kuliah === 3) ? 'R3' : 'R1');
                $sem = $c->semester ?: 1;
                $suffix = (preg_match('/\bB\b|B$/i', $c->nama_kelas)) ? 'B' : 'A';

                $newName = "{$pfx}-{$sem}{$suffix}";
                $oldName = $c->nama_kelas;

                $jadwalCount = Jadwal::where('prodi_id', $c->prodi_id)->where('nama_kelas', $oldName)->count();

                $rows[] = [
                    $c->prodi?->kode ?? 'PRODI',
                    $oldName,
                    $newName,
                    strlen($newName).' chars',
                    $jadwalCount.' sesi',
                ];

                if (! $isDryRun) {
                    // Update KelasKuliah
                    $c->update(['nama_kelas' => $newName]);

                    // Update Jadwal
                    Jadwal::where('prodi_id', $c->prodi_id)
                        ->where('nama_kelas', $oldName)
                        ->update(['nama_kelas' => $newName]);
                }
            }

            // Also check any orphan jadwals that didn't match master classes
            $orphanJadwals = Jadwal::where('nama_kelas', 'like', '% %')->get();
            foreach ($orphanJadwals as $j) {
                $pfx = ($j->sistem_kuliah === 2) ? 'R2' : (($j->sistem_kuliah === 3) ? 'R3' : 'R1');
                $semMatch = [];
                preg_match('/(\d+)/', $j->nama_kelas, $semMatch);
                $sem = $semMatch[1] ?? ($j->mataKuliah?->semester ?? 1);
                $suffix = (preg_match('/\bB\b|B$/i', $j->nama_kelas)) ? 'B' : 'A';
                $newName = "{$pfx}-{$sem}{$suffix}";

                if (! $isDryRun) {
                    $j->update(['nama_kelas' => $newName]);
                }
            }

            if ($isDryRun) {
                DB::rollBack();
                $this->warn("\n[DRY RUN] No changes were written to the database.");
            } else {
                DB::commit();
                $this->info("\nDatabase successfully updated!");

                // Refresh conflict detection with new names
                $this->info('Recalculating schedule conflict analysis...');
                $detector->detectAll();
            }

            $this->table(['Prodi', 'Nama Kelas Lama', 'Nama Kelas Baru', 'Panjang', 'Jumlah Jadwal'], $rows);

            return self::SUCCESS;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Failed to standardize class names: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
