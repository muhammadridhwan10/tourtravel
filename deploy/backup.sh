#!/bin/bash
# Backup harian Cahaya Global Travelindo: database MariaDB + file upload (storage/app).
# Dijalankan sebagai root lewat /etc/cron.d/tourtravel-backup. Disimpan 14 hari.
set -euo pipefail

APP_DIR=/var/www/tourtravel
DEST=/var/backups/tourtravel
KEEP_DAYS=14
TODAY=$(date +%F)

# Ambil nilai dari .env (mendukung "KEY=nilai", "KEY = nilai", dan kutip)
env_get() {
  grep -E "^$1\s*=" "$APP_DIR/.env" | tail -1 | cut -d= -f2- | sed -E "s/^\s+//; s/\s+$//; s/^['\"]//; s/['\"]$//"
}
DB_NAME=$(env_get DB_DATABASE)
DB_USER=$(env_get DB_USERNAME)
DB_PASS=$(env_get DB_PASSWORD)

mkdir -p "$DEST"
chmod 700 "$DEST"

# Password lewat file sementara, bukan argumen (tidak terlihat di daftar proses)
CNF=$(mktemp)
trap 'rm -f "$CNF"' EXIT
printf '[client]\nuser=%s\npassword=%s\n' "$DB_USER" "$DB_PASS" > "$CNF"

mysqldump --defaults-extra-file="$CNF" --single-transaction --quick --no-tablespaces \
  --default-character-set=utf8mb4 "$DB_NAME" | gzip > "$DEST/db-$TODAY.sql.gz"

tar czf "$DEST/uploads-$TODAY.tar.gz" -C "$APP_DIR" storage/app

find "$DEST" -type f -mtime +$KEEP_DAYS -delete

echo "Backup selesai: $DEST ($(du -sh "$DEST" | cut -f1))"
