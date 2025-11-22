<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database';
    protected $description = 'Create a backup of the database';

    public function handle()
    {
        $this->info('Creating database backup...');

        $filename = 'backup_' . Carbon::now()->format('Y_m_d_His') . '.sql';
        $path = storage_path('app/backups/' . $filename);

        // Ensure backup directory exists
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $db = config('database.connections.mysql');
        $command = sprintf(
            'mysqldump -h%s -u%s -p%s %s > %s',
            $db['host'],
            $db['username'],
            $db['password'],
            $db['database'],
            $path
        );

        $returnVar = null;
        $output = null;
        exec($command, $output, $returnVar);

        if ($returnVar === 0) {
            // Compress the backup
            $compressedPath = $path . '.gz';
            exec('gzip ' . $path);

            // Upload to cloud storage (optional)
            if (config('backup.cloud_enabled')) {
                $cloudPath = 'backups/' . $filename . '.gz';
                Storage::disk('s3')->put($cloudPath, file_get_contents($compressedPath));
            }

            // Clean up old backups (keep only last 7 days)
            $this->cleanOldBackups();

            $this->info('Database backup created successfully: ' . $filename . '.gz');
        } else {
            $this->error('Database backup failed!');
        }

        return $returnVar === 0 ? Command::SUCCESS : Command::FAILURE;
    }

    private function cleanOldBackups()
    {
        $backupPath = storage_path('app/backups');
        $files = glob($backupPath . '/*.gz');

        foreach ($files as $file) {
            if (filemtime($file) < now()->subDays(7)->getTimestamp()) {
                unlink($file);
            }
        }
    }
}
