# Hosting & Deploy Cahaya Global Travelindo (+ Cloudflare)

Panduan memasang **cahayaglobaltravelindo.com** (repo `tourtravel`, Laravel 8 + MariaDB) di VPS yang sama dengan
Visi Mandiri Abadi & Cakra Cahaya Nusantara, sampai online di balik Cloudflare.

**Isi**

0. [Gambaran](#0-gambaran)
1. [Persiapan di laptop](#1-persiapan-di-laptop)
2. [PHP 8.2 & MariaDB (sekali saja per server)](#2-php-82--mariadb-sekali-saja-per-server)
3. [Database](#3-database)
4. [Kode & `.env`](#4-kode--env)
5. [Nginx & SSL](#5-nginx--ssl)
6. [Cron & backup](#6-cron--backup)
7. [Cloudflare](#7-cloudflare)
8. [Update website](#8-update-website)
9. [Perawatan & troubleshooting](#9-perawatan--troubleshooting)

Blok `powershell` dijalankan di **laptop**. Blok `bash` dijalankan di **VPS sebagai user `deploy`**
(`ssh deploy@103.55.36.199`, prompt berakhiran `$`), kecuali disebut lain.

---

## 0. Gambaran

| Komponen | Nilai |
|---|---|
| Server | VPS IDCloudHost `103.55.36.199`, AlmaLinux 9 (sudah disiapkan lewat panduan repo `ordering-apps-cafe`, bagian 2 & 5) |
| Aplikasi | Laravel 8, PHP **8.2** (PHP-FPM, berjalan sebagai user `deploy`) |
| Folder | `/var/www/tourtravel` → Nginx `root` = `/var/www/tourtravel/public` |
| Database | MariaDB, database `travelindo`, user `travel`, hanya `127.0.0.1` |
| Admin | `https://cahayaglobaltravelindo.com/login` → `/dashboard` |
| Pembayaran | Xendit Invoice. API key disimpan di **Admin → Pengaturan pembayaran** (database), bukan di `.env` |

Aturan server tetap berlaku: tanpa CyberPanel / server email, aplikasi tidak dijalankan sebagai root, port database
tidak dibuka ke internet, isi `.env` **tidak pernah** dikirim lewat chat / email.

### Dua hal khusus project ini — wajib dibaca

1. **Jangan jalankan `php artisan config:cache` maupun `route:cache`.** Kode membaca `env('KURS_DOLLAR_TO_RUPIAH')`
   langsung; setelah `config:cache` nilainya jadi kosong → harga tampil **Rp 0** dan invoice Xendit gagal.
   `route:cache` juga gagal karena ada route berbentuk closure. Yang aman hanya `php artisan view:cache`.
2. **Route `/installer` bawaan template bisa dibuka tanpa login** dan bisa mengganti isi `.env` / menghapus semua data.
   `deploy/nginx.conf` sudah memblokirnya (404). Jangan pakai config Nginx lain tanpa blokir ini.

---

## 1. Persiapan di laptop

### 1.1 Commit file yang dibutuhkan server

`.gitignore` sudah dirapikan: `composer.lock` dan `public/css/` sekarang ikut ke Git, dump SQL & arsip backup
tidak akan pernah ter-commit.

```powershell
cd D:\xampp8.2\htdocs\wahyutravel_xendit
git add .gitignore .gitattributes composer.lock app/Plugins/*/composer.lock public/css deploy DEPLOY.md
git add -u public/storage
git commit -m "Siapkan deploy ke VPS"
git push
```

### 1.2 Kirim database & file upload (tidak lewat Git)

File upload (`storage/app`, ±100 MB) dan dump database berisi data pelanggan, jadi dikirim langsung ke VPS.
Ekspor database terbaru dulu dari phpMyAdmin (XAMPP) → database `travelindo` → **Export** → simpan sebagai
`travelindo.sql`, atau:

```powershell
D:\xampp8.2\mysql\bin\mysqldump.exe -u root --single-transaction --default-character-set=utf8mb4 --result-file=D:\travelindo.sql travelindo
tar -czf D:\uploads.tar.gz storage/app app/Plugins/AuthorizeNetGateway/vendor app/Plugins/BluesnapGateway/vendor app/Plugins/BraintreeGateway/vendor app/Plugins/ICal/vendor app/Plugins/SkrillGateway/vendor
scp D:\travelindo.sql D:\uploads.tar.gz deploy@103.55.36.199:~/
```

### 1.3 DNS

Panel tempat domain dibeli → record **A** `@` dan `www` → `103.55.36.199`. Cek: `nslookup cahayaglobaltravelindo.com`.
(Bila domain langsung dipindah ke Cloudflare, baca dulu [bagian 7](#7-cloudflare).)

---

## 2. PHP 8.2 & MariaDB (sekali saja per server)

Lewati bila `php -v` di VPS sudah menampilkan 8.2 dan `systemctl status mariadb` aktif.

```bash
sudo -i
dnf -y install https://rpms.remirepo.net/enterprise/remi-release-9.rpm
dnf -y module reset php
dnf -y module enable php:remi-8.2
dnf -y install php-fpm php-cli php-mysqlnd php-mbstring php-xml php-gd php-zip php-bcmath \
  php-intl php-opcache php-process php-soap unzip composer mariadb-server policycoreutils-python-utils
php -v                                            # PHP 8.2.x

# PHP-FPM berjalan sebagai deploy (bukan root / apache), hemat RAM (VPS 2 GB dipakai 3 aplikasi)
sed -i 's/^user = .*/user = deploy/; s/^group = .*/group = deploy/; s/^pm.max_children = .*/pm.max_children = 8/; s/^pm.start_servers = .*/pm.start_servers = 2/; s/^pm.min_spare_servers = .*/pm.min_spare_servers = 1/; s/^pm.max_spare_servers = .*/pm.max_spare_servers = 3/' /etc/php-fpm.d/www.conf
sed -i 's/^;\?expose_php.*/expose_php = Off/; s/^upload_max_filesize.*/upload_max_filesize = 20M/; s/^post_max_size.*/post_max_size = 20M/' /etc/php.ini
# Folder session PHP bawaan milik grup apache → buat folder khusus deploy (bawaan tidak diubah: update OS bisa
# mengembalikan izinnya). Tanpa ini: 500 "session_start(): ... Permission denied".
mkdir -p /var/lib/php/session-deploy /var/lib/php/wsdlcache-deploy
chown deploy:deploy /var/lib/php/session-deploy /var/lib/php/wsdlcache-deploy
chmod 700 /var/lib/php/session-deploy /var/lib/php/wsdlcache-deploy
semanage fcontext -a -e /var/lib/php/session /var/lib/php/session-deploy
semanage fcontext -a -e /var/lib/php/wsdlcache /var/lib/php/wsdlcache-deploy
restorecon -R /var/lib/php/session-deploy /var/lib/php/wsdlcache-deploy
sed -i 's#^php_value\[session.save_path\].*#php_value[session.save_path]    = /var/lib/php/session-deploy#; s#^php_value\[soap.wsdl_cache_dir\].*#php_value[soap.wsdl_cache_dir]  = /var/lib/php/wsdlcache-deploy#' /etc/php-fpm.d/www.conf
systemctl enable --now php-fpm

# MariaDB hanya mendengarkan localhost
printf '[mysqld]\nbind-address=127.0.0.1\n' > /etc/my.cnf.d/zz-local.cnf
systemctl enable --now mariadb
mysql -e "DELETE FROM mysql.global_priv WHERE User=''; DROP DATABASE IF EXISTS test; FLUSH PRIVILEGES;"
exit
```

Cek: `ss -tlnp | grep -E '3306|php'` → MariaDB `127.0.0.1:3306`. Port publik tetap hanya 22, 80, 443.

---

## 3. Database

Password dibuat acak (huruf & angka saja). Jalankan bagian 3 dan 4.3 **di sesi SSH yang sama** (`$DBPW` hilang
bila SSH ditutup). Simpan juga di password manager.

```bash
DBPW=$(openssl rand -hex 20)
sudo mysql -e "CREATE DATABASE travelindo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'travel'@'localhost' IDENTIFIED BY '$DBPW';
GRANT ALL PRIVILEGES ON travelindo.* TO 'travel'@'localhost';"
mysql -u travel -p"$DBPW" travelindo < ~/travelindo.sql
mysql -u travel -p"$DBPW" travelindo -e "SHOW TABLES;" | head      # harus muncul tabel gmz_...
```

---

## 4. Kode & `.env`

### 4.1 Ambil kode

Token GitHub: Settings → Developer settings → Personal access tokens → **Fine-grained**, repository `tourtravel`,
permission **Contents: Read-only**, beri tanggal kedaluwarsa.

```bash
sudo mkdir -p /var/www/tourtravel && sudo chown deploy: /var/www/tourtravel
git clone https://github.com/muhammadridhwan10/tourtravel.git /var/www/tourtravel
ln -s /var/www/tourtravel ~/tourtravel            # jalan pintas: cd ~/tourtravel, sama seperti project lain
```

Username = username GitHub, Password = **token**.

> Kenapa bukan langsung `git clone` di `~` seperti Visi Mandiri & Cakra? Kedua project itu aplikasi Node: Nginx hanya
> meneruskan ke port 3000/3001, tidak pernah membaca file di folder project. Laravel berbeda: Nginx harus membaca
> file di `public/` secara langsung, dan di AlmaLinux (SELinux + izin `/home/deploy` 700) Nginx diblokir membaca isi
> `/home` → hasilnya 403 / 404. Folder `/var/www` memang disiapkan untuk itu. Pemiliknya tetap user `deploy`.

### 4.2 File upload

```bash
cd /var/www/tourtravel
tar xzf ~/uploads.tar.gz
ls storage/app/public | head                      # harus ada isinya
```

### 4.3 `.env`

Kirim `.env` dari laptop (PowerShell):

```powershell
scp D:\xampp8.2\htdocs\wahyutravel_xendit\.env deploy@103.55.36.199:/var/www/tourtravel/.env
```

Lalu di VPS ubah nilainya untuk produksi (sesi SSH yang sama dengan bagian 3, karena memakai `$DBPW`):

```bash
cd /var/www/tourtravel
sed -i 's/\r$//' .env && sed -i -e '$a\' .env      # buang CRLF Windows & pastikan ada baris baru di akhir file
setenv() { sed -i "/^$1\s*=/d" .env; echo "$1=$2" >> .env; }
setenv APP_ENV production
setenv APP_DEBUG false
setenv APP_URL https://cahayaglobaltravelindo.com
setenv DB_HOST localhost
setenv DB_PORT 3306
setenv DB_DATABASE travelindo
setenv DB_USERNAME travel
setenv DB_PASSWORD "$DBPW"
setenv QUEUE_CONNECTION sync
setenv SESSION_SECURE_COOKIE true
chmod 600 .env
grep -E '^(APP_ENV|APP_DEBUG|APP_URL|DB_USERNAME|KURS)' .env      # cek ulang, tiap nilai di barisnya sendiri
php artisan tinker --execute="var_dump(env('KURS_DOLLAR_TO_RUPIAH'));"   # harus angka, mis. string(5) "15500"
```

- `APP_DEBUG=false` **wajib**: bila `true`, halaman error menampilkan password database & kunci API.
- `APP_KEY` **jangan** diganti / jangan `key:generate`: data terenkripsi & sesi lama jadi tidak terbaca.
- `QUEUE_CONNECTION=sync`: tidak ada worker antrean di server, jadi job dijalankan langsung.

### 4.4 Install & izin folder

```bash
cd /var/www/tourtravel
composer install --no-dev --optimize-autoloader --ignore-platform-req=php
rm -f public/storage && php artisan storage:link
mkdir -p public/plugins && php artisan plugin:link
php artisan view:cache                            # JANGAN config:cache / route:cache (lihat bagian 0)

chmod -R u+rwX storage bootstrap/cache
sudo semanage fcontext -a -t httpd_sys_content_t    "/var/www/tourtravel(/.*)?"
sudo semanage fcontext -a -t httpd_sys_rw_content_t "/var/www/tourtravel/(storage|bootstrap/cache)(/.*)?"
sudo restorecon -R /var/www/tourtravel
```

Bila `composer install` gagal karena versi PHP / ekstensi, baca baris error-nya (biasanya ekstensi `php-xxx` yang
belum terpasang → `sudo dnf -y install php-xxx && sudo systemctl restart php-fpm`).

---

## 5. Nginx & SSL

```bash
cd /var/www/tourtravel
sudo cp deploy/nginx.conf /etc/nginx/conf.d/cahayaglobaltravelindo.conf
sudo nginx -t && sudo systemctl reload nginx
curl -sI -H "Host: cahayaglobaltravelindo.com" http://127.0.0.1 | head -3          # HTTP/1.1 200 OK
curl -s  -o /dev/null -w '%{http_code}\n' -H "Host: cahayaglobaltravelindo.com" http://127.0.0.1/installer   # 404
```

`502 Bad Gateway` → lihat [troubleshooting](#9-perawatan--troubleshooting). Halaman "Welcome to nginx" → config belum tersalin.

SSL (DNS sudah mengarah ke VPS, **DNS only** bila sudah di Cloudflare):

```bash
sudo certbot --nginx --redirect --agree-tos -m EMAIL_ANDA -d cahayaglobaltravelindo.com -d www.cahayaglobaltravelindo.com
```

Buka **https://cahayaglobaltravelindo.com** dan **https://cahayaglobaltravelindo.com/login**.

### Setelah online

1. Login admin → **Pengaturan → Pembayaran → Xendit**: ganti API key ke **live** (secret key mode Live dari
   dashboard Xendit). Uji satu pesanan bernominal kecil sampai status **Lunas**.
2. Status bayar dicek saat pelanggan kembali dari halaman Xendit (`success_redirect_url`), jadi **tidak perlu**
   mendaftarkan callback/webhook di dashboard Xendit.
3. Kirim email uji (mis. pesan lewat form kontak / pesanan) untuk memastikan SMTP port 587 jalan.
4. Periksa gambar tour, logo, dan halaman lain tidak ada yang rusak.

---

## 6. Cron & backup

### 6.1 Scheduler Laravel (sinkronisasi iCal)

```bash
echo '* * * * * deploy cd /var/www/tourtravel && /usr/bin/php artisan schedule:run >> /dev/null 2>&1' | sudo tee /etc/cron.d/tourtravel
```

### 6.2 Backup harian

```bash
cd /var/www/tourtravel
chmod +x deploy/backup.sh
echo '45 2 * * * root /var/www/tourtravel/deploy/backup.sh >> /var/log/tourtravel-backup.log 2>&1' | sudo tee /etc/cron.d/tourtravel-backup
sudo deploy/backup.sh                             # → "Backup selesai: /var/backups/tourtravel (...)"
```

Database + `storage/app` disimpan 14 hari di `/var/backups/tourtravel`. **Seminggu sekali** salin ke laptop:

```bash
sudo sh -c 'cp /var/backups/tourtravel/*-$(date +%F).* /home/deploy/ && chown deploy: /home/deploy/*.gz'
```

```powershell
scp deploy@103.55.36.199:~/*.gz D:\backup-travel\
```

Lalu hapus salinan di home: `rm ~/db-*.gz ~/uploads-*.gz`.

**Restore** ke server baru: kerjakan bagian 2–3 (tanpa import `travelindo.sql`), lalu:

```bash
gunzip -c ~/db-YYYY-MM-DD.sql.gz | mysql -u travel -p"$DBPW" travelindo
```

Lanjut bagian 4, dan di 4.2 pakai `tar xzf ~/uploads-YYYY-MM-DD.tar.gz -C /var/www/tourtravel`.

---

## 7. Cloudflare

Sama seperti panduan Visi Mandiri Abadi bagian 6, dengan nama domain ini.

### 7.1 Tambahkan domain

dash.cloudflare.com → **Add a domain** → `cahayaglobaltravelindo.com` → paket **Free**. DNS → Records:

| Type | Name | Content | Proxy status |
|---|---|---|---|
| A | `@` | `103.55.36.199` | **DNS only** (abu-abu) dulu |
| A | `www` | `103.55.36.199` | **DNS only** dulu |

Jangan hapus record MX / TXT email bila email domain dilayani pihak lain. Ganti nameserver domain ke 2 nameserver
Cloudflare, tunggu status **Active**.

### 7.2 Pengaturan

- **SSL/TLS → Overview**: **Full (strict)** (bukan Flexible).
- **SSL/TLS → Edge Certificates**: Always Use HTTPS = On, Minimum TLS = 1.2.
- **Security → Settings**: Security Level = Medium.
- **Security → WAF → Custom rules**: `Lindungi login admin`,
  expression `(http.request.uri.path eq "/login") or (starts_with(http.request.uri.path, "/dashboard"))`,
  action **Managed Challenge**.
- **Caching**: bawaan. **Jangan** "Cache Everything" (halaman pesanan & dashboard berisi data pribadi).

### 7.3 Urutan dengan firewall Cloudflare-only

`realip` (`00-cloudflare-realip.conf`) berlaku untuk seluruh server; bila sudah dijalankan untuk domain lain, tidak perlu
diulang. Yang perlu diperhatikan adalah **firewall** (`cloudflare.sh firewall`, bagian 6.6 panduan VMA):

- **Belum aktif** di server → ikuti urutan biasa: certbot (bagian 5) dengan DNS only → ubah `@` & `www` ke **Proxied**.
- **Sudah aktif** → Let's Encrypt tidak bisa menjangkau VPS secara langsung. Buka sementara, pasang SSL, kunci lagi:

  ```bash
  sudo bash ~/visimandiriabadi/deploy/cloudflare.sh open
  sudo certbot --nginx --redirect --agree-tos -m EMAIL_ANDA -d cahayaglobaltravelindo.com -d www.cahayaglobaltravelindo.com
  ```

  Ubah `@` & `www` ke **Proxied**, cek `curl.exe -sI https://cahayaglobaltravelindo.com | findstr /i server` →
  `server: cloudflare`, lalu `sudo bash ~/visimandiriabadi/deploy/cloudflare.sh firewall`.

---

## 8. Update website

Di laptop: commit & `git push`. Lalu di VPS:

```bash
cd /var/www/tourtravel
git pull
composer install --no-dev --optimize-autoloader --ignore-platform-req=php
php artisan migrate --force                       # hanya bila ada file baru di database/migrations
php artisan view:clear && php artisan view:cache
sudo systemctl reload php-fpm
```

Perubahan `.env` langsung berlaku (karena config tidak di-cache); cukup `sudo systemctl reload php-fpm`.

---

## 9. Perawatan & troubleshooting

| Kapan | Apa |
|---|---|
| Setiap minggu | Salin backup ke laptop ([6.2](#62-backup-harian)) |
| Setiap bulan | `composer audit`; cek `storage/logs/laravel.log` tidak membengkak |
| Bila situs lambat / CPU tinggi | `top`, `sudo tail -50 /var/log/nginx/error.log`, `tail -50 storage/logs/laravel.log` |

| Keperluan | Perintah |
|---|---|
| Log aplikasi | `tail -50 /var/www/tourtravel/storage/logs/laravel.log` |
| Log PHP-FPM / Nginx | `sudo tail -50 /var/log/php-fpm/www-error.log` · `sudo tail -50 /var/log/nginx/error.log` |
| Restart PHP / Nginx | `sudo systemctl reload php-fpm` · `sudo nginx -t && sudo systemctl reload nginx` |
| Masuk database | `sudo mysql travelindo` |

| Gejala | Penyebab & solusi |
|---|---|
| **502 Bad Gateway** | PHP-FPM mati: `sudo systemctl status php-fpm`, lalu `sudo systemctl restart php-fpm`. |
| **500 Server Error** (halaman putih) | Baca `storage/logs/laravel.log`. Sering: izin folder → ulangi blok izin & `restorecon` di 4.4. |
| `Permission denied` di `storage/...` | SELinux / izin: `sudo restorecon -R /var/www/tourtravel` dan `chmod -R u+rwX storage bootstrap/cache`. |
| `SQLSTATE[HY000] [1045] Access denied` | `DB_PASSWORD` di `.env` salah / kosong. Reset: `sudo mysql -e "ALTER USER 'travel'@'localhost' IDENTIFIED BY 'passwordbaru';"` lalu sesuaikan `.env`. |
| Harga tampil **Rp 0**, invoice Xendit gagal | Ada yang menjalankan `config:cache`. Perbaiki: `php artisan config:clear && sudo systemctl reload php-fpm`. |
| Gambar tidak muncul | `ls -la public/storage` harus menunjuk ke `/var/www/tourtravel/storage/app/public`; bila tidak: `rm public/storage && php artisan storage:link`. |
| Ikon / tampilan plugin rusak | `php artisan plugin:link`. |
| CSS hilang / tampilan berantakan | `public/css` belum ter-commit (bagian 1.1). |
| Login admin selalu kembali ke halaman login | Buka lewat `https://cahayaglobaltravelindo.com` (sesuai `APP_URL`), bukan IP / http. |
| Email tidak terkirim | Port 465 diblokir firewall server; pakai `MAIL_PORT=587` + `MAIL_ENCRYPTION=tls`. |
| Cloudflare **521 / 522 / 525 / 526**, *too many redirects* | Sama seperti panduan VMA bagian 9 (Nginx mati, daftar IP firewall lama, mode SSL bukan Full (strict)). |
