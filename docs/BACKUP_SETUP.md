# Daily Backup Setup Guide

This document explains the automated daily backup system configured for the **Omkar Industries** Laravel project, including the JavaScript libraries used, folder structure, retention policy, and server setup steps.

---

## 1. Libraries & Dependencies Used

| Library | Version | Purpose |
| :--- | :--- | :--- |
| **`archiver`** | `^8.0.0` | Creates compressed `.zip` archives (`ZipArchive`) for project source code and uploaded storage files. |
| **`node-cron`** | `^4.6.0` | Runs the backup script on a daily cron schedule inside Node.js. |

### Installation Command

```bash
npm install archiver node-cron
```

---

## 2. Files Added / Updated

| File | Description |
| :--- | :--- |
| `scripts/backup.js` | Main Node.js backup script that creates date-wise `.zip` archives (code + storage), optional MySQL `.sql` dump, and cleans up backups older than 7 days. |
| `package.json` | Adds `backup` and `backup:daily` npm scripts and lists `archiver` & `node-cron` dependencies. |
| `routes/console.php` | Registers Laravel daily scheduled task at `02:00` AM (`Schedule::exec('node .../scripts/backup.js')`). |
| `routes/web.php` | Adds authenticated route `GET /run-backup` to trigger a backup from the browser. |
| `.gitignore` | Ignores `/storage/backups` so backup `.zip` files are never committed to Git. |

---

## 3. Backup Storage Structure (Date-Wise)

Backups are saved inside `storage/backups/YYYY-MM-DD/`:

```text
storage/
└── backups/
    └── 2026-12-16/
        ├── code-2026-12-16.zip       # All project code (excludes node_modules, vendor, .git, caches, backups)
        ├── storage-2026-12-16.zip    # All uploaded files (storage/app/public & public/uploads)
        ├── db-2026-12-16.sql         # MySQL database dump (if mysqldump is available in PATH)
        └── manifest-2026-12-16.json  # Backup metadata, timestamps, and file sizes
```

---

## 4. Automatic 7-Day Cleanup (Retention Policy)

- Every time a backup runs, folders inside `storage/backups/` older than **7 days (1 week)** are automatically deleted so disk usage does not grow indefinitely.
- You can override the retention period or schedule time in `.env`:

```env
BACKUP_RETENTION_DAYS=7
BACKUP_CRON="0 2 * * *"
```

*(Set `BACKUP_RETENTION_DAYS=0` if you ever want to disable automatic deletion.)*

---

## 5. How to Run Backups

### Option A: Run Backup Manually (CLI)

```bash
npm run backup
```

### Option B: Run via Browser Route (Authenticated)

Log in to the admin panel and visit:

```text
/run-backup
```

### Option C: Run Daily Automated Schedule

Choose **one** of the following methods on your server:

1. **Laravel Scheduler (Recommended on Production Server)**
   Add this single cron entry on your Linux server (`crontab -e`):
   ```cron
   * * * * * cd /path/to/omkar-industries && php artisan schedule:run >> /dev/null 2>&1
   ```
   Laravel will automatically execute `scripts/backup.js` every day at `02:00` AM (configured in `routes/console.php`).

2. **Node.js `node-cron` Daemon (Using PM2)**
   ```bash
   pm2 start npm --name "omkar-daily-backup" -- run backup:daily
   pm2 save
   ```

3. **Windows Task Scheduler (Local / Windows Server)**
   - **Action**: Start a program
   - **Program/script**: `node`
   - **Arguments**: `scripts\backup.js`
   - **Start in**: `E:\Disha Suthar\GitProject\omkar-industries`
   - **Trigger**: Daily at `2:00 AM`

---

## 6. Google Drive Upload + Email Notification Setup

After creating the daily backup, `App\Support\ProjectBackupRunner` automatically uploads `code-YYYY-MM-DD.zip`, `storage-YYYY-MM-DD.zip`, and `db-YYYY-MM-DD.sql` to Google Drive and emails the Drive folder & file links.

### Step 1: Add Keys to `.env`

```env
GOOGLE_DRIVE_CLIENT_ID=your_google_client_id
GOOGLE_DRIVE_CLIENT_SECRET=your_google_client_secret
GOOGLE_DRIVE_REFRESH_TOKEN=your_google_refresh_token
GOOGLE_DRIVE_FOLDER_ID=199ICtPmze0aTOt1Q37GKYji9O0Xhggsp
BACKUP_NOTIFY_EMAIL=disha.tryangletech@gmail.com
```

*(Also ensure your `.env` `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` are configured for sending emails.)*

### Step 2: Get Google Drive Client ID, Secret & Refresh Token

1. Open [Google Cloud Console](https://console.cloud.google.com/), select or create a project, and enable **Google Drive API**.
2. Go to **APIs & Services -> OAuth consent screen**, add your email (`disha.tryangletech@gmail.com`) as a **Test User** (External).
3. Go to **APIs & Services -> Credentials -> Create Credentials -> OAuth client ID** (Application type: **Web application**).
   - Add `https://developers.google.com/oauthplayground` to **Authorized redirect URIs**.
   - Copy the **Client ID** and **Client Secret** into `.env`.
4. Open [OAuth 2.0 Playground](https://developers.google.com/oauthplayground/):
   - Click the gear icon (top right) -> check **Use your own OAuth credentials** -> paste your **Client ID** and **Client Secret**.
   - In Step 1, enter scope: `https://www.googleapis.com/auth/drive.file` (or `https://www.googleapis.com/auth/drive`) and click **Authorize APIs**.
   - Sign in with `disha.tryangletech@gmail.com` and allow access.
   - In Step 2, click **Exchange authorization code for tokens** and copy the **Refresh token** into `GOOGLE_DRIVE_REFRESH_TOKEN` in `.env`.

### Step 3: Test

Visit `/run-backup` (while logged into Admin) — the JSON response will show `google_drive.folder_link` and `email.sent: true`.

