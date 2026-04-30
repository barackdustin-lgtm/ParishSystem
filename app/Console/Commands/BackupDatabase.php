<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    protected $signature = 'backup:run';
    protected $description = 'Backup Database';

    public function handle()
    {
        $fileName = 'backup_' . date('Y_m_d_H_i_s') . '.sql';
        $path = storage_path('app/backups/' . $fileName);

        $command = "\"database/mysql/bin/mysqldump\" -u root parish_system > \"$path\"";

        exec($command);

        $this->info('Backup created: ' . $fileName);
    }
}