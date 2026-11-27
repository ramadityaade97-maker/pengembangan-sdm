#!/usr/bin/env bash
# Dijalankan otomatis oleh conf/start.sh setiap kali container dinyalakan.
set -e

cd /var/www/html

echo "==> Menyiapkan database SQLite"
# Disk di Render bersifat sementara, jadi file database dibuat ulang tiap hidup.
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi
chown www-data:www-data database/database.sqlite

echo "==> Membuat cache konfigurasi"
php artisan config:cache

echo "==> Membuat cache rute"
# Bukan masalah bila gagal (mis. ada rute berclosure) — jalankan tetap lanjut.
php artisan route:cache || echo "    cache rute dilewati"

echo "==> Menjalankan migrasi database"
php artisan migrate --force

# Karena database hilang saat redeploy/spin down, akun inbox dibuat ulang
# setiap kali container hidup. Lewati bila variabel belum diisi di Render.
if [ -n "${INBOX_EMAIL:-}" ] && [ -n "${INBOX_PASSWORD:-}" ]; then
    echo "==> Membuat/memperbarui akun inbox"
    php artisan inbox:user \
        --email="$INBOX_EMAIL" \
        --name="${INBOX_NAME:-Pengelola}" \
        --password="$INBOX_PASSWORD" \
        || echo "    akun inbox dilewati"
fi

echo "==> Deploy selesai, nginx + php-fpm akan dinyalakan"
