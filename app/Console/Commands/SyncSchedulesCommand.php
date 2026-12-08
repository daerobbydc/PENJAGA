<?php

namespace App\Console\Commands;

use App\Services\ScheduleImportService;
use Illuminate\Console\Command;

class SyncSchedulesCommand extends Command
{
    protected $signature = 'schedules:sync {--file= : Path to schedule excel file} {--prodi= : Target prodi code}';

    protected $description = 'Import and synchronize schedules from Excel file';

    public function handle(ScheduleImportService $service): int
    {
        $file = $this->option('file') ?: base_path('jadwal semeter ganjil 2026-2027.xlsx');
        $prodi = $this->option('prodi');

        $this->info("Starting schedule synchronization from: {$file}");

        try {
            $results = $service->importFromFile($file, $prodi);
            $this->table(['Prodi', 'Total Jadwal Terpetakan'], array_map(fn ($k, $v) => [$k, $v], array_keys($results), array_values($results)));
            $this->info('Synchronization completed successfully!');

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
