<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:backup-database';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sauvegarde la base de données';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        /*
            $db = config('database.connections.mysql');
            $backupPath = storage_path('app/backups');
            if (!is_dir($backupPath)) {
                mkdir($backupPath, 0777, true);
            }
            $file = $backupPath . '/backup-' . date('Y-m-d_H-i-s') . '.sql';
            $command = sprintf(
                'mysqldump -h%s -P%s -u%s -p%s %s > %s',
                $db['host'],
                $db['port'],
                $db['username'],
                $db['password'],
                $db['database'],
                $file
            );
            system($command, $result);
            if ($result === 0) {
                $this->info("Sauvegarde effectuée : $file");
            } else {
                $this->error("Erreur lors de la sauvegarde");
            }
            return $result;
        */
    }
}
