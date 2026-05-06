<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class BackupRestoreService
{
    public function createDatabaseBackup(): string
    {
        $databasePath = database_path('database.sqlite');

        if (! File::exists($databasePath)) {
            throw new RuntimeException('Database SQLite tidak ditemukan.');
        }

        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $backupName = 'nozata_backup_'.now()->format('Ymd_His').'_'.Str::random(6).'.sqlite';
        $backupPath = $backupDir.DIRECTORY_SEPARATOR.$backupName;
        File::copy($databasePath, $backupPath);

        return $backupName;
    }

    public function restoreDatabaseBackup(string $filename): void
    {
        $backupPath = storage_path('app/backups'.DIRECTORY_SEPARATOR.$filename);
        $databasePath = database_path('database.sqlite');

        if (! File::exists($backupPath)) {
            throw new RuntimeException('File backup tidak ditemukan.');
        }

        File::copy($backupPath, $databasePath);
    }
}
