<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Process;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use Throwable;
use ZipArchive;

class ProjectBackupRunner
{
    /**
     * Run backup using Node.js (scripts/backup.js) when available for daily backups,
     * falling back to pure PHP ZipArchive on shared/cPanel servers without Node.
     *
     * @param  string  $type  daily | 15days | monthly
     * @return array<string, mixed>
     */
    public function run(string $type = 'daily'): array
    {
        @set_time_limit(0);

        $type = in_array($type, ['daily', '15days', 'monthly'], true) ? $type : 'daily';

        if ($type === 'daily') {
            $scriptPath = base_path('scripts/backup.js');
            $hasNodeModules = is_dir(base_path('node_modules/archiver'));

            if ($hasNodeModules && is_file($scriptPath)) {
                $nodeBin = $this->findNodeBinary();
                if ($nodeBin !== null) {
                    $result = Process::path(base_path())
                        ->timeout(600)
                        ->run([$nodeBin, $scriptPath]);

                    if ($result->successful()) {
                        $dateStamp = now('Asia/Kolkata')->format('Y-m-d');
                        $manifestPath = storage_path("backups/{$dateStamp}/manifest-{$dateStamp}.json");
                        $manifest = is_file($manifestPath)
                            ? json_decode((string) file_get_contents($manifestPath), true)
                            : null;

                        $postProcess = $this->uploadAndNotify($dateStamp, 'node', 'daily');

                        return [
                            'success' => true,
                            'type' => 'daily',
                            'engine' => 'node',
                            'backup_dir' => "storage/backups/{$dateStamp}",
                            'output' => array_values(array_filter(explode("\n", trim($result->output())))),
                            'manifest' => $manifest,
                            'google_drive' => $postProcess['google_drive'],
                            'email' => $postProcess['email'],
                        ];
                    }
                }
            }
        }

        return $this->runPhpBackup($type);
    }

    private function findNodeBinary(): ?string
    {
        $candidates = PHP_OS_FAMILY === 'Windows'
            ? ['node', 'C:\\Program Files\\nodejs\\node.exe']
            : ['node', '/usr/local/bin/node', '/usr/bin/node'];

        foreach ($candidates as $bin) {
            try {
                $check = Process::timeout(5)->run([$bin, '-v']);
                if ($check->successful()) {
                    return $bin;
                }
            } catch (Throwable) {
                // try next candidate
            }
        }

        return null;
    }

    /**
     * @return array{local_root: string, drive_folder: ?string, label: string, retention_days: int}
     */
    private function resolveBackupConfig(string $type): array
    {
        return match ($type) {
            '15days' => [
                'local_root' => storage_path('backups' . DIRECTORY_SEPARATOR . '15-days-backup'),
                'relative_root' => 'storage/backups/15-days-backup',
                'drive_folder' => '15 Days Backup',
                'label' => '15 Days Backup',
                'retention_days' => (int) env('BACKUP_15DAYS_RETENTION_DAYS', 90),
            ],
            'monthly' => [
                'local_root' => storage_path('backups' . DIRECTORY_SEPARATOR . 'monthly-backup'),
                'relative_root' => 'storage/backups/monthly-backup',
                'drive_folder' => 'Monthly Backup',
                'label' => 'Monthly Backup',
                'retention_days' => (int) env('BACKUP_MONTHLY_RETENTION_DAYS', 365),
            ],
            default => [
                'local_root' => storage_path('backups'),
                'relative_root' => 'storage/backups',
                'drive_folder' => null,
                'label' => 'Daily Backup',
                'retention_days' => (int) env('BACKUP_RETENTION_DAYS', 7),
            ],
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function runPhpBackup(string $type = 'daily'): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive extension is not enabled on this server.');
        }

        $cfg = $this->resolveBackupConfig($type);
        $dateStamp = now('Asia/Kolkata')->format('Y-m-d');
        $backupRoot = $cfg['local_root'];
        $dateDir = $backupRoot . DIRECTORY_SEPARATOR . $dateStamp;

        if (!is_dir($dateDir)) {
            @mkdir($dateDir, 0755, true);
        }

        $codeZipPath = $dateDir . DIRECTORY_SEPARATOR . "code-{$dateStamp}.zip";
        $storageZipPath = $dateDir . DIRECTORY_SEPARATOR . "storage-{$dateStamp}.zip";
        $dbSqlPath = $dateDir . DIRECTORY_SEPARATOR . "db-{$dateStamp}.sql";

        $codeResult = $this->createCodeZip($codeZipPath);
        $storageResult = $this->createStorageZip($storageZipPath);
        $dbResult = $this->createDatabaseDump($dbSqlPath);

        $removed = $this->cleanupOldBackups($backupRoot, $cfg['retention_days']);

        $manifest = [
            'type' => $type,
            'date' => $dateStamp,
            'created_at' => now('Asia/Kolkata')->toIso8601String(),
            'engine' => 'php',
            'code' => $codeResult,
            'storage' => $storageResult,
            'database' => $dbResult,
            'removed_old_backups' => $removed,
        ];

        $manifestPath = $dateDir . DIRECTORY_SEPARATOR . "manifest-{$dateStamp}.json";
        file_put_contents($manifestPath, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $postProcess = $this->uploadAndNotify($dateStamp, 'php', $type);

        return [
            'success' => true,
            'type' => $type,
            'engine' => 'php',
            'backup_dir' => "{$cfg['relative_root']}/{$dateStamp}",
            'manifest' => $manifest,
            'google_drive' => $postProcess['google_drive'],
            'email' => $postProcess['email'],
        ];
    }

    /**
     * Upload generated backup files to Google Drive and email the links.
     *
     * @return array{google_drive: array<string, mixed>, email: array<string, mixed>}
     */
    private function uploadAndNotify(string $dateStamp, string $engine, string $type = 'daily'): array
    {
        $cfg = $this->resolveBackupConfig($type);
        $dateDir = $cfg['local_root'] . DIRECTORY_SEPARATOR . $dateStamp;
        $retentionDays = $cfg['retention_days'];

        $files = [
            [
                'label' => 'Project Code',
                'path' => $dateDir . DIRECTORY_SEPARATOR . "code-{$dateStamp}.zip",
                'mime' => 'application/zip',
            ],
            [
                'label' => 'Uploaded Storage',
                'path' => $dateDir . DIRECTORY_SEPARATOR . "storage-{$dateStamp}.zip",
                'mime' => 'application/zip',
            ],
            [
                'label' => 'Database SQL',
                'path' => $dateDir . DIRECTORY_SEPARATOR . "db-{$dateStamp}.sql",
                'mime' => 'application/sql',
            ],
        ];

        try {
            $driveResult = app(GoogleDriveBackupUploader::class)->uploadBackup(
                $dateStamp,
                $files,
                $retentionDays,
                $cfg['drive_folder']
            );
        } catch (Throwable $e) {
            $driveResult = [
                'skipped' => false,
                'error' => $e->getMessage(),
            ];
        }

        $notifyEmail = trim((string) env('BACKUP_NOTIFY_EMAIL', ''));
        $backupLabel = $cfg['label'];
        $localBackupPath = "{$cfg['relative_root']}/{$dateStamp}/";

        if ($notifyEmail === '') {
            $emailResult = [
                'sent' => false,
                'reason' => 'BACKUP_NOTIFY_EMAIL is not configured in .env',
            ];
        } else {
            try {
                Mail::send('emails.daily-backup', [
                    'dateStamp' => $dateStamp,
                    'engine' => $engine,
                    'drive' => $driveResult,
                    'retentionDays' => $retentionDays,
                    'backupLabel' => $backupLabel,
                    'localBackupPath' => $localBackupPath,
                ], static function ($message) use ($notifyEmail, $dateStamp, $backupLabel) {
                    $message->to($notifyEmail)
                        ->subject("Omkar Industries — {$backupLabel} ({$dateStamp})");
                });

                $emailResult = [
                    'sent' => true,
                    'to' => $notifyEmail,
                ];
            } catch (Throwable $e) {
                $emailResult = [
                    'sent' => false,
                    'to' => $notifyEmail,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return [
            'google_drive' => $driveResult,
            'email' => $emailResult,
        ];
    }

    /**
     * @return array{path: string, bytes: int, files: int}
     */
    private function createCodeZip(string $zipPath): array
    {
        $root = realpath(base_path());
        if (!$root) {
            throw new RuntimeException('Unable to resolve project root path.');
        }

        $excludePrefixes = [
            'node_modules/',
            'vendor/',
            '.git/',
            'storage/backups/',
            'storage/app/public/',
            'storage/logs/',
            'storage/framework/cache/',
            'storage/framework/sessions/',
            'storage/framework/views/',
            'public/uploads/',
            'public/storage/',
        ];

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Failed to create zip: {$zipPath}");
        }

        $count = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($iterator as $fileInfo) {
            if (!$fileInfo->isFile() || $fileInfo->isLink()) {
                continue;
            }

            $realPath = $fileInfo->getRealPath();
            if (!$realPath) {
                continue;
            }

            $relPath = ltrim(str_replace('\\', '/', substr($realPath, strlen($root))), '/');

            $skip = false;
            foreach ($excludePrefixes as $prefix) {
                if (str_starts_with($relPath, $prefix) || $relPath === rtrim($prefix, '/')) {
                    $skip = true;
                    break;
                }
            }
            if ($skip) {
                continue;
            }

            $zip->addFile($realPath, $relPath);
            $count++;
        }

        $zip->close();

        return [
            'path' => $zipPath,
            'bytes' => is_file($zipPath) ? filesize($zipPath) : 0,
            'files' => $count,
        ];
    }

    /**
     * @return array{path: string, bytes: int, files: int}
     */
    private function createStorageZip(string $zipPath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Failed to create zip: {$zipPath}");
        }

        $count = 0;
        $dirs = [
            ['path' => storage_path('app/public'), 'prefix' => 'storage/app/public/'],
            ['path' => public_path('uploads'), 'prefix' => 'public/uploads/'],
        ];

        foreach ($dirs as $entry) {
            $dirReal = realpath($entry['path']);
            if (!$dirReal || !is_dir($dirReal)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dirReal, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($iterator as $fileInfo) {
                if (!$fileInfo->isFile()) {
                    continue;
                }
                $realPath = $fileInfo->getRealPath();
                if (!$realPath) {
                    continue;
                }

                $rel = ltrim(str_replace('\\', '/', substr($realPath, strlen($dirReal))), '/');
                $zip->addFile($realPath, $entry['prefix'] . $rel);
                $count++;
            }
        }

        $zip->close();

        return [
            'path' => $zipPath,
            'bytes' => is_file($zipPath) ? filesize($zipPath) : 0,
            'files' => $count,
        ];
    }

    /**
     * @return array{skipped: bool, path?: string, bytes?: int, reason?: string}
     */
    private function createDatabaseDump(string $sqlPath): array
    {
        try {
            $pdo = DB::connection()->getPdo();
            $tables = DB::select('SHOW TABLES');
            if (empty($tables)) {
                return ['skipped' => true, 'reason' => 'No database tables found'];
            }

            $handle = fopen($sqlPath, 'wb');
            if (!$handle) {
                return ['skipped' => true, 'reason' => 'Unable to open SQL dump file for writing'];
            }

            fwrite($handle, "-- Omkar Industries PHP Backup\n-- Generated: " . now('Asia/Kolkata')->toDateTimeString() . "\n\nSET FOREIGN_KEY_CHECKS=0;\n\n");

            foreach ($tables as $t) {
                $table = (string) array_values((array) $t)[0];
                $createRow = DB::select("SHOW CREATE TABLE `{$table}`");
                if (!empty($createRow)) {
                    $createArr = (array) $createRow[0];
                    $createSql = $createArr['Create Table'] ?? array_values($createArr)[1] ?? null;
                    if ($createSql) {
                        fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n");
                    }
                }

                $rows = DB::table($table)->get();
                foreach ($rows as $row) {
                    $values = [];
                    foreach ((array) $row as $val) {
                        if ($val === null) {
                            $values[] = 'NULL';
                        } else {
                            $values[] = $pdo->quote((string) $val);
                        }
                    }
                    $cols = implode('`, `', array_keys((array) $row));
                    fwrite($handle, "INSERT INTO `{$table}` (`{$cols}`) VALUES (" . implode(', ', $values) . ");\n");
                }
                fwrite($handle, "\n");
            }

            fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($handle);

            return [
                'skipped' => false,
                'path' => $sqlPath,
                'bytes' => is_file($sqlPath) ? filesize($sqlPath) : 0,
            ];
        } catch (Throwable $e) {
            return [
                'skipped' => true,
                'reason' => $e->getMessage(),
            ];
        }
    }

    /**
     * @return array<int, string>
     */
    private function cleanupOldBackups(string $backupRoot, int $retentionDays): array
    {
        if ($retentionDays <= 0 || !is_dir($backupRoot)) {
            return [];
        }

        $cutoff = now('Asia/Kolkata')->subDays($retentionDays)->startOfDay()->timestamp;
        $removed = [];

        foreach (scandir($backupRoot) ?: [] as $entry) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $entry)) {
                continue;
            }

            $folderTs = strtotime($entry . ' 00:00:00');
            if ($folderTs !== false && $folderTs < $cutoff) {
                $fullPath = $backupRoot . DIRECTORY_SEPARATOR . $entry;
                if (is_dir($fullPath)) {
                    $this->deleteDirectory($fullPath);
                    $removed[] = $entry;
                }
            }
        }

        return $removed;
    }

    private function deleteDirectory(string $dir): void
    {
        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($items as $item) {
            if ($item->isDir()) {
                @rmdir($item->getRealPath());
            } else {
                @unlink($item->getRealPath());
            }
        }

        @rmdir($dir);
    }
}
