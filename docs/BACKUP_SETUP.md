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
