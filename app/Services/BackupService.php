<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupService
{
    /**
     * Create a zip archive containing the database dump and public media.
     *
     * @return string absolute path of the created archive
     */
    public function backup(?string $directory = null, int $keep = 14): string
    {
        $directory = $directory ?? storage_path('app/backups');
        File::ensureDirectoryExists($directory);

        $driver = (string) config('database.default');
        $connection = (array) config("database.connections.{$driver}", []);
        $databaseDriver = (string) ($connection['driver'] ?? $driver);
        $tempFile = tempnam(sys_get_temp_dir(), 'aero-backup-');

        if ($tempFile === false) {
            throw new RuntimeException('Tidak dapat membuat berkas sementara untuk backup.');
        }

        try {
            [$databaseEntry, $manifest] = $this->dumpDatabase($databaseDriver, $connection, $tempFile);

            $zipPath = $directory.DIRECTORY_SEPARATOR.'backup-'.now()->format('Ymd-His').'.zip';
            $zip = new ZipArchive;

            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException("Tidak dapat membuka arsip backup: {$zipPath}");
            }

            $zip->addFile($tempFile, $databaseEntry);
            $zip->addFromString(
                'manifest.json',
                (string) json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            );

            $mediaRoot = Storage::disk('public')->path('');

            if (is_dir($mediaRoot)) {
                $prefixLength = strlen(rtrim($mediaRoot, DIRECTORY_SEPARATOR)) + 1;

                foreach (Storage::disk('public')->allFiles() as $relativePath) {
                    $absolutePath = Storage::disk('public')->path($relativePath);

                    if (is_file($absolutePath)) {
                        $zip->addFile($absolutePath, 'storage/'.str_replace('\\', '/', substr($absolutePath, $prefixLength)));
                    }
                }
            }

            $zip->close();
        } finally {
            if (is_file($tempFile)) {
                @unlink($tempFile);
            }
        }

        $this->prune($directory, $keep);

        return $zipPath;
    }

    /**
     * @param  array<string, mixed>  $connection
     * @return array{0: string, 1: array<string, mixed>}
     */
    private function dumpDatabase(string $driver, array $connection, string $tempFile): array
    {
        if ($driver === 'sqlite') {
            $databasePath = (string) ($connection['database'] ?? '');

            if ($databasePath === ':memory:' || ! is_file($databasePath)) {
                throw new RuntimeException('Database SQLite tidak ditemukan atau berjalan di memori.');
            }

            File::copy($databasePath, $tempFile);

            return ['database.sqlite', [
                'created_at' => now()->toIso8601String(),
                'driver' => 'sqlite',
                'database' => 'database.sqlite',
            ]];
        }

        if ($driver === 'mysql' || $driver === 'mariadb') {
            $this->runDump([
                'mysqldump',
                '--host='.($connection['host'] ?? '127.0.0.1'),
                '--port='.(string) ($connection['port'] ?? '3306'),
                '--user='.($connection['username'] ?? 'root'),
                '--single-transaction',
                '--routines',
                '--skip-comments',
                '--no-tablespaces',
                (string) ($connection['database'] ?? ''),
            ], ['MYSQL_PWD' => (string) ($connection['password'] ?? '')], $tempFile);

            return ['database.sql', [
                'created_at' => now()->toIso8601String(),
                'driver' => $driver,
                'database' => 'database.sql',
            ]];
        }

        if ($driver === 'pgsql') {
            $this->runDump([
                'pg_dump',
                '--host='.($connection['host'] ?? '127.0.0.1'),
                '--port='.(string) ($connection['port'] ?? '5432'),
                '--username='.($connection['username'] ?? 'postgres'),
                '--no-owner',
                '--no-password',
                (string) ($connection['database'] ?? ''),
            ], ['PGPASSWORD' => (string) ($connection['password'] ?? '')], $tempFile);

            return ['database.sql', [
                'created_at' => now()->toIso8601String(),
                'driver' => 'pgsql',
                'database' => 'database.sql',
            ]];
        }

        throw new RuntimeException("Driver database tidak didukung untuk backup: {$driver}");
    }

    /**
     * @param  list<string>  $command
     * @param  array<string, string>  $environment
     */
    private function runDump(array $command, array $environment, string $destination): void
    {
        $process = new Process($command, null, $environment);
        $process->setTimeout(300);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Proses dump database gagal: '.trim($process->getErrorOutput() ?: $process->getOutput()));
        }

        file_put_contents($destination, $process->getOutput());
    }

    private function prune(string $directory, int $keep): void
    {
        $files = glob($directory.DIRECTORY_SEPARATOR.'backup-*.zip') ?: [];
        rsort($files);

        foreach (array_slice($files, max(1, $keep)) as $oldFile) {
            @unlink($oldFile);
        }
    }
}
