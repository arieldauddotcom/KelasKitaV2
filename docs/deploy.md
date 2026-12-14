# 1. Deploy ke InfinityFree

Panduan ini menjelaskan cara memasang KelasKita V2 di **InfinityFree** sebagai salinan cadangan. Untuk homeserver, lihat Bab 2.

## 1.1 Yang disiapkan

Satu perintah membuat paket siap unggah:

```bash
bash docs/paket-infinityfree.sh
```

Hasilnya:

| Berkas | Isi |
| --- | --- |
| `deploy-infinityfree/` | isi folder ini = isi `htdocs` di InfinityFree |
| `KelasKita-infinityfree.zip` | arsip yang sama, untuk diunggah sekaligus |
| `deploy-infinityfree/BACA-SAYA.txt` | langkah singkat dan token install |

Paket sudah memuat:

- `core/vendor/` lengkap tanpa paket dev (hosting ini tidak punya Composer).
- `build/` hasil `npm run build` (hosting ini tidak punya Node.js).
- `core/.env` dengan `APP_KEY` baru dan `APP_ENV=production`.
- `install.php` sekali pakai untuk menjalankan migrasi tanpa SSH.

## 1.2 Batasan InfinityFree

| Hal | Kondisi |
| --- | --- |
| Akses | FTP dan File Manager, tanpa SSH |
| PHP | 8.3 (pilih di panel kalau ada pilihan versi) |
| Database | MySQL saja, tidak ada SQLite |
| Folder publik | `htdocs` |
| Composer & Node.js | tidak ada, jadi dijalankan di komputer sendiri |
| Cron dan queue worker | tidak ada, jadi `QUEUE_CONNECTION=sync` |

Karena itu aplikasi disusun seperti ini:

```
htdocs/
├── index.php        titik masuk, mengarah ke core/
├── .htaccess        aturan rewrite Laravel
├── build/           CSS, JS, dan font hasil Vite
├── favicon.ico
├── robots.txt
├── install.php      pemasang sekali pakai (hapus setelah dipakai)
└── core/            kode aplikasi + vendor + storage
    ├── .env
    ├── app/ bootstrap/ config/ database/ resources/ routes/ storage/ vendor/
    └── .htaccess    menolak semua akses dari browser
```

`core/` sengaja ada di dalam `htdocs` supaya cukup satu folder unggahan. Berkas `core/.htaccess` menolak akses browser ke kode dan `.env`.

## 1.3 Langkah pasang

### Langkah 1 — Siapkan paket

```bash
bash docs/paket-infinityfree.sh
```

Catat **token install** yang tampil di akhir perintah. Token yang sama ada di `deploy-infinityfree/BACA-SAYA.txt`.

### Langkah 2 — Buat akun dan database

1. Daftar di <https://infinityfree.com>, lalu buat akun hosting.
2. Tunggu sampai domain gratis aktif, mis. `kelaskita.infinityfreeapp.com`.
3. Buka **MySQL Databases** di panel. Buat database, mis. `kelaskita`.
4. Catat empat nilai ini:
   - `DB_HOST` — mis. `sql301.infinityfree.com`
   - `DB_DATABASE` — mis. `if0_38123456_kelaskita`
   - `DB_USERNAME` — mis. `if0_38123456`
   - `DB_PASSWORD` — kata sandi yang Anda isi

### Langkah 3 — Isi `.env`

Buka `deploy-infinityfree/core/.env` di komputer, lalu isi:

```env
APP_URL=https://kelaskita.infinityfreeapp.com
DB_HOST=sql301.infinityfree.com
DB_DATABASE=if0_38123456_kelaskita
DB_USERNAME=if0_38123456
DB_PASSWORD=kata-sandi-anda
```

Jangan ubah `APP_KEY`. Kunci itu sudah dibuat untuk paket ini.

### Langkah 4 — Unggah ke `htdocs`

**Cara A — File Manager (mudah):**

1. Buka **File Manager** di panel, masuk ke folder `htdocs`.
2. Hapus berkas contoh bawaan (`index2.html`, `default.php`, atau sejenisnya).
3. Unggah `KelasKita-infinityfree.zip`.
4. Klik kanan arsip → **Extract**. Pastikan hasilnya langsung di `htdocs`, bukan di subfolder.

**Cara B — FTP (lebih cepat untuk banyak berkas):**

1. Sambungkan klien FTP (FileZilla) dengan host, username, dan password dari panel.
2. Unggah **isi** `deploy-infinityfree/` ke `htdocs`. Jangan unggah foldernya.

Sesudah unggah, `htdocs/index.php` dan `htdocs/core/` harus ada.

### Langkah 5 — Jalankan pemasang

Buka di browser:

```
https://kelaskita.infinityfreeapp.com/install.php?token=TOKEN-ANDA
```

Tambahkan `&seed=1` kalau ingin mengisi data demo (mata kuliah, jadwal, tugas, pengumuman, kas, 22 mahasiswa):

```
https://kelaskita.infinityfreeapp.com/install.php?token=TOKEN-ANDA&seed=1
```

Halaman itu menampilkan pesan teks: versi PHP, koneksi database, lalu hasil migrasi.

### Langkah 6 — Hapus pemasang

1. Hapus `htdocs/install.php` lewat File Manager atau FTP.
2. Buka `https://kelaskita.infinityfreeapp.com`. Beranda harus tampil.
3. Aktifkan **Free SSL** di panel, lalu tunggu sampai sertifikat aktif.

## 1.4 Kalau ada masalah

| Gejala | Penyebab dan tindakan |
| --- | --- |
| Halaman putih, HTTP 500 | Lihat `core/storage/logs/laravel.log`. Biasanya folder `storage/` tidak bisa ditulis. Set permission folder ke `755` dan berkas ke `644`. |
| `could not find driver` | Pilih PHP 8.3 di panel, pastikan ekstensi `pdo_mysql` aktif. |
| `SQLSTATE[HY000] [1045] Access denied` | `DB_USERNAME` atau `DB_PASSWORD` salah. Nama database InfinityFree selalu berawalan `if0_`. |
| `Connection refused` saat install | `DB_HOST` harus host MySQL dari panel, bukan `localhost`. |
| `Composer detected issues in your platform: ... require a PHP version ">= 8.3.0"` | Panel masih memakai PHP 8.2. Ganti ke PHP 8.3 di menu **PHP Configuration**. Paket ini dibangun di PHP 8.5, tetapi cukup PHP 8.3. |
| Halaman 404 di semua URL | `htdocs/.htaccess` tidak ikut terunggah. Berkas itu memuat aturan rewrite dan `DirectoryIndex index.php`. |
| Halaman 403 di semua URL | `core/.htaccess` ikut terpasang di `htdocs`. Pastikan `.htaccess` Laravel ada di `htdocs/.htaccess` dan hanya `core/.htaccess` yang menolak akses. |
| Tampilan tanpa warna | Folder `build/` tidak terunggah. Unggah ulang `build/manifest.json` dan `build/assets/`. |
| `Vite manifest not found` | Sama seperti di atas: `htdocs/build/manifest.json` belum ada. |
| Modal versi tidak muncul | Normal. Modal muncul sekali per sesi; pakai tombol **Ganti versi** di navbar. |
| Unggah zip gagal | Arsip terlalu besar untuk File Manager. Pakai FTP. |

## 1.5 Memperbarui salinan

Sesudah ada perubahan kode:

1. Jalankan `bash docs/paket-infinityfree.sh` lagi.
2. Unggah ulang `index.php`, `build/`, `core/app/`, `core/resources/`, `core/routes/`, `core/config/`, dan `core/vendor/` ke `htdocs`.
3. Kalau ada migrasi baru, unggah ulang `install.php` dan buka dengan token baru. Hapus lagi sesudah selesai.
4. Jangan timpa `core/.env` dan `core/storage/`.

Data di InfinityFree tidak tersalin otomatis dari homeserver. Salinan ini untuk tampilan cadangan, bukan sinkronisasi data.

## 1.6 Catatan keamanan

- Aplikasi ini tanpa login. Siapa pun yang tahu URL bisa mengubah data.
- Jangan taruh data pribadi atau kata sandi di salinan InfinityFree.
- Hapus `install.php` sesudah dipakai. Tanpa token, berkas itu menolak akses, tetapi lebih aman dihapus.
- `APP_DEBUG=false` wajib di hosting publik. Pesan galat yang detail membuka isi `.env` di layar.

# 2. Deploy ke homeserver

Homeserver dipasang manual. Langkah bakunya:

```bash
git clone https://github.com/arieldauddotcom/KelasKitaV2.git
cd KelasKitaV2
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Isi `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan kredensial MySQL/MariaDB. Lalu:

```bash
php artisan migrate --force
npm ci && npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Arahkan docroot web server ke folder `public/`. Beri izin tulis ke `storage/` dan `bootstrap/cache/` untuk user PHP (mis. `www-data`). Contoh Nginx:

```nginx
server {
    listen 80;
    server_name kelaskita.contoh.com;
    root /var/www/KelasKitaV2/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
}
```

Sesudah mengubah kode: `git pull`, `composer install --no-dev`, `npm run build`, `php artisan migrate --force`, lalu ulangi tiga perintah cache.
