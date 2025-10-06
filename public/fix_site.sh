cat > /root/fix_site.sh <<'BASH'
#!/usr/bin/env bash
set -euo pipefail

DB="birikimglobal"
APP_DIR="/var/www/birikimglobal.nl/public"
BG_USER="bg_user"
BG_PASS="YeniSifre123!"
PHP_FPM_SVC="php8.1-fpm"

echo "== 0) dp.php ve profile.php sağlamlaştırılıyor =="

# dp.php içeriğini garanti altına al
sudo tee "$APP_DIR/dp.php" >/dev/null <<'PHP'
<?php
$host = "127.0.0.1";
$user = "bg_user";
$pass = "YeniSifre123!";
$dp   = "birikimglobal";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($host, $user, $pass, $dp);

/* PDO da lazım olursa: */
try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1;dbname=birikimglobal;charset=utf8mb4",
        "bg_user",
        "YeniSifre123!",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (Throwable $e) {
    // sessiz geç
}
?>
PHP

# profile.php bozuksa yedekten dön ve başına include ekle
if [[ -f "$APP_DIR/profile.php.bak" ]]; then
  sudo cp "$APP_DIR/profile.php.bak" "$APP_DIR/profile.php"
fi
if [[ -f "$APP_DIR/profile.php" ]] && ! grep -q "include 'dp.php';" "$APP_DIR/profile.php"; then
  sudo awk 'NR==1{print "<?php include '\''dp.php'\''; ?>"}1' \
    "$APP_DIR/profile.php" > /tmp/profile.php && sudo mv /tmp/profile.php "$APP_DIR/profile.php"
fi
sudo sed -i -E 's/^\s*\$host\s*=.*$//g; s/^\s*\$user\s*=.*$//g; s/^\s*\$pass\s*=.*$//g; s/^\s*\$dp\s*=.*$//g' "$APP_DIR/profile.php" || true

echo "== 1) tablolarda AUTO_INCREMENT ve PK fix =="

read -r -d '' SQL_FIX <<'EOSQL'
SET SESSION sql_notes=0;

-- kullanicilar
SELECT COUNT(*) INTO @has_pk FROM information_schema.TABLE_CONSTRAINTS
 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='kullanicilar' AND CONSTRAINT_TYPE='PRIMARY KEY';
SET @q := IF(@has_pk=0,
 'ALTER TABLE kullanicilar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);',
 'ALTER TABLE kullanicilar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT;');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

-- onaylar
SELECT COUNT(*) INTO @has_pk FROM information_schema.TABLE_CONSTRAINTS
 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='onaylar' AND CONSTRAINT_TYPE='PRIMARY KEY';
SET @q := IF(@has_pk=0,
 'ALTER TABLE onaylar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);',
 'ALTER TABLE onaylar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT;');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

-- danismanlar
SELECT COUNT(*) INTO @has_pk FROM information_schema.TABLE_CONSTRAINTS
 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='danismanlar' AND CONSTRAINT_TYPE='PRIMARY KEY';
SET @q := IF(@has_pk=0,
 'ALTER TABLE danismanlar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);',
 'ALTER TABLE danismanlar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT;');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

-- yatirimlar
SELECT COUNT(*) INTO @has_pk FROM information_schema.TABLE_CONSTRAINTS
 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='yatirimlar' AND CONSTRAINT_TYPE='PRIMARY KEY';
SET @q := IF(@has_pk=0,
 'ALTER TABLE yatirimlar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);',
 'ALTER TABLE yatirimlar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT;');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

-- cekimler
SELECT COUNT(*) INTO @has_pk FROM information_schema.TABLE_CONSTRAINTS
 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='cekimler' AND CONSTRAINT_TYPE='PRIMARY KEY';
SET @q := IF(@has_pk=0,
 'ALTER TABLE cekimler MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);',
 'ALTER TABLE cekimler MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT;');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

-- hesaplar
SELECT COUNT(*) INTO @has_pk FROM information_schema.TABLE_CONSTRAINTS
 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='hesaplar' AND CONSTRAINT_TYPE='PRIMARY KEY';
SET @q := IF(@has_pk=0,
 'ALTER TABLE hesaplar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id);',
 'ALTER TABLE hesaplar MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT;');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

SET SESSION sql_notes=1;
EOSQL

sudo mysql "$DB" -e "$SQL_FIX"

echo "== 2) upload limitleri =="
SITE_CONF="$(grep -Rl 'server_name .*birikimglobal' /etc/nginx/sites-enabled /etc/nginx/sites-available 2>/dev/null | head -n1 || true)"
[[ -z "${SITE_CONF}" ]] && SITE_CONF="/etc/nginx/sites-available/default"

if grep -q 'client_max_body_size' "$SITE_CONF"; then
  sudo sed -i 's/client_max_body_size .*;/client_max_body_size 100M;/' "$SITE_CONF"
else
  sudo awk '
    /server\s*\{/ {print; inserver=1; next}
    inserver && /\}/ && !done {print "    client_max_body_size 100M;"; done=1}
    {print}
  ' "$SITE_CONF" | sudo tee "$SITE_CONF.tmp" >/dev/null && sudo mv "$SITE_CONF.tmp" "$SITE_CONF"
fi

PHP_INI="$(php -r 'echo php_ini_loaded_file();')"
[[ -z "${PHP_INI}" || ! -f "${PHP_INI}" ]] && PHP_INI="/etc/php/8.1/fpm/php.ini"

sudo sed -i -E 's/^\s*upload_max_filesize\s*=.*/upload_max_filesize = 100M/; t; $a upload_max_filesize = 100M' "$PHP_INI"
sudo sed -i -E 's/^\s*post_max_size\s*=.*/post_max_size = 110M/; t; $a post_max_size = 110M' "$PHP_INI"

sudo nginx -t
sudo systemctl reload nginx
sudo systemctl reload "$PHP_FPM_SVC"

echo "== 3) test insert & kontrol =="

MYSQL_PWD="$BG_PASS" mysql -h 127.0.0.1 -u "$BG_USER" "$DB" -e \
"INSERT INTO kullanicilar (meta_id,name,surname,email,pass,phone,danisman)
 VALUES ('META_TEST','TEST','USER','test@example.com','sifre','5550000000','danisman1');
 SELECT id,meta_id,email FROM kullanicilar ORDER BY id DESC LIMIT 1;"

echo "== tamamlandı =="
BASH
