<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DatabaseBackup extends Command
{
    protected $signature = 'backup:database';
    protected $description = 'Daily database backup (SQL dump)';

    public function handle()
    {
        $filename = 'db-' . now()->format('Y-m-d-His') . '.sql';
        $path = storage_path("app/backups");

        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        $fullPath = $path . '/' . $filename;

        // Note: For SQLite, we just copy the file. For MySQL, we'd use mysqldump.
        $connection = config('database.default');
        if ($connection === 'sqlite') {
            copy(config('database.connections.sqlite.database'), $fullPath);
        } else {
            $user = config('database.connections.mysql.username');
            $pass = config('database.connections.mysql.password');
            $db = config('database.connections.mysql.database');
            exec("mysqldump -u{$user} -p'{$pass}' {$db} > {$fullPath}");
        }

        exec("gzip {$fullPath}");

        // Delete backups older than 7 days
        $files = Storage::disk('local')->files('backups');
        foreach ($files as $file) {
            if (Storage::disk('local')->lastModified($file) < now()->subDays(7)->timestamp) {
                Storage::disk('local')->delete($file);
            }
        }

        $this->info("Backup completed: {$filename}.gz");
    }
}
