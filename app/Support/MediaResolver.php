<?php

namespace App\Support;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class MediaResolver
{
    /**
     * Allowed file extensions that may be served publicly via /images, /documents, /videos.
     */
    private const ALLOWED_EXTENSIONS = [
        'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico', 'avif',
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv',
        'mp4', 'webm', 'ogg', 'mov', 'avi',
    ];

    /**
     * Resolve a requested relative path or bare filename anywhere inside
     * storage/app/public, public/frontend/images, or public/uploads.
     */
    public static function findFile(string $requestedPath): ?string
    {
        $cleanPath = ltrim(str_replace(["\0", '\\'], ['', '/'], $requestedPath), '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            return null;
        }

        $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));
        if ($ext === '' || !in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            return null;
        }

        $searchRoots = array_filter([
            realpath(storage_path('app/public')),
            realpath(public_path('frontend/images')),
            realpath(public_path('uploads')),
        ]);

        // 1. Direct relative match inside any allowed root
        foreach ($searchRoots as $root) {
            $candidate = realpath($root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath));
            if ($candidate && str_starts_with($candidate, $root . DIRECTORY_SEPARATOR) && is_file($candidate)) {
                return $candidate;
            }
        }

        // 2. Fallback: search by filename (basename) anywhere inside allowed roots
        $targetName = basename($cleanPath);
        if ($targetName === '' || $targetName === '.' || $targetName === '..') {
            return null;
        }

        foreach ($searchRoots as $root) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($iterator as $fileInfo) {
                if ($fileInfo->isFile() && strcasecmp($fileInfo->getFilename(), $targetName) === 0) {
                    $real = $fileInfo->getRealPath();
                    if ($real && str_starts_with($real, $root . DIRECTORY_SEPARATOR)) {
                        return $real;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Build a short root-relative URL (/images/file.jpg, /documents/file.pdf, /videos/file.mp4).
     */
    public static function shortUrl(string $path): string
    {
        $filename = basename(str_replace('\\', '/', $path));
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv'], true)) {
            return '/documents/' . rawurlencode($filename);
        }

        if (in_array($ext, ['mp4', 'webm', 'ogg', 'mov', 'avi'], true)) {
            return '/videos/' . rawurlencode($filename);
        }

        return '/images/' . rawurlencode($filename);
    }
}
