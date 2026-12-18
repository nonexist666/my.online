<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;
use Throwable;

class BackupApplication extends Command
{
    protected $signature = 'app:backup
                            {--path= : Direktori tujuan arsip backup (default storage/app/backups)}
                            {--keep=14 : Jumlah arsip backup terbaru yang dipertahankan}';

    protected $description = 'Buat arsip backup database dan media publik';

    public function handle(BackupService $backupService): int
    {
        $path = $this->option('path');
        $keep = max(1, (int) $this->option('keep'));

        try {
            $archive = $backupService->backup(
                is_string($path) && $path !== '' ? $path : null,
                $keep,
            );
        } catch (Throwable $exception) {
            $this->error('Backup gagal: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Backup disimpan: '.$archive);

        return self::SUCCESS;
    }
}
