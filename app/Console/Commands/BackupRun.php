<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupRun extends Command
{
    protected $signature = 'backup:run {--keep=14 : Number of backups to retain}';

    protected $description = 'Zip the database dump and all uploaded/private files into storage/backups';

    public function handle(): int
    {
        $dir = storage_path('backups');
        if (! is_dir($dir)) {
            mkdir($dir, 0750, true);
        }

        $file = $dir.'/backup-'.now()->format('Ymd-His').'.zip';
        $zip = new ZipArchive;
        if ($zip->open($file, ZipArchive::CREATE) !== true) {
            $this->error('Cannot create '.$file);

            return self::FAILURE;
        }

        $this->addDatabase($zip);
        $this->addDirectory($zip, storage_path('app/public'), 'files/public');
        $this->addDirectory($zip, public_path('storage'), 'files/public-disk', true);
        $this->addDirectory($zip, storage_path('app/private'), 'files/private');
        $zip->close();

        $backups = glob($dir.'/backup-*.zip') ?: [];
        rsort($backups);
        foreach (array_slice($backups, (int) $this->option('keep')) as $old) {
            @unlink($old);
        }

        $this->info('Backup written: '.$file.' ('.round(filesize($file) / 1024).' KB)');
        $this->warn('Copy this file off the server (download it or sync it to cloud storage); a backup on the same disk is not disaster recovery.');

        return self::SUCCESS;
    }

    private function addDatabase(ZipArchive $zip): void
    {
        $conn = config('database.default');
        $cfg = config("database.connections.{$conn}");

        if ($cfg['driver'] === 'sqlite' && is_file($cfg['database'])) {
            $zip->addFile($cfg['database'], 'database.sqlite');

            return;
        }

        if (in_array($cfg['driver'], ['mysql', 'mariadb'], true)) {
            $process = new Process([
                'mysqldump', '--single-transaction', '--no-tablespaces',
                '-h', $cfg['host'], '-P', (string) $cfg['port'], '-u', $cfg['username'], $cfg['database'],
            ], null, ['MYSQL_PWD' => $cfg['password']]);
            $process->setTimeout(300);

            try {
                $process->run();
            } catch (\Throwable $e) {
                $this->warn('mysqldump could not run; database NOT included: '.$e->getMessage());

                return;
            }

            if ($process->isSuccessful()) {
                $zip->addFromString('database.sql', $process->getOutput());

                return;
            }
            $this->warn('mysqldump failed; database NOT included: '.trim($process->getErrorOutput()));
        }
    }

    private function addDirectory(ZipArchive $zip, string $path, string $prefix, bool $skipLinks = false): void
    {
        if (! is_dir($path) || ($skipLinks && is_link($path))) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $item) {
            if ($item->isFile() && $item->getFilename() !== '.gitignore') {
                $zip->addFile($item->getPathname(), $prefix.'/'.substr($item->getPathname(), strlen($path) + 1));
            }
        }
    }
}
