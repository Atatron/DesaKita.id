#!/usr/bin/env bash
# DesaKita - setup satu perintah untuk server Ubuntu 22.04 / 24.04 (jalankan sebagai root).
#
#   curl -fsSL https://raw.githubusercontent.com/Atatron/DesaKita.id/main/deploy/setup.sh -o setup.sh
#   sudo bash setup.sh desa-anda.com        # pakai domain  (HTTPS otomatis)
#   sudo bash setup.sh 203.0.113.10         # atau pakai IP  (HTTP saja)
#
# Aman dijalankan ulang: akan memperbarui kode tanpa menghapus data.
set -euo pipefail

SITE="${1:-}"
REPO="${REPO:-https://github.com/Atatron/DesaKita.id.git}"
BRANCH="${BRANCH:-main}"
APP_DIR=/var/www/desakita
DB_NAME=desakita
DB_USER=desakita

[ "$(id -u)" -eq 0 ] || { echo "Jalankan sebagai root: sudo bash setup.sh <domain-atau-IP>"; exit 1; }
[ -n "$SITE" ] || { echo "Pemakaian: sudo bash setup.sh <domain-atau-IP>"; exit 1; }

export DEBIAN_FRONTEND=noninteractive
echo "==> [1/8] Memasang paket dasar"
apt-get update -y
apt-get install -y software-properties-common curl git unzip nginx mysql-server ufw ca-certificates

. /etc/os-release
if [ "$VERSION_ID" = "22.04" ]; then
  add-apt-repository -y ppa:ondrej/php
  apt-get update -y
  PHPV=8.3
else
  PHPV=$(apt-cache policy php-fpm | awk '/Candidate/{print $2}' | cut -d+ -f1 | cut -d. -f1,2)
  case "$PHPV" in 8.[2-9]) ;; *) PHPV=8.3 ;; esac
fi
echo "==> [2/8] Memasang PHP $PHPV"
apt-get install -y "php$PHPV-fpm" "php$PHPV-cli" "php$PHPV-mysql" "php$PHPV-mbstring" "php$PHPV-xml" \
  "php$PHPV-curl" "php$PHPV-zip" "php$PHPV-gd" "php$PHPV-bcmath" "php$PHPV-intl" "php$PHPV-sqlite3"

# batas unggah foto CMS
for f in /etc/php/$PHPV/fpm/php.ini /etc/php/$PHPV/cli/php.ini; do
  sed -i 's/^;\?upload_max_filesize.*/upload_max_filesize = 6M/; s/^;\?post_max_size.*/post_max_size = 8M/' "$f"
done

if ! command -v composer >/dev/null; then
  echo "==> Memasang Composer"
  curl -fsSL https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
fi

echo "==> [3/8] Menyiapkan database MySQL"
systemctl enable --now mysql
ENV_FILE="$APP_DIR/.env"
if [ -f "$ENV_FILE" ] && grep -q '^DB_PASSWORD=.\+' "$ENV_FILE"; then
  DB_PASS=$(grep '^DB_PASSWORD=' "$ENV_FILE" | cut -d= -f2-)
else
  DB_PASS=$(openssl rand -hex 16)
fi
mysql -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -e "CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';"
mysql -e "ALTER USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';"
mysql -e "GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost'; FLUSH PRIVILEGES;"

echo "==> [4/8] Mengambil kode aplikasi"
if [ -d "$APP_DIR/.git" ]; then
  git -C "$APP_DIR" fetch origin "$BRANCH" && git -C "$APP_DIR" reset --hard "origin/$BRANCH"
else
  git clone --branch "$BRANCH" "$REPO" "$APP_DIR"
fi
cd "$APP_DIR"

echo "==> [5/8] Memasang dependensi (Composer)"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction

echo "==> [6/8] Konfigurasi aplikasi"
if [ "$(echo "$SITE" | grep -E '^[0-9.]+$' || true)" ]; then SCHEME=http; else SCHEME=https; fi
FIRST_RUN=0
if [ ! -f .env ]; then cp .env.example .env; FIRST_RUN=1; fi
setenv() { # setenv KEY VALUE
  if grep -q "^$1=" .env; then sed -i "s|^$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi
}
setenv APP_ENV production
setenv APP_DEBUG false
setenv APP_URL "$SCHEME://$SITE"
setenv DB_CONNECTION mysql
setenv DB_HOST 127.0.0.1
setenv DB_PORT 3306
setenv DB_DATABASE "$DB_NAME"
setenv DB_USERNAME "$DB_USER"
setenv DB_PASSWORD "$DB_PASS"
setenv LOG_LEVEL warning
setenv MEDIA_DISK public
grep -q '^APP_KEY=base64' .env || php artisan key:generate --force

php artisan migrate --force
if [ "$FIRST_RUN" -eq 1 ]; then php artisan db:seed --force; fi
php artisan storage:link || true

chown -R www-data:www-data "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
chmod -R ug+rwX "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"

echo "==> [7/8] Konfigurasi Nginx"
cat > /etc/nginx/sites-available/desakita <<NGINX
server {
    listen 80 default_server;
    listen [::]:80 default_server;
    server_name $SITE;
    root $APP_DIR/public;
    index index.php;
    client_max_body_size 8M;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / { try_files \$uri \$uri/ /index.php?\$query_string; }
    location ~ \.php\$ {
        fastcgi_pass unix:/run/php/php$PHPV-fpm.sock;
        include snippets/fastcgi-php.conf;
    }
    location ~ /\.(?!well-known).* { deny all; }
    location ~* \.(css|js|png|jpg|jpeg|webp|svg|ico|woff2?)\$ { expires 30d; access_log off; }
}
NGINX
ln -sf /etc/nginx/sites-available/desakita /etc/nginx/sites-enabled/desakita
rm -f /etc/nginx/sites-enabled/default
nginx -t
systemctl enable --now "php$PHPV-fpm"
systemctl reload nginx

ufw allow OpenSSH >/dev/null 2>&1 || true
ufw allow 'Nginx Full' >/dev/null 2>&1 || true
ufw --force enable >/dev/null 2>&1 || true

echo "==> [8/8] HTTPS"
if [ "$SCHEME" = "https" ]; then
  apt-get install -y certbot python3-certbot-nginx
  if certbot --nginx -d "$SITE" --non-interactive --agree-tos --register-unsafely-without-email --redirect; then
    echo "HTTPS aktif."
  else
    echo "!! HTTPS gagal. Pastikan DNS domain sudah mengarah ke IP server ini, lalu jalankan ulang skrip."
    sed -i "s|^APP_URL=.*|APP_URL=http://$SITE|" .env && php artisan config:cache
  fi
fi

echo
echo "=============================================="
echo " DesaKita sudah berjalan: $(grep '^APP_URL=' .env | cut -d= -f2-)"
echo " Admin: /admin/login  (ganti semua kata sandi demo setelah masuk!)"
echo " Database: $DB_NAME  user: $DB_USER  (sandi ada di $APP_DIR/.env)"
echo "=============================================="
