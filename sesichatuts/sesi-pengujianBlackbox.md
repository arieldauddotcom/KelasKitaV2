# Lampiran Sesi Chat LLM · UTS Implementasi & Pengujian Perangkat Lunak

- **Nama:** MOHAMAD NAZRIL R. DAUD
- **NIM:** 531424083
- **Kelas:** D (Sistem Informasi)
- **Fokus Sesi Ini:** Pengerjaan UTS — Pengujian *Black-Box Testing* (Analisis Nilai Batas) dan Penyusunan Laporan
- **Sesi Upgrade Aplikasi (V1 ke V2):** Tercatat pada berkas terpisah `freebuff-chat-2026-12-14T08-04-49.432Z.md` di root repositori
- **Aplikasi:** KelasKita V2 (`https://github.com/arieldauddotcom/KelasKitaV2`)
- **Tanggal Sesi:** 15–17 Desember 2026 (WITA)
- **Catatan Keamanan:** Seluruh kata sandi, kredensial basis data lokal, dan token akses telah disamarkan (`[DISAMARKAN]`) sesuai ketentuan UTS.

---

## Ringkasan Alur Interaksi Sesi Chat

### 1. Permintaan Awal Mahasiswa

> halo bantu saya mengerjakan tugas uts mata kuliah IMPLEMENTASI & PENGUJIAN PERANGKAT LUNAK ini. panduan uts dari dosen anda bisa anda baca di `filedaridosendokumenutsdanuas/Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html`

**Tindakan Asisten:**
- Membaca panduan lengkap `Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html` beserta struktur repositori KelasKita V2 (`README.md`, controller, request, model, dan view Blade).
- Mengidentifikasi kandidat fitur yang memiliki aturan batas dan percabangan jelas, lalu meminta klarifikasi ruang lingkup UTS.

---

### 2. Klarifikasi Instruksi Resmi UTS dari Mahasiswa

> uts hanya black box aja dulu ini instruksi dari dosen juga "UTS · Black-Box Testing dengan Analisis Nilai Batas
> Kerjakan secara perorangan.
>
> Lanjutkan aplikasi Tugas hingga memiliki sekitar tiga fitur yang berfungsi. Uji satu fitur dengan Analisis Nilai Batas (*Boundary Value Analysis*).
>
> 1. Pilih satu aturan yang punya batas jelas, misalnya batas jumlah item, panjang teks, atau ukuran berkas. Tulis aturannya dan sebutkan nilai batasnya.
> 2. Pilih nilai terdekat di bawah batas, nilai tepat pada batas, dan nilai terdekat di atasnya. Tulis hasil yang diharapkan untuk tiap nilai sebelum menjalankan uji.
> 3. Masukkan setiap nilai lewat antarmuka aplikasi. Jaga isian lain tetap valid dan sama. Catat hasil aktual, tentukan lulus atau gagal dengan membandingkannya dengan hasil yang diharapkan, lalu sertakan bukti uji.
>
> Kumpulkan satu **laporan PDF**. Jika memakai LLM untuk UTS, sertakan lampiran sesi chat yang digunakan.
>
> ### Struktur laporan UTS
>
> 1. **Identitas dan aplikasi.** Tulis nama, NIM, kelas, nama aplikasi, dan tautan repositori GitHub.
> 2. **Fitur dan aturan batas.** Sebutkan fitur yang diuji, aturan yang berlaku, dan nilai batas yang dipilih.
> 3. **Tabel kasus uji.** Buat satu baris untuk setiap nilai uji. Isi dengan masukan, hasil yang diharapkan, hasil aktual, dan status lulus atau gagal.
> 4. **Bukti dan kesimpulan.** Hubungkan bukti eksekusi dengan kasus ujinya. Jelaskan apakah hasilnya sesuai dengan aturan.
>
> Jika file sesi chat terlalu besar untuk dilampirkan, cantumkan tautan langsung ke file tersebut di GitHub yang dapat dibuka dosen. Samarkan kata sandi dan token akses pada salinan sesi chat."

*(Disertai tangkapan layar laman pengumpulan UTS pada LMS dengan batas pengumpulan 17 Desember 2026 pukul 23.59.)*

---

### 3. Pemilihan Fitur, Perancangan Kasus Uji, dan Eksekusi Langsung di Antarmuka

**Analisis dan Desain Kasus Uji (Asisten):**
- Memeriksa antarmuka Blade fitur-fitur KelasKita V2 (`/pengumuman`, `/kelompok`, `/kas`, `/mata-kuliah`).
- Memilih fitur **Pin Pengumuman Kelas (`/pengumuman`)** dengan aturan batas `PIN-01`: maksimal **3** pengumuman yang dapat dipin (`PengumumanController::BATAS_PIN = 3`).
- Menetapkan tiga nilai uji Analisis Nilai Batas (*Boundary Value Analysis*) beserta hasil yang diharapkan (*oracle*) sebelum eksekusi:
  1. **BB-01 (`2`, di bawah batas):** aksi pin ke-2 diterima dengan pesan `"Pengumuman dipin ke atas."`.
  2. **BB-02 (`3`, tepat pada batas):** aksi pin ke-3 diterima dengan pesan `"Pengumuman dipin ke atas."`.
  3. **BB-03 (`4`, di atas batas):** aksi pin ke-4 ditolak dengan pesan `"Maksimal 3 pengumuman yang bisa dipin. Lepas pin salah satu dulu."`.

**Persiapan Lingkungan Uji Terisolasi:**
- Memeriksa konfigurasi lokal (`DB_CONNECTION=mysql`, `DB_DATABASE=KelasKita`, `DB_USERNAME=[DISAMARKAN]`, `DB_PASSWORD=[DISAMARKAN]`) dan memverifikasi `tests/Feature/PengumumanTest.php` (4 test, 20 assertions, seluruhnya lulus).
- Menyiapkan basis data SQLite terisolasi dan menjalankan `php artisan migrate --seed --force` (`DemoDataSeeder` + `MahasiswaSeeder`) agar basis data utama lokal tidak berubah.
- Menjalankan server pengembangan lokal pada `http://127.0.0.1:8088` dari direktori `public/` menggunakan router Laravel.

**Eksekusi Pengujian Antarmuka di Browser (Chromium):**
- Membuka `http://127.0.0.1:8088/pengumuman` pada mode KelasKita V2.
- Menyiapkan kondisi awal: menambahkan pengumuman valid ke-4 (`Pengumpulan laporan UTS IPPL`) melalui formulir antarmuka, lalu melepas pin `Patungan cetak modul` agar tersisa tepat 1 pengumuman dipin (`Kelas pengganti Jumat`) dari 4 pengumuman valid.
- Mengambil tangkapan layar penuh (viewport `1280x1450`) agar bilah navigasi, banner notifikasi, dan seluruh 4 kartu pengumuman terlihat utuh dalam satu gambar:
  - `docs/bukti-uts-bva/00-kondisi-awal-1-pin.png`: kondisi awal (1 dipin, 3 belum dipin).
  - `docs/bukti-uts-bva/01-bb01-pin-ke-2.png`: hasil `BB-01`, banner hijau `"Pengumuman dipin ke atas."`, total 2 kartu berlabel `Dipin` → **Lulus**.
  - `docs/bukti-uts-bva/02-bb02-pin-ke-3.png`: hasil `BB-02`, banner hijau `"Pengumuman dipin ke atas."`, total 3 kartu berlabel `Dipin` → **Lulus**.
  - `docs/bukti-uts-bva/03-bb03-pin-ke-4-ditolak.png`: hasil `BB-03`, banner merah `"Maksimal 3 pengumuman yang bisa dipin. Lepas pin salah satu dulu."`, total tetap 3 kartu berlabel `Dipin` → **Lulus**.
  - `docs/bukti-uts-bva/04-verifikasi-beranda-v2.png`: verifikasi halaman Beranda V2 (`/`) menampilkan tepat 3 pengumuman yang dipin pada panel `PENGUMUMAN KELAS`.
- Menghentikan server uji lokal dan menghapus berkas basis data uji sementara setelah seluruh bukti diverifikasi.

---

### 4. Penyusunan Laporan Awal & Pembuatan Laporan Google Docs Sesuai Gaya Laporan Sebelumnya

> oke nice. sekarang saya mau laporannya masukkan ke google docs dan format gayanya seperti laporan pada umumnya anda bisa lihat gaya gaya format laporan sebelumnya di google docx saya

**Tindakan Asisten:**
- Memeriksa dokumen laporan sebelumnya di Google Drive mahasiswa (`LAPORAN SISTEM PENDUKUNG KEPUTUSAN`, format Universitas Negeri Gorontalo dengan font *Times New Roman*, cover rata tengah beserta logo resmi UNG, margin A4, dan tabel berheader biru lembut).
- Membuat dokumen Google Docs baru berjudul `LAPORAN UTS IPPL - Black-Box Testing Analisis Nilai Batas (KelasKita V2)`, menyusun seluruh 4 bagian wajib UTS dan Lampiran, mengunggah logo UNG serta 5 gambar bukti uji, dan menyesuaikan spasi sehingga dokumen tersusun rapi dalam 10 halaman utuh tanpa tabel terpecah.

---

### 5. Penyempurnaan Struktur Bernomor, Audit Tautan, dan Pemisahan Sesi Chat

> coba liat sekarang di google docx. saya mau tidak perlu pakai bab karena hanya 10 halaman, tapi apakah di petunjuk harus pakai bab?
>
> crosscheck audit verifikasi kembali apakah sudah sesuai instruksi panduan dari dosen
>
> iya dan sesi chat pengerjaan uts juga di duplicate ke root juga tulis sesi chat fokus laporan untuk sesi upgrade aplikasinya yang freebuff itu

**Tindakan Asisten:**
- Mengganti judul `BAB I`–`BAB IV` menjadi penomoran bagian sesuai petunjuk UTS (`1. Identitas dan Aplikasi`, `2. Fitur dan Aturan Batas`, `3. Tabel Kasus Uji`, `4. Bukti dan Kesimpulan`, serta `Lampiran: Sesi Chat Penggunaan LLM`), membersihkan tab/spasi nyasar, serta menyeragamkan font cover menjadi *Times New Roman*.
- Melakukan audit silang terhadap soal UTS dan panduan praktik dosen, memperbarui tabel Lampiran (`Tabel L.1`) agar membedakan dengan jelas:
  - **Sesi Chat Fokus Laporan & Pengujian UTS (Black-Box BVA):** `sesi-pengujianBlackbox.md` (diduplikasi ke root repositori dan di `docs/sesi-pengujianBlackbox.md`).
  - **Sesi Chat Upgrade Aplikasi (V1 ke V2 — Freebuff):** `freebuff-chat-2026-12-14T08-04-49.432Z.md`.
- Menjalankan verifikasi ekspor PDF dan pemeriksaan kode status HTTP pada seluruh tautan GitHub di Lampiran.
