import fs from 'node:fs';
import path from 'node:path';
import { execFile } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { ZipArchive } from 'archiver';
import cron from 'node-cron';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const ROOT_DIR = path.resolve(__dirname, '..');
const BACKUP_ROOT = path.join(ROOT_DIR, 'storage', 'backups');

function getDateStamp(date = new Date()) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function parseEnvFile(envPath) {
    if (!fs.existsSync(envPath)) {
        return {};
    }

    const env = {};
    const lines = fs.readFileSync(envPath, 'utf8').split(/\r?\n/);

    for (const rawLine of lines) {
        const line = rawLine.trim();
        if (!line || line.startsWith('#')) continue;
        const eqIdx = line.indexOf('=');
        if (eqIdx === -1) continue;

        const key = line.slice(0, eqIdx).trim();
        let val = line.slice(eqIdx + 1).trim();
        if (
            (val.startsWith('"') && val.endsWith('"')) ||
            (val.startsWith("'") && val.endsWith("'"))
        ) {
            val = val.slice(1, -1);
        }
        env[key] = val;
    }

    return env;
}

function createZipArchive(outputPath, populateFn) {
    return new Promise((resolve, reject) => {
        const output = fs.createWriteStream(outputPath);
        const archive = new ZipArchive({ zlib: { level: 6 } });

        output.on('close', () => {
            resolve({
                path: outputPath,
                bytes: archive.pointer(),
            });
        });

        output.on('error', reject);
        archive.on('warning', (err) => {
            if (err.code !== 'ENOENT') {
                console.warn('[backup warning]', err.message);
            }
        });
        archive.on('error', reject);

        archive.pipe(output);
        populateFn(archive);
        archive.finalize();
    });
}

async function backupCode(dateDir, dateStamp) {
    const zipPath = path.join(dateDir, `code-${dateStamp}.zip`);

    return createZipArchive(zipPath, (archive) => {
        archive.glob('**/*', {
            cwd: ROOT_DIR,
            dot: true,
            follow: false,
            ignore: [
                'node_modules/**',
                'vendor/**',
                '.git/**',
                'storage/backups/**',
                'storage/app/public/**',
                'storage/logs/**',
                'storage/framework/cache/**',
                'storage/framework/sessions/**',
                'storage/framework/views/**',
                'public/uploads/**',
                'public/storage/**',
                'public/storage',
            ],
        });
    });
}

async function backupStorage(dateDir, dateStamp) {
    const zipPath = path.join(dateDir, `storage-${dateStamp}.zip`);

    return createZipArchive(zipPath, (archive) => {
        const storagePublicDir = path.join(ROOT_DIR, 'storage', 'app', 'public');
        if (fs.existsSync(storagePublicDir)) {
            archive.directory(storagePublicDir, 'storage/app/public');
        }

        const publicUploadsDir = path.join(ROOT_DIR, 'public', 'uploads');
        if (fs.existsSync(publicUploadsDir)) {
            archive.directory(publicUploadsDir, 'public/uploads');
        }
    });
}

function backupDatabase(dateDir, dateStamp, env) {
    return new Promise((resolve) => {
        const connection = (env.DB_CONNECTION || '').toLowerCase();
        if (connection !== 'mysql' && connection !== 'mariadb') {
            resolve({ skipped: true, reason: `Unsupported or unconfigured DB_CONNECTION (${connection || 'none'})` });
            return;
        }

        const dbName = env.DB_DATABASE;
        const dbUser = env.DB_USERNAME || 'root';
        const dbPass = env.DB_PASSWORD || '';
        const dbHost = env.DB_HOST || '127.0.0.1';
        const dbPort = env.DB_PORT || '3306';

        if (!dbName) {
            resolve({ skipped: true, reason: 'DB_DATABASE is empty' });
            return;
        }

        const sqlPath = path.join(dateDir, `db-${dateStamp}.sql`);
        const args = [
            `--host=${dbHost}`,
            `--port=${dbPort}`,
            `--user=${dbUser}`,
            '--single-transaction',
            '--routines',
            '--triggers',
            dbName,
        ];
        if (dbPass !== '') {
            args.unshift(`--password=${dbPass}`);
        }

        execFile('mysqldump', args, { maxBuffer: 1024 * 1024 * 128 }, (error, stdout, stderr) => {
            if (error) {
                resolve({
                    skipped: true,
                    reason: stderr?.trim() || error.message,
                });
                return;
            }

            fs.writeFileSync(sqlPath, stdout, 'utf8');
            resolve({
                skipped: false,
                path: sqlPath,
                bytes: fs.statSync(sqlPath).size,
            });
        });
    });
}

function cleanupOldBackups(retentionDays) {
    if (!Number.isFinite(retentionDays) || retentionDays <= 0 || !fs.existsSync(BACKUP_ROOT)) {
        return [];
    }

    const cutoffMs = Date.now() - retentionDays * 24 * 60 * 60 * 1000;
    const removed = [];

    for (const entry of fs.readdirSync(BACKUP_ROOT, { withFileTypes: true })) {
        if (!entry.isDirectory() || !/^\d{4}-\d{2}-\d{2}$/.test(entry.name)) {
            continue;
        }

        const folderDateMs = new Date(`${entry.name}T00:00:00`).getTime();
        if (!Number.isNaN(folderDateMs) && folderDateMs < cutoffMs) {
            const fullPath = path.join(BACKUP_ROOT, entry.name);
            fs.rmSync(fullPath, { recursive: true, force: true });
            removed.push(entry.name);
        }
    }

    return removed;
}

export async function runBackup() {
    const env = parseEnvFile(path.join(ROOT_DIR, '.env'));
    const dateStamp = getDateStamp();
    const dateDir = path.join(BACKUP_ROOT, dateStamp);

    fs.mkdirSync(dateDir, { recursive: true });

    console.log(`[${new Date().toISOString()}] Starting daily backup for ${dateStamp}...`);

    const codeResult = await backupCode(dateDir, dateStamp);
    console.log(`  - Code backup: ${path.relative(ROOT_DIR, codeResult.path)} (${(codeResult.bytes / 1024 / 1024).toFixed(2)} MB)`);

    const storageResult = await backupStorage(dateDir, dateStamp);
    console.log(`  - Storage backup: ${path.relative(ROOT_DIR, storageResult.path)} (${(storageResult.bytes / 1024 / 1024).toFixed(2)} MB)`);

    const dbResult = await backupDatabase(dateDir, dateStamp, env);
    if (dbResult.skipped) {
        console.log(`  - Database backup skipped: ${dbResult.reason}`);
    } else {
        console.log(`  - Database backup: ${path.relative(ROOT_DIR, dbResult.path)} (${(dbResult.bytes / 1024).toFixed(2)} KB)`);
    }

    const retentionDays = Number.parseInt(env.BACKUP_RETENTION_DAYS || process.env.BACKUP_RETENTION_DAYS || '7', 10);
    const removedFolders = cleanupOldBackups(retentionDays);
    if (removedFolders.length > 0) {
        console.log(`  - Cleaned up old backups (> ${retentionDays} days): ${removedFolders.join(', ')}`);
    }

    const manifest = {
        date: dateStamp,
        created_at: new Date().toISOString(),
        code: codeResult,
        storage: storageResult,
        database: dbResult,
        removed_old_backups: removedFolders,
    };

    const manifestPath = path.join(dateDir, `manifest-${dateStamp}.json`);
    fs.writeFileSync(manifestPath, JSON.stringify(manifest, null, 2), 'utf8');

    console.log(`[${new Date().toISOString()}] Backup completed in ${path.relative(ROOT_DIR, dateDir)}`);
    return manifest;
}

const isCliEntry = process.argv[1] && path.resolve(process.argv[1]) === __filename;

if (isCliEntry) {
    const isCronMode = process.argv.includes('--cron');
    const env = parseEnvFile(path.join(ROOT_DIR, '.env'));
    const cronExpr = env.BACKUP_CRON || process.env.BACKUP_CRON || '0 2 * * *';

    if (isCronMode) {
        if (!cron.validate(cronExpr)) {
            console.error(`Invalid BACKUP_CRON expression: "${cronExpr}"`);
            process.exit(1);
        }

        console.log(`Daily backup scheduler started (cron: "${cronExpr}"). Waiting for scheduled runs...`);
        cron.schedule(cronExpr, () => {
            runBackup().catch((err) => {
                console.error('[backup error]', err);
            });
        });
    } else {
        runBackup().catch((err) => {
            console.error('[backup error]', err);
            process.exit(1);
        });
    }
}
