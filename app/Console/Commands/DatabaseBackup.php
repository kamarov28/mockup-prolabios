<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DatabaseBackup extends Command
{
    protected $signature = 'backup:database';

    protected $aliases = ['db:backup'];

    protected $description = 'Create a compressed database backup and clean old backups';

    /** Number of most-recent backups to keep; older files are deleted */
    private const BACKUP_RETENTION_COUNT = 7;

    public function handle(): int
    {
        $db = config('database.connections.mysql');
        $timestamp = now()->format('Y-m-d-His');
        $filename = "prolabios-{$timestamp}.sql";
        $tempPath = storage_path("app/backup/{$filename}");

        if (! is_dir(storage_path('app/backup'))) {
            mkdir(storage_path('app/backup'), 0755, true);
        }

        $cnfFile = tempnam(sys_get_temp_dir(), 'mycnf_');
        $cnfContent = "[mysqldump]\n"
            .'host = "'.addcslashes((string) ($db['host'] ?? '127.0.0.1'), '"\\')."\"\n"
            .'user = "'.addcslashes((string) ($db['username'] ?? ''), '"\\')."\"\n"
            .'password = "'.addcslashes((string) ($db['password'] ?? ''), '"\\')."\"\n";

        if (! empty($db['port'])) {
            $cnfContent .= 'port = "'.addcslashes((string) $db['port'], '"\\')."\"\n";
        }

        $exitCode = 1;
        try {
            file_put_contents($cnfFile, $cnfContent);

            $dumpBinary = $this->getMysqldumpBinary();
            $nullDevice = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';

            $command = sprintf(
                '%s --defaults-extra-file=%s --single-transaction --quick --lock-tables=false %s > %s 2>%s',
                escapeshellarg($dumpBinary),
                escapeshellarg($cnfFile),
                escapeshellarg((string) $db['database']),
                escapeshellarg($tempPath),
                $nullDevice
            );

            exec($command, $output, $exitCode);
        } finally {
            if ($cnfFile && file_exists($cnfFile)) {
                @unlink($cnfFile);
            }
        }

        if ($exitCode !== 0 || ! file_exists($tempPath) || filesize($tempPath) === 0) {
            @unlink($tempPath);
            $this->error('Database backup failed!');
            Log::channel('backup')->error('Database backup failed', [
                'exit_code' => $exitCode,
                'timestamp' => now(),
            ]);

            return 1;
        }

        $gzPath = "{$tempPath}.gz";
        $compressed = $this->compressWithGzip($tempPath, $gzPath);
        if ($compressed) {
            @unlink($tempPath);
        }

        $finalFile = ($compressed && file_exists($gzPath)) ? $gzPath : $tempPath;
        $size = round((filesize($finalFile) ?: 0) / 1024 / 1024, 2);

        $this->info('Backup created: '.basename($finalFile)." ({$size} MB)");

        Log::channel('backup')->info('Database backup created', [
            'file' => basename($finalFile),
            'size_mb' => $size,
            'timestamp' => now(),
        ]);

        $this->cleanupOldBackups();

        return 0;
    }

    protected function getMysqldumpBinary(): string
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $laragonMatches = glob('C:/laragon/bin/mysql/*/bin/mysqldump.exe') ?: [];
            if (! empty($laragonMatches) && file_exists($laragonMatches[0])) {
                return $laragonMatches[0];
            }
            $xampp = 'C:/xampp/mysql/bin/mysqldump.exe';
            if (file_exists($xampp)) {
                return $xampp;
            }
        }

        return 'mysqldump';
    }

    protected function compressWithGzip(string $source, string $destination): bool
    {
        if (function_exists('gzopen')) {
            $fpIn = fopen($source, 'rb');
            $fpOut = gzopen($destination, 'wb9');
            if ($fpIn && $fpOut) {
                while (! feof($fpIn)) {
                    $chunk = fread($fpIn, 1024 * 512);
                    if ($chunk !== false) {
                        gzwrite($fpOut, $chunk);
                    }
                }
                fclose($fpIn);
                gzclose($fpOut);

                return true;
            }
            if ($fpIn) {
                fclose($fpIn);
            }
            if ($fpOut) {
                gzclose($fpOut);
            }
        }

        exec('gzip -c '.escapeshellarg($source).' > '.escapeshellarg($destination));

        return file_exists($destination) && filesize($destination) > 0;
    }

    private function cleanupOldBackups(): void
    {
        $files = glob(storage_path('app/backup/prolabios-*.sql*')) ?: [];

        if (count($files) <= self::BACKUP_RETENTION_COUNT) {
            return;
        }

        usort($files, fn ($a, $b) => filemtime($a) <=> filemtime($b));

        $toDelete = array_slice($files, 0, count($files) - self::BACKUP_RETENTION_COUNT);

        foreach ($toDelete as $file) {
            if (@unlink($file)) {
                $this->warn('Deleted old backup: '.basename($file));
            }
        }
    }
}
