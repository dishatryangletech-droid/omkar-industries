<?php

namespace App\Support;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class GoogleDriveBackupUploader
{
    private const CHUNK_SIZE = 8 * 1024 * 1024; // 8 MB chunks (must be multiple of 256 KB)

    public function isConfigured(): bool
    {
        return (string) env('GOOGLE_DRIVE_CLIENT_ID', '') !== ''
            && (string) env('GOOGLE_DRIVE_CLIENT_SECRET', '') !== ''
            && (string) env('GOOGLE_DRIVE_REFRESH_TOKEN', '') !== ''
            && (string) env('GOOGLE_DRIVE_FOLDER_ID', '') !== '';
    }

    /**
     * Upload backup files into a date-wise subfolder on Google Drive
     * (optionally nested under a category folder like "15 Days Backup" or "Monthly Backup")
     * and remove Drive date folders older than retentionDays.
     *
     * @param array<int, array{label: string, path: string, mime: string}> $files
     * @return array<string, mixed>
     */
    public function uploadBackup(string $dateStamp, array $files, int $retentionDays = 7, ?string $categoryFolder = null): array
    {
        if (!$this->isConfigured()) {
            return [
                'skipped' => true,
                'reason' => 'Google Drive OAuth credentials are not configured in .env',
            ];
        }

        $rootFolderId = (string) env('GOOGLE_DRIVE_FOLDER_ID');
        $accessToken = $this->fetchAccessToken();

        try {
            $targetParentId = $rootFolderId;
            if ($categoryFolder !== null && $categoryFolder !== '') {
                $catFolder = $this->findOrCreateFolder($accessToken, $categoryFolder, $rootFolderId);
                $targetParentId = $catFolder['id'];
            }
            $dateFolder = $this->findOrCreateFolder($accessToken, $dateStamp, $targetParentId);
        } catch (Throwable $e) {
            if (!str_contains($e->getMessage(), '404') && !str_contains($e->getMessage(), 'notFound')) {
                throw $e;
            }
            $fallbackRoot = $this->findOrCreateFolder($accessToken, 'Code backup Omkar', 'root');
            $rootFolderId = $fallbackRoot['id'];
            $targetParentId = $rootFolderId;
            if ($categoryFolder !== null && $categoryFolder !== '') {
                $catFolder = $this->findOrCreateFolder($accessToken, $categoryFolder, $rootFolderId);
                $targetParentId = $catFolder['id'];
            }
            $dateFolder = $this->findOrCreateFolder($accessToken, $dateStamp, $targetParentId);
        }
        $uploaded = [];

        foreach ($files as $item) {
            $localPath = $item['path'];
            if (!is_file($localPath) || filesize($localPath) === 0) {
                continue;
            }

            $fileInfo = $this->uploadFileResumable(
                $accessToken,
                $localPath,
                basename($localPath),
                $item['mime'],
                $dateFolder['id']
            );

            $uploaded[] = [
                'label' => $item['label'],
                'name' => basename($localPath),
                'bytes' => filesize($localPath),
                'drive_id' => $fileInfo['id'],
                'web_view_link' => $fileInfo['webViewLink'] ?? ('https://drive.google.com/file/d/' . $fileInfo['id'] . '/view'),
            ];
        }

        $removedFolders = $this->cleanupOldDriveFolders($accessToken, $targetParentId, $retentionDays);

        return [
            'skipped' => false,
            'category_folder' => $categoryFolder,
            'folder_id' => $dateFolder['id'],
            'folder_link' => $dateFolder['webViewLink'] ?? ('https://drive.google.com/drive/folders/' . $dateFolder['id']),
            'files' => $uploaded,
            'removed_old_drive_folders' => $removedFolders,
        ];
    }

    private function resolveSslVerifyOption(): bool
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return true;
        }

        $curlCa = (string) ini_get('curl.cainfo');
        $opensslCa = (string) ini_get('openssl.cafile');

        return ($curlCa !== '' && is_file($curlCa)) || ($opensslCa !== '' && is_file($opensslCa));
    }

    private function httpClient(int $timeout = 30): PendingRequest
    {
        return Http::withOptions(['verify' => $this->resolveSslVerifyOption()])->timeout($timeout);
    }

    private function fetchAccessToken(): string
    {
        $response = $this->httpClient(30)->asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => env('GOOGLE_DRIVE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_DRIVE_CLIENT_SECRET'),
            'refresh_token' => env('GOOGLE_DRIVE_REFRESH_TOKEN'),
            'grant_type' => 'refresh_token',
        ]);

        if (!$response->successful() || empty($response->json('access_token'))) {
            throw new RuntimeException('Failed to refresh Google Drive access token: ' . $response->body());
        }

        return (string) $response->json('access_token');
    }

    /**
     * @return array{id: string, webViewLink?: string}
     */
    private function findOrCreateFolder(string $accessToken, string $name, string $parentId): array
    {
        $q = sprintf(
            "name = '%s' and mimeType = 'application/vnd.google-apps.folder' and '%s' in parents and trashed = false",
            str_replace("'", "\\'", $name),
            str_replace("'", "\\'", $parentId)
        );

        $search = $this->httpClient(30)->withToken($accessToken)->get('https://www.googleapis.com/drive/v3/files', [
            'q' => $q,
            'fields' => 'files(id, name, webViewLink)',
            'pageSize' => 1,
        ]);

        if ($search->successful()) {
            $existing = $search->json('files.0');
            if (!empty($existing['id'])) {
                return $existing;
            }
        }

        $create = $this->httpClient(30)->withToken($accessToken)->post('https://www.googleapis.com/drive/v3/files?fields=id,webViewLink', [
            'name' => $name,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents' => [$parentId],
        ]);

        if (!$create->successful() || empty($create->json('id'))) {
            throw new RuntimeException('Failed to create Google Drive folder: ' . $create->body());
        }

        return $create->json();
    }

    /**
     * @return array<string, mixed>
     */
    private function uploadFileResumable(
        string $accessToken,
        string $localPath,
        string $fileName,
        string $mimeType,
        string $parentFolderId
    ): array {
        $fileSize = filesize($localPath);
        if ($fileSize === false || $fileSize === 0) {
            throw new RuntimeException("Cannot upload empty file: {$localPath}");
        }

        // Delete existing file with same name in this date folder so re-runs don't duplicate
        $this->deleteExistingFileByName($accessToken, $fileName, $parentFolderId);

        $init = $this->httpClient(30)->withToken($accessToken)
            ->withHeaders([
                'X-Upload-Content-Type' => $mimeType,
                'X-Upload-Content-Length' => (string) $fileSize,
            ])
            ->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=resumable&fields=id,name,webViewLink', [
                'name' => $fileName,
                'parents' => [$parentFolderId],
            ]);

        $uploadUrl = $init->header('Location');
        if (!$init->successful() || empty($uploadUrl)) {
            throw new RuntimeException('Failed to start Google Drive resumable upload: ' . $init->body());
        }

        $handle = fopen($localPath, 'rb');
        if (!$handle) {
            throw new RuntimeException("Failed to open file for reading: {$localPath}");
        }

        $offset = 0;
        $finalPayload = null;

        try {
            while ($offset < $fileSize) {
                $chunk = fread($handle, self::CHUNK_SIZE);
                if ($chunk === false || $chunk === '') {
                    break;
                }

                $chunkLen = strlen($chunk);
                $endByte = $offset + $chunkLen - 1;

                $verifySsl = $this->resolveSslVerifyOption();
                $ch = curl_init($uploadUrl);
                curl_setopt_array($ch, [
                    CURLOPT_CUSTOMREQUEST => 'PUT',
                    CURLOPT_POSTFIELDS => $chunk,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 300,
                    CURLOPT_SSL_VERIFYPEER => $verifySsl,
                    CURLOPT_SSL_VERIFYHOST => $verifySsl ? 2 : 0,
                    CURLOPT_HTTPHEADER => [
                        'Content-Length: ' . $chunkLen,
                        "Content-Range: bytes {$offset}-{$endByte}/{$fileSize}",
                    ],
                ]);

                $respBody = curl_exec($ch);
                $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlErr = curl_error($ch);
                curl_close($ch);

                if ($respBody === false) {
                    throw new RuntimeException("cURL error during Drive upload: {$curlErr}");
                }

                if ($status === 308) {
                    $offset += $chunkLen;
                    continue;
                }

                if ($status >= 200 && $status < 300) {
                    $finalPayload = json_decode((string) $respBody, true);
                    break;
                }

                throw new RuntimeException("Google Drive chunk upload failed (HTTP {$status}): {$respBody}");
            }
        } finally {
            fclose($handle);
        }

        if (!is_array($finalPayload) || empty($finalPayload['id'])) {
            throw new RuntimeException("Google Drive upload did not return file metadata for {$fileName}.");
        }

        return $finalPayload;
    }

    private function deleteExistingFileByName(string $accessToken, string $fileName, string $parentFolderId): void
    {
        try {
            $q = sprintf(
                "name = '%s' and '%s' in parents and trashed = false",
                str_replace("'", "\\'", $fileName),
                str_replace("'", "\\'", $parentFolderId)
            );
            $search = $this->httpClient(20)->withToken($accessToken)->get('https://www.googleapis.com/drive/v3/files', [
                'q' => $q,
                'fields' => 'files(id)',
            ]);
            foreach ($search->json('files', []) as $file) {
                if (!empty($file['id'])) {
                    $this->httpClient(20)->withToken($accessToken)->delete('https://www.googleapis.com/drive/v3/files/' . $file['id']);
                }
            }
        } catch (Throwable) {
            // ignore cleanup errors
        }
    }

    /**
     * @return array<int, string>
     */
    private function cleanupOldDriveFolders(string $accessToken, string $rootFolderId, int $retentionDays): array
    {
        if ($retentionDays <= 0) {
            return [];
        }

        $removed = [];
        try {
            $cutoff = now('Asia/Kolkata')->subDays($retentionDays)->startOfDay()->timestamp;
            $q = sprintf(
                "mimeType = 'application/vnd.google-apps.folder' and '%s' in parents and trashed = false",
                str_replace("'", "\\'", $rootFolderId)
            );

            $list = $this->httpClient(30)->withToken($accessToken)->get('https://www.googleapis.com/drive/v3/files', [
                'q' => $q,
                'fields' => 'files(id, name)',
                'pageSize' => 100,
            ]);

            foreach ($list->json('files', []) as $folder) {
                $name = (string) ($folder['name'] ?? '');
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $name)) {
                    continue;
                }
                $ts = strtotime($name . ' 00:00:00');
                if ($ts !== false && $ts < $cutoff && !empty($folder['id'])) {
                    $this->httpClient(20)->withToken($accessToken)->delete('https://www.googleapis.com/drive/v3/files/' . $folder['id']);
                    $removed[] = $name;
                }
            }
        } catch (Throwable) {
            // ignore Drive cleanup errors
        }

        return $removed;
    }
}
