# 1. Ringkasan

KelasKita V2 adalah versi aplikasi untuk **UTS**. Isinya sama dengan V1, ditambah empat fitur baru: **pengumuman kelas**, **data mahasiswa**, **generator kelompok**, dan **kas kelas**.

Sama seperti V1, aplikasi ini dipakai bersama oleh satu angkatan: tanpa login, tanpa akun. Semua orang melihat data yang sama dan siapa pun bisa menambah atau mengubahnya. Semua tanggal dan jam memakai **WITA (Asia/Makassar)**.

> **V1** adalah versi tugas sebelumnya. Isinya beranda jadwal, daftar tugas, dan data mata kuliah.
> **V2** adalah versi UTS. Isinya semua fitur V1 ditambah empat fitur baru di atas.

| | V1 (versi tugas) | V2 (versi UTS) |
| --- | --- | --- |
| Beranda jadwal + tugas | ada | ada |
| Data mata kuliah & jadwal per tanggal | ada | ada |
| Pengumuman kelas | tidak ada | ada |
| Data mahasiswa | tidak ada | ada |
| Generator kelompok | tidak ada | ada |
| Kas kelas | tidak ada | ada |

Kode V1 ada di <https://github.com/arieldauddotcom/KelasKita>. Kode V2 ada di repo ini.

# 2. Memilih versi

V1 dan V2 berjalan di aplikasi yang sama. Pilihan versi disimpan di sesi, jadi hilang saat sesi baru (mis. setelah browser ditutup).

## 2.1 Modal di awal

Saat halaman pertama dibuka, muncul modal pilihan versi:

- **V2** bertanda **Default** dan menjadi pilihan utama.
- Modal menutup sendiri setelah **6 detik**.
- Modal juga bisa ditutup langsung: klik tombol **×**, klik latar gelap, atau tekan **Escape**.
- Modal hanya muncul sekali per sesi. Setelah itu tidak muncul lagi.

Gambar modalnya ada di Bab 10.

## 2.2 Tombol Ganti versi

Tombol **Ganti versi** ada di navbar, di samping badge versi yang sedang aktif (**V1** atau **V2**). Klik tombol itu untuk membuka modal lagi, lalu pilih versi lain.

## 2.3 Yang berubah saat memilih V1

- Menu **Pengumuman**, **Kelompok**, **Mahasiswa**, dan **Kas** disembunyikan dari navbar.
- Rute fitur baru ditutup. Kalau dibuka lewat URL, aplikasi mengalihkan ke beranda dengan pesan gagal.
- Pengumuman yang di-pin tidak tampil di beranda.

Fitur V1 (beranda, tugas, mata kuliah, jadwal) tetap jalan di kedua versi.

# 3. Pengumuman

Halaman `/pengumuman` dipakai untuk memberi kabar ke seluruh kelas: kelas pengganti, jadwal ujian, atau info lain.

## 3.1 Menulis pengumuman

1. Buka `/pengumuman`.
2. Isi **Judul** (wajib, maksimal 150 karakter) dan **Isi** (wajib, maksimal 5000 karakter).
3. Klik **Simpan pengumuman**. Pengumuman baru muncul di daftar bawah.

## 3.2 Pin dan hapus

- Tombol **Pin** menaruh pengumuman penting di atas daftar. Pengumuman yang di-pin juga tampil di beranda V2, di atas papan jadwal.
- Maksimal **3** pengumuman bisa di-pin. Kalau batas tercapai, aplikasi menolak dan meminta satu pin dilepas dulu.
- Tombol **Lepas pin** mengembalikan pengumuman ke urutan biasa.
- Tombol **Hapus** menghapus pengumuman.

# 4. Data mahasiswa

Halaman `/mahasiswa` menyimpan daftar anggota kelas. Data ini dipakai generator kelompok.

## 4.1 Menambah mahasiswa

1. Buka `/mahasiswa`, klik **+ Tambah mahasiswa**.
2. Isi **NIM** (wajib, maksimal 20 karakter, harus unik) dan **Nama** (wajib, maksimal 120 karakter).
3. Klik **Simpan mahasiswa**. Data langsung tampil di daftar, diurutkan menurut NIM.

## 4.2 Mengubah dan menghapus

- Tombol **Ubah** membuka form perubahan NIM dan nama.
- Tombol **Hapus** menghapus mahasiswa. Kalau mahasiswa itu ada di kelompok yang tersimpan, keanggotaannya ikut terhapus.

# 5. Generator kelompok

Halaman `/kelompok` membagi mahasiswa secara acak untuk kerja kelompok.

## 5.1 Membagi kelompok

1. Buka `/kelompok`. Halaman menampilkan jumlah mahasiswa yang tersedia.
2. Isi **Jumlah kelompok** (2 sampai 10). Default 4.
3. Klik **Acak kelompok**.

Hasilnya tampil sebagai kartu per kelompok, berisi nama dan NIM anggota. Anggota dibagi merata: selisih jumlah anggota antar kelompok paling banyak satu orang. Klik **Acak kelompok** lagi untuk mengocok ulang.

> Minimal harus ada 2 mahasiswa. Kalau kurang, aplikasi menampilkan peringatan dan menyuruh menambah data mahasiswa dulu.

## 5.2 Menyimpan hasil

1. Setelah hasil muncul, isi **Mata kuliah** dan **Nama tugas** pada form **Simpan hasil ini?**.
2. Klik **Simpan kelompok**.

Hasil tersimpan muncul di daftar **Riwayat pembagian kelompok**. Satu mahasiswa tidak boleh masuk dua kelompok dalam satu pembagian; aplikasi menolak dan menampilkan pesan.

## 5.3 Melihat dan menghapus hasil

- Riwayat menampilkan nama tugas, mata kuliah, jumlah kelompok, dan anggota tiap kelompok.
- Tombol **Hapus** menghapus satu hasil pembagian beserta anggotanya. Data mahasiswa tidak ikut terhapus.

# 6. Kas kelas

Halaman `/kas` mencatat uang kelas: iuran masuk dan pengeluaran.

## 6.1 Ringkasan saldo

Tiga kotak di atas halaman:

| Kotak | Isi |
| --- | --- |
| Total pemasukan | jumlah semua transaksi jenis pemasukan |
| Total pengeluaran | jumlah semua transaksi jenis pengeluaran |
| Saldo kas saat ini | pemasukan dikurangi pengeluaran; merah kalau minus |

## 6.2 Mencatat transaksi

1. Buka `/kas`.
2. Isi **Jenis** (Pemasukan atau Pengeluaran), **Keterangan** (wajib, maksimal 150 karakter), **Jumlah** dalam rupiah (wajib, minimal 1), dan **Tanggal** (default hari ini).
3. Klik **Catat transaksi**. Saldo langsung berubah.

## 6.3 Riwayat transaksi

Daftar di bawah form menampilkan tanggal, keterangan, jenis, dan jumlah tiap transaksi. Pemasukan bertanda **+** berwarna hijau, pengeluaran bertanda **−** berwarna merah. Tombol **Hapus** menghapus satu transaksi dan menyesuaikan saldo.

# 7. Fitur V1 yang tetap ada

## 7.1 Beranda

`/` menampilkan jadwal kuliah **besok sampai 7 hari ke depan**, dikelompokkan per tanggal dengan label relatif (Besok, Lusa, 3 hari lagi, …). Sidebar kanan menampilkan tugas terdekat: Hari ini, Besok, Minggu ini, Nanti. Di V2, pengumuman yang di-pin tampil di atas papan jadwal.

## 7.2 Jadwal per tanggal

Setiap entri jadwal menyimpan tanggal, jam mulai/selesai, metode, dan dosen pengampu sesi itu.

- **Tatap muka** wajib isi ruangan.
- **Online** wajib isi tautan kelas.
- Catatan opsional, mis. "kelas pengganti".
- Kalau mata kuliah punya lebih dari satu dosen, form jadwal menampilkan pilihan dosen pengampu.

## 7.3 Tugas

`/tugas` menampilkan semua tugas: Hari ini, Besok, Minggu ini, Nanti, dan **Riwayat tugas** untuk deadline yang sudah lewat. Filter mata kuliah langsung jalan saat dropdown berubah. Tugas tidak punya status "selesai" karena dipakai bersama.

## 7.4 Mata kuliah

`/mata-kuliah` menyimpan kode, nama, dosen (bisa lebih dari satu), dan SKS. Form tambah jadwal ada di tiap kartu mata kuliah. Menghapus mata kuliah ikut menghapus jadwal dan tugasnya.

# 8. Alur pemakaian

## 8.1 Penyiapan awal

1. **Mata kuliah** — isi di `/mata-kuliah`.
2. **Jadwal** — tambah dari kartu mata kuliah.
3. **Tugas** — tambah di `/tugas`.
4. **Mahasiswa** — isi di `/mahasiswa` (minimal 2 orang).
5. **Kelompok** — bagi di `/kelompok` bila ada tugas kelompok.
6. **Kas** — catat iuran dan pengeluaran di `/kas`.
7. **Pengumuman** — tulis info penting di `/pengumuman`, lalu pin.

## 8.2 Alur harian

1. Buka beranda: cek pengumuman yang di-pin, jadwal 7 hari ke depan, dan tugas terdekat.
2. Ada perubahan jadwal? Tambah entri jadwal baru.
3. Ada tugas baru? Tambah di `/tugas`.
4. Ada uang masuk atau keluar? Catat di `/kas`.
5. Ada kabar penting? Tulis pengumuman, lalu pin.

# 9. Halaman

| URL | Isi | Versi |
| --- | --- | --- |
| `/` | Beranda: pengumuman yang di-pin, jadwal 7 hari, tugas terdekat | V1 & V2 |
| `/tugas` | Semua tugas, filter per mata kuliah | V1 & V2 |
| `/tugas/create`, `/tugas/{id}/edit` | Form tambah/ubah tugas | V1 & V2 |
| `/mata-kuliah` | Daftar mata kuliah + jadwal + form tambah jadwal | V1 & V2 |
| `/mata-kuliah/create`, `/mata-kuliah/{id}/edit` | Form tambah/ubah mata kuliah | V1 & V2 |
| `/pengumuman` | Tulis, pin, dan hapus pengumuman | V2 |
| `/kelompok` | Generator dan riwayat pembagian kelompok | V2 |
| `/mahasiswa`, `/mahasiswa/create`, `/mahasiswa/{id}/edit` | Data mahasiswa | V2 |
| `/kas` | Kas kelas: pemasukan, pengeluaran, saldo | V2 |
| `POST /versi` | Simpan pilihan versi ke sesi | V1 & V2 |

## 9.1 Ringkasan tombol V2

| Tombol | Letak | Fungsi |
| --- | --- | --- |
| **Ganti versi** | Navbar | Buka modal pilihan V1/V2 |
| **Simpan pengumuman** | `/pengumuman` | Simpan pengumuman baru |
| **Pin** / **Lepas pin** | Tiap pengumuman | Tandai pengumuman penting (maks. 3) |
| **+ Tambah mahasiswa** | `/mahasiswa` | Buka form mahasiswa baru |
| **Acak kelompok** | `/kelompok` | Bagi mahasiswa acak ke beberapa kelompok |
| **Simpan kelompok** | Hasil pembagian | Simpan hasil dengan mata kuliah dan nama tugas |
| **Catat transaksi** | `/kas` | Simpan pemasukan atau pengeluaran |
| **Hapus** | Pengumuman, mahasiswa, hasil kelompok, transaksi | Hapus data |

# 10. Tampilan V2

Gambar diambil dari aplikasi yang berjalan di `127.0.0.1:8000`. Berkas aslinya ada di folder [`ScreenshootV2/`](../ScreenshootV2).

## Modal pilih versi

Modal muncul sekali di awal sesi. **V2** bertanda **Default** dan sudah terpilih. Modal menutup sendiri setelah 6 detik; tombol **×**, klik latar, atau **Escape** juga menutupnya.

![Modal pilih versi V1 atau V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2022.20.31.png)

## Beranda dengan pengumuman

Pengumuman yang di-pin tampil di atas papan jadwal. Badge **V2** dan tombol **Ganti versi** ada di navbar.

![Beranda V2 dengan pengumuman yang di-pin](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.34.39.png)

## Papan pengumuman

Form tulis pengumuman di atas, daftar semua pengumuman di bawah. Tiap pengumuman punya tombol Lepas pin dan Hapus.

![Papan pengumuman V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.34.59.png)

## Generator kelompok

Masukkan jumlah kelompok, lalu klik **Acak kelompok**. Hasil tampil per kelompok dan bisa disimpan.

![Generator pembagian kelompok V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.35.26.png)

## Data mahasiswa

Daftar mahasiswa diurutkan menurut NIM, dengan tombol Ubah dan Hapus di tiap baris.

![Daftar mahasiswa V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.35.55.png)

## Tambah mahasiswa

Form isian NIM dan nama lengkap.

![Form tambah mahasiswa V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.46.20.png)

## Kas kelas

Ringkasan total pemasukan, total pengeluaran, dan saldo di atas. Di bawahnya form catat transaksi dan riwayat transaksi.

![Halaman kas kelas V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.36.06.png)

## Daftar tugas

Tugas dikelompokkan per jarak deadline, dengan menu V2 di navbar.

![Daftar tugas V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.46.02.png)

## Tambah tugas

Form judul, mata kuliah, deadline, dan deskripsi opsional.

![Form tambah tugas V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.46.42.png)

## Mata kuliah

Data master beserta jadwal per tanggal dan form tambah jadwal inline di tiap kartu.

![Halaman mata kuliah V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.47.28.png)

## Tambah mata kuliah

Form kode, nama, dosen (bisa lebih dari satu), dan SKS.

![Form tambah mata kuliah V2](../ScreenshootV2/Screenshot%202026-12-14%20at%2021.47.44.png)

# 11. Menjalankan sendiri

Prasyarat: PHP 8.3+, Composer, Node.js, dan SQLite (default) atau MySQL/MariaDB.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`. Untuk SQLite:

```bash
touch database/database.sqlite
# .env: DB_CONNECTION=sqlite
```

Lalu:

```bash
php artisan migrate --seed   # skema + data demo + 22 mahasiswa
npm install
npm run dev                  # atau: npm run build
php artisan serve
```

Buka `http://localhost:8000`. Saat halaman pertama dibuka, modal versi muncul; pilih **V2**.

> Data demo di `database/seeders/DemoDataSeeder.php` memakai tanggal relatif terhadap hari ini, jadi jadwal dan tugasnya selalu terlihat "dekat". `MahasiswaSeeder` mengisi 22 mahasiswa agar generator kelompok langsung bisa dicoba.

**Stack:** Laravel 13.46 (PHP 8.3+), Blade, Tailwind CSS v4 + Vite, SQLite/MySQL, PHPUnit 12.

# 12. Struktur dan skema data

## Berkas penting

```
app/Enums/MetodeKuliah.php          TatapMuka / Online + label & warna badge
app/Enums/JenisTransaksi.php        Pemasukan / Pengeluaran + label & warna badge
app/Http/Controllers/               PapanJadwal, Tugas, MataKuliah, Pengumuman, Kelompok, Mahasiswa, Kas, Versi
app/Http/Middleware/AturVersi.php   Default versi v2 & bagikan $versi ke view
app/Http/Middleware/PastikanVersiV2.php  Blokir fitur V2 saat mode V1
app/Http/Requests/                  MataKuliah, JadwalKuliah, StoreTugas, StorePengumuman, Mahasiswa, StorePembagianKelompok, StoreTransaksiKas
app/Models/                         MataKuliah, JadwalKuliah, Tugas, Pengumuman, Mahasiswa, PembagianKelompok, AnggotaKelompok, TransaksiKas
app/Support/Tanggal.php             Label tanggal relatif & format panjang (WITA)
app/Support/GrupTugas.php           Pengelompokan tugas berdasarkan deadline
app/Support/PembagiKelompok.php     Pembagian mahasiswa acak ke beberapa kelompok
app/Support/Uang.php                Format rupiah
database/seeders/DemoDataSeeder.php Data demo (termasuk pengumuman & kas)
database/seeders/MahasiswaSeeder.php Data 22 mahasiswa untuk demo kelompok
```

## Tabel

| Tabel | Kolom penting |
| --- | --- |
| `mata_kuliah` | `kode` (unik), `nama`, `dosen` (JSON array nama), `sks`, `warna` |
| `jadwal_kuliah` | `mata_kuliah_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `metode`, `dosen`, `ruangan`, `tautan`, `catatan` |
| `tugas` | `mata_kuliah_id`, `judul`, `deskripsi`, `deadline` |
| `pengumuman` | `judul`, `isi`, `pinned` (indeks) |
| `mahasiswa` | `nim` (unik), `nama` |
| `pembagian_kelompok` | `mata_kuliah_id`, `nama_tugas`, `jumlah_kelompok` |
| `anggota_kelompok` | `pembagian_kelompok_id`, `mahasiswa_id`, `nomor_kelompok` (unik per pasangan) |
| `transaksi_kas` | `jenis` (`pemasukan`/`pengeluaran`), `keterangan`, `jumlah`, `tanggal` |

`mata_kuliah` → `jadwal_kuliah` dan `tugas` (1:N, `cascadeOnDelete`). `pembagian_kelompok` → `anggota_kelompok` (1:N), dan `mahasiswa` dipakai di `anggota_kelompok`; keduanya juga `cascadeOnDelete`.

## Aturan versi

- `AturVersi` mengisi default `v2` di sesi dan membagikan `$versi` ke semua view.
- `PastikanVersiV2` menolak rute fitur baru saat sesi berisi `v1` dan mengalihkan ke beranda dengan pesan gagal.
- Modal versi hanya dibuka sekali per sesi lewat flag `versi_ditanyakan`.

# 13. Tes dan catatan

```bash
php artisan test
```

**58 tes** mencakup fitur V1 (pengelompokan tanggal, urutan jam, online vs tatap muka, dosen wajib & *team teaching*, validasi, filter, hapus berantai) dan fitur V2 (pemilih versi, blokir fitur V2 di mode V1, pengumuman & batas pin, generator kelompok, data mahasiswa, kas dan saldo).

- **Tanpa autentikasi.** Siapa pun yang bisa membuka aplikasi bisa menambah, mengubah, dan menghapus data. Jangan taruh kredensial atau data sensitif di sini.
- **Pilihan versi hilang saat sesi baru.** Ini disengaja: modal muncul lagi di sesi berikutnya.
- Migrasi awal sempat diubah langsung saat pengembangan. Kalau punya database lama, jalankan `php artisan migrate:fresh --seed` — jangan `migrate` biasa.
- `database/*.sqlite` di-`.gitignore`.
- Setelah mengubah `resources/views/**`, jalankan `npm run build` agar kelas Tailwind baru ikut ter-compile.

# 14. Identitas

| | |
| --- | --- |
| Nama | MOHAMAD NAZRIL R. DAUD |
| NIM | 531424083 |
| Kelas | D |
| Demo live | <https://kelaskita.arieldaud.com> |
