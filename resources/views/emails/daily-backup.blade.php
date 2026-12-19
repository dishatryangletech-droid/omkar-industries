<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Omkar Industries — {{ $backupLabel ?? 'Daily Backup' }} ({{ $dateStamp }})</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #f4f6f9; margin: 0; padding: 24px; color: #1e293b;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="background: #16222d; color: #ffffff; padding: 20px 24px;">
            <h2 style="margin: 0; font-size: 20px;">Omkar Industries — {{ $backupLabel ?? 'Daily Backup' }} Report</h2>
            <p style="margin: 6px 0 0; font-size: 13px; color: #cbd5e1;">Date: {{ $dateStamp }} | Engine: {{ strtoupper($engine) }}</p>
        </div>

        <div style="padding: 24px;">
            @if(!empty($drive['folder_link']))
                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
                    <p style="margin: 0 0 10px; font-size: 14px; font-weight: bold; color: #1e3a8a;">
                        Google Drive Backup Folder Ready
                    </p>
                    <a href="{{ $drive['folder_link'] }}"
                       style="display: inline-block; background: #1a73e8; color: #ffffff; text-decoration: none; padding: 10px 16px; border-radius: 6px; font-size: 14px; font-weight: bold;">
                        Open Backup Folder in Google Drive
                    </a>
                    <p style="margin: 10px 0 0; font-size: 12px; color: #1e3a8a; word-break: break-all;">
                        Direct Link: <a href="{{ $drive['folder_link'] }}" style="color: #1a73e8;">{{ $drive['folder_link'] }}</a>
                    </p>
                </div>
            @elseif(!empty($drive['error']))
                <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 14px; margin-bottom: 20px; color: #991b1b; font-size: 13px;">
                    <strong>Google Drive Upload Error:</strong> {{ $drive['error'] }}
                </div>
            @else
                <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 14px; margin-bottom: 20px; color: #92400e; font-size: 13px;">
                    <strong>Google Drive Upload Skipped:</strong> {{ $drive['reason'] ?? 'Not configured' }}
                </div>
            @endif

            @if(!empty($drive['files']))
                <h3 style="margin: 0 0 10px; font-size: 15px; color: #0f172a;">Uploaded Files on Google Drive</h3>
                <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; font-size: 13px; margin-bottom: 20px;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                            <th style="padding: 8px;">Backup</th>
                            <th style="padding: 8px;">File Name</th>
                            <th style="padding: 8px;">Size</th>
                            <th style="padding: 8px;">Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($drive['files'] as $file)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 8px; font-weight: bold;">{{ $file['label'] }}</td>
                                <td style="padding: 8px;">{{ $file['name'] }}</td>
                                <td style="padding: 8px;">{{ number_format($file['bytes'] / 1048576, 2) }} MB</td>
                                <td style="padding: 8px;">
                                    <a href="{{ $file['web_view_link'] }}" style="color: #1a73e8; text-decoration: none; font-weight: bold;">View / Download</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <p style="margin: 0; font-size: 12px; color: #64748b;">
                Local backup path: <code>{{ $localBackupPath ?? "storage/backups/{$dateStamp}/" }}</code><br>
                Backups older than {{ $retentionDays }} days are automatically removed.
            </p>
        </div>
    </div>
</body>
</html>
