<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use Throwable;

class UploadedImageWebpConverter
{
    private const SOURCE_EXTENSIONS = ['jpg', 'jpeg', 'png'];

    /**
     * Store an uploaded image on a Laravel filesystem disk, converting JPG/JPEG/PNG to WebP.
     */
    public static function storeAsWebp(
        UploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $quality = 82
    ): string {
        $directory = trim(str_replace('\\', '/', $directory), '/');
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: '');

        if (!function_exists('imagewebp') || !in_array($ext, self::SOURCE_EXTENSIONS, true)) {
            return $file->store($directory, $disk);
        }

        $sourcePath = $file->getRealPath();
        if (!$sourcePath || !is_file($sourcePath)) {
            return $file->store($directory, $disk);
        }

        $filename = Str::random(40) . '.webp';
        $relativePath = ($directory !== '' ? $directory . '/' : '') . $filename;

        Storage::disk($disk)->makeDirectory($directory);
        $targetPath = Storage::disk($disk)->path($relativePath);

        try {
            (new self())->convertFileToWebp($sourcePath, $targetPath, max(10, min(100, $quality)), $ext);
            return $relativePath;
        } catch (Throwable) {
            return $file->store($directory, $disk);
        }
    }

    /**
     * Move an uploaded image into a public/ subdirectory, converting JPG/JPEG/PNG to WebP.
     */
    public static function moveAsWebp(
        UploadedFile $file,
        string $relativePublicDirectory,
        int $quality = 82
    ): string {
        $relativePublicDirectory = trim(str_replace('\\', '/', $relativePublicDirectory), '/');
        $targetDir = public_path($relativePublicDirectory);

        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: '');
        $baseName = time() . '_' . uniqid();

        if (!function_exists('imagewebp') || !in_array($ext, self::SOURCE_EXTENSIONS, true)) {
            $fallbackName = $baseName . ($ext !== '' ? '.' . $ext : '');
            $file->move($targetDir, $fallbackName);
            return $relativePublicDirectory . '/' . $fallbackName;
        }

        $sourcePath = $file->getRealPath();
        if (!$sourcePath || !is_file($sourcePath)) {
            $fallbackName = $baseName . '.' . $ext;
            $file->move($targetDir, $fallbackName);
            return $relativePublicDirectory . '/' . $fallbackName;
        }

        $webpName = $baseName . '.webp';
        $targetPath = $targetDir . DIRECTORY_SEPARATOR . $webpName;

        try {
            (new self())->convertFileToWebp($sourcePath, $targetPath, max(10, min(100, $quality)), $ext);
            return $relativePublicDirectory . '/' . $webpName;
        } catch (Throwable) {
            $fallbackName = $baseName . '.' . $ext;
            $file->move($targetDir, $fallbackName);
            return $relativePublicDirectory . '/' . $fallbackName;
        }
    }

    private const SKIP_TABLES = [
        'migrations',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
        'sessions',
        'password_reset_tokens',
    ];

    /**
     * Convert all uploaded JPG/JPEG/PNG images to WebP and update database references.
     *
     * @return array<string, mixed>
     */
    public function run(int $quality = 82, bool $deleteOriginals = true, bool $dryRun = false): array
    {
        if (!function_exists('imagewebp')) {
            throw new RuntimeException('GD WebP support (imagewebp) is not enabled in PHP.');
        }

        @set_time_limit(0);
        $quality = max(10, min(100, $quality));

        $roots = $this->getUploadRoots();
        $candidates = $this->collectImages($roots);

        $converted = [];
        $skipped = [];
        $failed = [];
        $pathMap = []; // old relative path => new relative path
        $filesToDelete = [];

        foreach ($candidates as $item) {
            $sourcePath = $item['absolute_path'];
            $webpPath = $item['webp_absolute_path'];
            $oldRel = $item['relative_path'];
            $newRel = $item['webp_relative_path'];

            if (is_file($webpPath) && filesize($webpPath) > 0) {
                $skipped[] = [
                    'source' => $oldRel,
                    'target' => $newRel,
                    'reason' => 'WebP file already exists',
                ];
                $pathMap[$oldRel] = $newRel;
                if ($deleteOriginals) {
                    $filesToDelete[] = $sourcePath;
                }
                continue;
            }

            if ($dryRun) {
                $converted[] = [
                    'source' => $oldRel,
                    'target' => $newRel,
                    'dry_run' => true,
                ];
                $pathMap[$oldRel] = $newRel;
                continue;
            }

            try {
                $this->convertFileToWebp($sourcePath, $webpPath, $quality);
                $converted[] = [
                    'source' => $oldRel,
                    'target' => $newRel,
                    'bytes_before' => filesize($sourcePath),
                    'bytes_after' => filesize($webpPath),
                ];
                $pathMap[$oldRel] = $newRel;
                if ($deleteOriginals) {
                    $filesToDelete[] = $sourcePath;
                }
            } catch (Throwable $e) {
                $failed[] = [
                    'source' => $oldRel,
                    'error' => $e->getMessage(),
                ];
            }
        }

        // Also include mappings for already-existing .webp files so leftover DB
        // references (.jpg/.jpeg/.png) still get updated even if originals were deleted.
        foreach ($this->collectExistingWebpMappings($roots) as $oldRel => $newRel) {
            $pathMap[$oldRel] ??= $newRel;
        }

        $dbResult = $this->updateDatabaseReferences($pathMap, $dryRun);

        $deletedCount = 0;
        if (!$dryRun && $deleteOriginals) {
            foreach ($filesToDelete as $oldFile) {
                if (is_file($oldFile) && @unlink($oldFile)) {
                    $deletedCount++;
                }
            }
        }

        return [
            'dry_run' => $dryRun,
            'quality' => $quality,
            'delete_originals' => $deleteOriginals,
            'roots_found' => array_map(static fn ($r) => $r['root'], $roots),
            'path_map_count' => count($pathMap),
            'summary' => [
                'scanned_images' => count($candidates),
                'converted' => count($converted),
                'skipped_existing_webp' => count($skipped),
                'failed' => count($failed),
                'originals_deleted' => $deletedCount,
                'db_tables_updated' => count($dbResult['tables']),
                'db_rows_updated' => $dbResult['rows_updated'],
            ],
            'database' => $dbResult,
            'converted_files' => $converted,
            'skipped_files' => $skipped,
            'failed_files' => $failed,
        ];
    }

    /**
     * @return array<int, array{root: string, db_prefix: string}>
     */
    private function getUploadRoots(): array
    {
        $roots = [];

        $storagePublic = realpath(storage_path('app/public'));
        if ($storagePublic && is_dir($storagePublic)) {
            $roots[] = [
                'root' => $storagePublic,
                'db_prefix' => '',
            ];
        }

        $publicUploads = realpath(public_path('uploads'));
        if ($publicUploads && is_dir($publicUploads)) {
            $roots[] = [
                'root' => $publicUploads,
                'db_prefix' => 'uploads/',
            ];
        }

        return $roots;
    }

    /**
     * @param array<int, array{root: string, db_prefix: string}> $roots
     * @return array<int, array<string, string>>
     */
    private function collectImages(array $roots): array
    {
        $items = [];

        foreach ($roots as $entry) {
            $root = $entry['root'];
            $prefix = $entry['db_prefix'];

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($iterator as $fileInfo) {
                if (!$fileInfo->isFile()) {
                    continue;
                }

                $ext = strtolower($fileInfo->getExtension());
                if (!in_array($ext, self::SOURCE_EXTENSIONS, true)) {
                    continue;
                }

                $absolutePath = $fileInfo->getRealPath();
                if (!$absolutePath) {
                    continue;
                }

                $relFromRoot = ltrim(
                    str_replace('\\', '/', substr($absolutePath, strlen($root))),
                    '/'
                );

                $webpAbsolutePath = preg_replace('/\.[^.]+$/', '.webp', $absolutePath);
                $oldRel = $prefix . $relFromRoot;
                $newRel = preg_replace('/\.[^.]+$/', '.webp', $oldRel);

                $items[] = [
                    'absolute_path' => $absolutePath,
                    'webp_absolute_path' => $webpAbsolutePath,
                    'relative_path' => $oldRel,
                    'webp_relative_path' => $newRel,
                ];
            }
        }

        return $items;
    }

    /**
     * Build old-extension => .webp mappings for any .webp files already in upload roots.
     *
     * @param array<int, array{root: string, db_prefix: string}> $roots
     * @return array<string, string>
     */
    private function collectExistingWebpMappings(array $roots): array
    {
        $mappings = [];
        $oldExtensions = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];

        foreach ($roots as $entry) {
            $root = $entry['root'];
            $prefix = $entry['db_prefix'];

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($iterator as $fileInfo) {
                if (!$fileInfo->isFile() || strtolower($fileInfo->getExtension()) !== 'webp') {
                    continue;
                }

                $absolutePath = $fileInfo->getRealPath();
                if (!$absolutePath) {
                    continue;
                }

                $relFromRoot = ltrim(
                    str_replace('\\', '/', substr($absolutePath, strlen($root))),
                    '/'
                );
                $webpRel = $prefix . $relFromRoot;
                $baseRel = preg_replace('/\.webp$/i', '', $webpRel);

                foreach ($oldExtensions as $ext) {
                    $mappings[$baseRel . '.' . $ext] = $webpRel;
                }
            }
        }

        return $mappings;
    }

    private function convertFileToWebp(string $sourcePath, string $webpPath, int $quality, string $ext = ''): void
    {
        $ext = strtolower($ext !== '' ? $ext : pathinfo($sourcePath, PATHINFO_EXTENSION));

        $image = match ($ext) {
            'jpg', 'jpeg' => $this->loadJpegWithOrientation($sourcePath),
            'png' => $this->loadPngWithAlpha($sourcePath),
            default => throw new RuntimeException("Unsupported image extension: {$ext}"),
        };

        if (!$image) {
            throw new RuntimeException("Failed to decode image: {$sourcePath}");
        }

        $dir = dirname($webpPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $ok = @imagewebp($image, $webpPath, $quality);
        imagedestroy($image);

        if (!$ok || !is_file($webpPath) || filesize($webpPath) === 0) {
            @unlink($webpPath);
            throw new RuntimeException("Failed to write WebP image: {$webpPath}");
        }
    }

    private function loadJpegWithOrientation(string $path)
    {
        $image = @imagecreatefromjpeg($path);
        if (!$image) {
            return false;
        }

        if (function_exists('exif_read_data')) {
            $exif = @exif_read_data($path);
            $orientation = is_array($exif) ? ($exif['Orientation'] ?? null) : null;

            $angle = match ($orientation) {
                3 => 180,
                6 => -90,
                8 => 90,
                default => 0,
            };

            if ($angle !== 0) {
                $rotated = @imagerotate($image, $angle, 0);
                if ($rotated) {
                    imagedestroy($image);
                    $image = $rotated;
                }
            }
        }

        return $image;
    }

    private function loadPngWithAlpha(string $path)
    {
        $image = @imagecreatefrompng($path);
        if (!$image) {
            return false;
        }

        if (function_exists('imageistruecolor') && !imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        return $image;
    }

    /**
     * @param array<string, string> $pathMap
     * @return array{rows_updated: int, tables: array<string, int>}
     */
    private function updateDatabaseReferences(array $pathMap, bool $dryRun): array
    {
        if (empty($pathMap)) {
            return ['rows_updated' => 0, 'tables' => []];
        }

        $replacements = $this->buildReplacementMap($pathMap);
        $tablesUpdated = [];
        $totalRowsUpdated = 0;
        $tablesScanned = 0;
        $errors = [];

        foreach ($this->getDatabaseTables() as $table) {
            if (in_array($table, self::SKIP_TABLES, true)) {
                continue;
            }

            try {
                $columns = $this->getTextColumns($table);
                if (empty($columns)) {
                    continue;
                }

                $primaryKey = $this->getPrimaryKeyColumn($table);
                if ($primaryKey === null) {
                    continue;
                }

                $tablesScanned++;
                $selectColumns = array_values(array_unique(array_merge([$primaryKey], $columns)));
                $rows = DB::table($table)->select($selectColumns)->get();

                $tableRowsCount = 0;
                foreach ($rows as $row) {
                    $dirty = [];

                    foreach ($columns as $col) {
                        $original = $row->{$col};
                        if (!is_string($original) || $original === '') {
                            continue;
                        }

                        $updated = strtr($original, $replacements);
                        if ($updated !== $original) {
                            $dirty[$col] = $updated;
                        }
                    }

                    if (!empty($dirty)) {
                        if (!$dryRun) {
                            DB::table($table)
                                ->where($primaryKey, $row->{$primaryKey})
                                ->update($dirty);
                        }
                        $tableRowsCount++;
                        $totalRowsUpdated++;
                    }
                }

                if ($tableRowsCount > 0) {
                    $tablesUpdated[$table] = $tableRowsCount;
                }
            } catch (Throwable $e) {
                $errors[$table] = $e->getMessage();
            }
        }

        return [
            'tables_scanned' => $tablesScanned,
            'rows_updated' => $totalRowsUpdated,
            'tables' => $tablesUpdated,
            'errors' => $errors,
        ];
    }

    /**
     * @param array<string, string> $pathMap
     * @return array<string, string>
     */
    private function buildReplacementMap(array $pathMap): array
    {
        $replacements = [];
        $basenameCounts = [];
        $basenameMap = [];

        foreach ($pathMap as $oldRel => $newRel) {
            $replacements[$oldRel] = $newRel;

            $escapedOld = str_replace('/', '\/', $oldRel);
            $escapedNew = str_replace('/', '\/', $newRel);
            $replacements[$escapedOld] = $escapedNew;

            $oldBase = basename($oldRel);
            $newBase = basename($newRel);
            $basenameCounts[$oldBase] = ($basenameCounts[$oldBase] ?? 0) + 1;
            $basenameMap[$oldBase] = $newBase;
        }

        // Also support /images/<filename>, images/<filename>, and bare <filename> when unique
        foreach ($basenameCounts as $oldBase => $count) {
            if ($count === 1) {
                $newBase = $basenameMap[$oldBase];
                $replacements['/images/' . $oldBase] = '/images/' . $newBase;
                $replacements['\/images\/' . $oldBase] = '\/images\/' . $newBase;
                $replacements['images/' . $oldBase] = 'images/' . $newBase;
                $replacements['images\/' . $oldBase] = 'images\/' . $newBase;
                $replacements[$oldBase] = $newBase;
            }
        }

        // Longest keys first so exact relative paths replace before shorter patterns
        uksort($replacements, static fn (string $a, string $b): int => strlen($b) <=> strlen($a));

        return $replacements;
    }

    /**
     * @return array<int, string>
     */
    private function getDatabaseTables(): array
    {
        try {
            $tables = DB::select('SHOW TABLES');
            return array_map(static fn ($t) => (string) array_values((array) $t)[0], $tables);
        } catch (Throwable) {
            return Schema::getTableListing(schemaQualified: false);
        }
    }

    /**
     * @return array<int, string>
     */
    private function getTextColumns(string $table): array
    {
        $textTypes = ['varchar', 'char', 'text', 'mediumtext', 'longtext', 'tinytext', 'json', 'string'];
        $result = [];

        try {
            $columns = DB::select("SHOW COLUMNS FROM `{$table}`");
            foreach ($columns as $col) {
                $typeName = strtolower((string) ($col->Type ?? ''));
                foreach ($textTypes as $allowed) {
                    if (str_contains($typeName, $allowed)) {
                        $result[] = (string) $col->Field;
                        break;
                    }
                }
            }
            return $result;
        } catch (Throwable) {
            foreach (Schema::getColumns($table) as $column) {
                $typeName = strtolower((string) ($column['type_name'] ?? $column['type'] ?? ''));
                foreach ($textTypes as $allowed) {
                    if (str_contains($typeName, $allowed)) {
                        $result[] = $column['name'];
                        break;
                    }
                }
            }
            return $result;
        }
    }

    private function getPrimaryKeyColumn(string $table): ?string
    {
        try {
            $columns = DB::select("SHOW COLUMNS FROM `{$table}`");
            foreach ($columns as $col) {
                if (($col->Field ?? '') === 'id') {
                    return 'id';
                }
            }
            foreach ($columns as $col) {
                if (strtoupper((string) ($col->Key ?? '')) === 'PRI') {
                    return (string) $col->Field;
                }
            }
            return null;
        } catch (Throwable) {
            if (Schema::hasColumn($table, 'id')) {
                return 'id';
            }
            foreach (Schema::getIndexes($table) as $index) {
                if (!empty($index['primary']) && count($index['columns'] ?? []) === 1) {
                    return $index['columns'][0];
                }
            }
            return null;
        }
    }
}
