#!/bin/bash
set -e

echo "[nexcart] restoring pristine site into webroot..."
rm -rf /var/www/html
cp -a /opt/nexcart-pristine /var/www/html

# uploads directory must be writable by Apache (this IS the vulnerability -
# it's world-writable AND the app does not validate what lands in it)
mkdir -p /var/www/html/admin/uploads
chmod -R 777 /var/www/html/admin/uploads
chown -R www-data:www-data /var/www/html

# simple wait-for-it so Apache doesn't start serving a DB-less app
echo "[nexcart] waiting for database..."
for i in $(seq 1 30); do
  if mysqladmin ping -h nexcart-db -u nexcart_app -pnexcart_app_pw --silent 2>/dev/null; then
    echo "[nexcart] database is up."
    break
  fi
  sleep 2
done

echo "[nexcart] starting apache..."
exec apache2-foreground
