# KelasKita

Papan informasi kelas untuk satu angkatan: **jadwal kuliah** beberapa hari ke depan dan **daftar tugas** berdeadline, dalam satu beranda. Tanpa login, tanpa akun — semua orang di kelas melihat informasi yang sama dan siapa pun bisa menambah atau mengubahnya.

Zona waktu aplikasi: **Asia/Makassar (WITA)**. Semua tanggal dan jam yang ditampilkan memakai WITA, tidak mengikuti zona waktu perangkat.

**Demo live:** <https://kelaskita.arieldaud.com> — aplikasi yang sudah berjalan di homeserver pribadi, bisa langsung dipakai tanpa memasang apa pun.

**Demo live (Backup):** <https://kelaskita.infinityfree.me/> — terpasang di infinityfree

## Untuk UTS: V1 dan V2

Aplikasi ini punya dua versi. Saat pertama dibuka, muncul modal untuk memilih versi. Default-nya **V2**. Pilihan bisa diganti kapan saja lewat tombol **Ganti versi** di navbar.

| Versi | Isi | Kode |
| --- | --- | --- |
| **V1** | Versi tugas sebelumnya: beranda, jadwal, tugas, dan mata kuliah. | <https://github.com/arieldauddotcom/KelasKita> |
| **V2** | Versi untuk UTS: semua isi V1 ditambah pengumuman, generator kelompok, data mahasiswa, dan kas kelas. | repo ini |

V1 dan V2 berjalan di aplikasi yang sama. Pilihan versi disimpan di sesi, jadi hilang saat sesi baru. Saat V1 dipilih, menu dan rute fitur baru ditutup oleh middleware `versi.v2`. Pengumuman yang di-pin juga hanya tampil di beranda V2.

Panduan lengkap V2 dalam bentuk PDF: [`KelasKitaV2-Panduan.pdf`](KelasKitaV2-Panduan.pdf). Sumbernya `docs/panduan-v2.md`; bangun ulang dengan `bash docs/build-panduan.sh v2`.

## Pengujian Perangkat Lunak (UTS & UAS)

Aplikasi **KelasKita V2** telah diuji menggunakan dua pendekatan yang saling melengkapi pada fitur inti **Pin Pengumuman Kelas (`/pengumuman`)**: **Black-Box Testing (UTS)** dari sisi spesifikasi antarmuka pengguna dan **White-Box Testing (UAS)** dari sisi struktur percabangan kode internal.

### 1. Pengujian Black-Box Testing — Analisis Nilai Batas (UTS)

Mengikuti ketentuan UTS (*Boundary Value Analysis*):

- **Fitur yang diuji:** Pin Pengumuman Kelas pada halaman `/pengumuman` di KelasKita V2.
- **Aturan batas (`PIN-01`):** Maksimal **3** pengumuman dapat dipin ke atas dan tampil pada panel Pengumuman Kelas di Beranda V2 (`PengumumanController::BATAS_PIN = 3`). Jika sudah ada 3 pengumuman dipin, penyematan berikutnya harus ditolak.
- **Nilai batas yang dipilih (BVA 3 nilai):** `2` (terdekat di bawah batas), `3` (tepat pada batas), dan `4` (terdekat di atas batas), dengan kondisi awal seragam: 4 pengumuman valid, 1 dipin, tanpa mengubah data lain selama eksekusi.

| ID | Posisi Batas | Masukan & Kondisi Awal (`/pengumuman`) | Hasil yang Diharapkan | Hasil Aktual | Status | Bukti |
| --- | --- | --- | --- | --- | :---: | --- |
| **BB-01** | Di bawah batas (`2`) | 4 pengumuman valid, 1 dipin. Klik **Pin di beranda** pada kartu ke-2 (target total: 2). | Diterima; pesan sukses `"Pengumuman dipin ke atas."`, total dipin 2. | Banner hijau `"Pengumuman dipin ke atas."`, tampil 2 kartu berlabel `Dipin`. | **Lulus** | [Gambar BB-01](docs/bukti-uts-bva/01-bb01-pin-ke-2.png) |
| **BB-02** | Tepat pada batas (`3`) | 4 pengumuman valid, 2 dipin. Klik **Pin di beranda** pada kartu ke-3 (target total: 3). | Diterima; pesan sukses `"Pengumuman dipin ke atas."`, total dipin 3. | Banner hijau `"Pengumuman dipin ke atas."`, tampil 3 kartu berlabel `Dipin`. | **Lulus** | [Gambar BB-02](docs/bukti-uts-bva/02-bb02-pin-ke-3.png) |
| **BB-03** | Di atas batas (`4`) | 4 pengumuman valid, 3 dipin. Klik **Pin di beranda** pada kartu ke-4 (target total: 4). | Ditolak; pesan gagal `"Maksimal 3 pengumuman yang bisa dipin. Lepas pin salah satu dulu."`, total tetap 3. | Banner merah penolakan sesuai aturan, kartu ke-4 tetap belum dipin, total tetap 3. | **Lulus** | [Gambar BB-03](docs/bukti-uts-bva/03-bb03-pin-ke-4-ditolak.png) |

- **Kesimpulan UTS:** Seluruh **3 dari 3 kasus uji BVA lulus (100%)** tanpa cacat. Pemeriksaan konsistensi pada [Beranda V2](docs/bukti-uts-bva/04-verifikasi-beranda-v2.png) juga memastikan tepat 3 pengumuman dipin yang tampil.
- **Artefak & Lampiran UTS:**
  - Kondisi awal & seluruh bukti layar: [`docs/bukti-uts-bva/`](docs/bukti-uts-bva/)
  - Lampiran sesi chat UTS: [`sesi-pengujianBlackbox.md`](sesi-pengujianBlackbox.md) dan folder [`sesi chat/`](sesi%20chat/)

---

### 2. Pengujian White-Box Testing — Basis Path Testing (UAS)

Mengikuti ketentuan UAS (*Basis Path Testing*):

- **Tautan aplikasi:** InfinityFree (<https://kelaskita.infinityfree.me>) · Homeserver (<https://kelaskita.arieldaud.com>)
- **Fungsi yang diuji:** `PengumumanController::pin(Pengumuman $pengumuman): RedirectResponse` pada [`app/Http/Controllers/PengumumanController.php`](app/Http/Controllers/PengumumanController.php) (baris `15` dan baris `37–50`), rute `POST /pengumuman/{pengumuman}/pin` (`pengumuman.pin`).
- **Perilaku yang diharapkan:**
  1. Jika `pinned === false` dan jumlah pin aktif `>= 3`, tolak tanpa mengubah basis data dan kembalikan pesan sesi `gagal` (`"Maksimal 3 pengumuman yang bisa dipin. Lepas pin salah satu dulu."`).
  2. Jika `pinned === false` dan jumlah pin aktif `< 3`, ubah `pinned` menjadi `true` dan kembalikan pesan sesi `sukses` (`"Pengumuman dipin ke atas."`).
  3. Jika `pinned === true`, evaluasi *short-circuit* `&&` melewati pengecekan kuota `count(*)`, ubah `pinned` menjadi `false`, dan kembalikan pesan sesi `sukses` (`"Pin pengumuman dilepas."`).

#### Graf Alur Kontrol (CFG) & Kompleksitas Siklomatik

Kondisi majemuk `&&` (baris 39–40) dan ekspresi ternary `? :` (baris 48) diuraikan menjadi 3 simpul keputusan biner (`D1`, `D2`, `D3`), menghasilkan **9 simpul (`1 Masuk` sampai `9 Keluar`)** dan **11 sisi (`e1` sampai `e11`)**:

- **Rumus sisi & simpul:** `V(G) = E - N + 2 = 11 - 9 + 2 = 4`
- **Rumus simpul predikat:** `V(G) = P + 1 = 3 + 1 = 4` (`D1`, `D2`, `D3`)
- **Wilayah graf planar:** `V(G) = R = 3 wilayah tertutup + 1 wilayah luar = 4`

![Control Flow Graph PengumumanController::pin()](docs/bukti-uas-basis-path/cfg-pengumuman-pin.svg)

#### Jalur Independen & Hasil Pengujian

Pengujian dijalankan otomatis lewat PHPUnit ([`tests/Feature/WhiteBoxPinPengumumanTest.php`](tests/Feature/WhiteBoxPinPengumumanTest.php)) dengan basis data SQLite in-memory terisolasi (`RefreshDatabase`) serta verifikasi log query SQL (`DB::enableQueryLog()`):

| ID | Urutan Simpul | Masukan & Kondisi Awal | Hasil yang Diharapkan | Hasil Aktual & Cabang Dilewati | Status | Bukti |
| --- | --- | --- | --- | --- | :---: | --- |
| **WB-P1** | `1 → 2 → 3 → 4 → 9` | 3 dipin; target `pinned=false`. | Tolak (`gagal`), `pinned` tetap `false`, 1 query `count(*)`, 0 `update`. | Pesan `gagal` cocok, `pinned=false`, total 3. SQL: 1 `count(*)`, 0 `update`. Cabang `D1=Ya, D2=Ya, R1`. | **Lulus** | [Jejak WB-P1](docs/bukti-uas-basis-path/jejak-wb-p1.svg) |
| **WB-P2** | `1 → 2 → 3 → 5 → 6 → 7 → 9` | 2 dipin; target `pinned=false`. | Terima (`sukses: Pengumuman dipin ke atas.`), `pinned=true`, total 3. | Pesan `sukses` cocok, `pinned=true`, total 3. SQL: `count(*)` lalu `update`. Cabang `D1=Ya, D2=Tidak, A1, D3=Ya, R2`. | **Lulus** | [Jejak WB-P2](docs/bukti-uas-basis-path/jejak-wb-p2.svg) |
| **WB-P3** | `1 → 2 → 5 → 6 → 8 → 9` | 1 dipin (target `pinned=true`). | Lepas pin (`sukses: Pin pengumuman dilepas.`), *short-circuit* lewati `count(*)`. | Pesan `sukses` cocok, `pinned=false`, total 0. SQL: hanya `update` (0 `count(*)`). Cabang `D1=Tidak, A1, D3=Tidak, R3`. | **Lulus** | [Jejak WB-P3](docs/bukti-uas-basis-path/jejak-wb-p3.svg) |
| **WB-P3b** *(Pelengkap)* | `1 → 2 → 5 → 6 → 8 → 9` | 3 dipin (kuota penuh); target salah satunya. | Lepas pin berhasil, total turun ke 2, query `count(*)` tetap dilewati. | Pesan `sukses` cocok, `pinned=false`, total 2. SQL: hanya `update` (0 `count(*)`). Cabang `D1=Tidak, A1, D3=Tidak, R3`. | **Lulus** | [SQL Trace](docs/bukti-uas-basis-path/bukti-trace-sql.svg) |
| **WB-P4** | `1 → 2 → 5 → 6 → 7 → 9` | Tidak ada masukan sah untuk `D1=Tidak` sekaligus `D3=Ya`. | Jalur tidak dapat dijalankan (*infeasible path*). | Tidak dijalankan — `D1=Tidak` mensyaratkan `pinned=true`, lalu `A1` membaliknya ke `false`, sehingga `D3=Ya` mustahil dicapai. | **Tidak Layak** | [Jejak WB-P4](docs/bukti-uas-basis-path/jejak-wb-p4.svg) |

- **Metrik cakupan (ruang lingkup `PengumumanController::pin()`):** **Edge Coverage 11/11 (100,00%)**, **Branch Coverage 6/6 (100,00%)**, dan **Statement Coverage 100,00%**.
- **Kesimpulan & tindak lanjut UAS:** Seluruh 3 jalur basis layak + 1 uji pelengkap lulus (**4 tests, 32 assertions** pada PHPUnit; regresi penuh **62 tests, 270 assertions** lulus). **Tidak ditemukan cacat fungsional**, sehingga tidak diperlukan perbaikan kode maupun uji ulang cacat. Catatan pemeliharaan preventif: memakai `self::BATAS_PIN` pada pesan galat baris 41 serta mempertimbangkan transaksi terkunci untuk skala permintaan serentak besar.

<details>
<summary>Lihat bukti eksekusi PHPUnit & jejak query SQL aktual (UAS)</summary>

![Bukti Eksekusi PHPUnit WhiteBoxPinPengumumanTest](docs/bukti-uas-basis-path/bukti-phpunit-testdox.svg)

![Jejak Query SQL per Jalur Eksekusi](docs/bukti-uas-basis-path/bukti-trace-sql.svg)

</details>

- **Artefak & Lampiran UAS:**
  - Laporan PDF UAS: [`LAPORAN UAS IPPL- MOHAMAD NAZRIL R. DAUD (531424083) SI D - White-Box Testing Basis Path Testing (KelasKita V2).pdf`](LAPORAN%20UAS%20IPPL-%20MOHAMAD%20NAZRIL%20R.%20DAUD%20%28531424083%29%20SI%20D%20-%20White-Box%20Testing%20Basis%20Path%20Testing%20%28KelasKita%20V2%29.pdf)
  - Suite pengujian PHPUnit UAS: [`tests/Feature/WhiteBoxPinPengumumanTest.php`](tests/Feature/WhiteBoxPinPengumumanTest.php)
  - Diagram CFG, peta 4 jalur, & log bukti: [`docs/bukti-uas-basis-path/`](docs/bukti-uas-basis-path/)
  - Lampiran sesi chat UAS: [`sesi-pengujianWhitebox.md`](sesi-pengujianWhitebox.md), [`sesichatuas.md`](sesichatuas.md), dan folder [`sesichatuas/`](sesichatuas/) (termasuk [transkrip lengkap percakapan](sesichatuas/transkrip-chat-uas-lengkap.md))

## Latar belakang

Informasi kelas biasanya tersebar: jadwal di grup chat, perubahan jam atau ruangan di pesan yang tenggelam, tugas di caption unggahan, dan pengingat deadline di kepala masing-masing. Akibatnya satu orang telat tahu kelas dipindah, yang lain lupa tenggat, dan tidak ada satu tempat yang bisa dicek bersama.

Jadwal kuliah juga jarang benar-benar tetap. Kelas pengganti, jam yang bergeser, sesi mendadak online, atau dosen pengampu yang berganti tiap pertemuan (team teaching) membuat format "jadwal pelajaran tetap per hari" cepat basi. Sementara daftar tugas pribadi dengan penanda "selesai" tidak cocok untuk kelas yang dipakai bersama — status tiap orang berbeda, sedangkan yang dibutuhkan hanya satu tenggat yang sama.

## Solusi

KelasKita menyatukan dua hal yang paling sering dicari ke satu beranda: **jadwal beberapa hari ke depan** dan **tugas yang tenggatnya mendekat**.

- **Satu sumber informasi.** Cukup satu tautan untuk seluruh kelas; tidak perlu login, tidak ada data yang harus dibagikan ulang di grup chat.
- **Jadwal disimpan per tanggal**, bukan per pola mingguan. Kelas pengganti atau sesi online ditambahkan sebagai entri baru, dan tiap entri mencatat metode, ruangan/tautan, serta dosen yang mengajar saat itu.
- **Tenggat, bukan status.** Tugas diurutkan menurut deadline dan dikelompokkan Hari ini, Besok, Minggu ini, Nanti; yang sudah lewat dipindah ke Riwayat tugas supaya daftar utama tetap bersih.
- **Beranda yang langsung menjawab "besok kuliah apa?".** Papan jadwal hanya menampilkan 7 hari ke depan, jadi yang tampil selalu relevan.
- **Waktu tunggal.** Semua tanggal dan jam memakai WITA agar tidak ada selisih antara pengguna yang berbeda perangkat.
- **Tanpa hambatan masuk.** Siapa pun di kelas bisa langsung menambah atau membetulkan data dari HP atau laptop, tanpa akun dan tanpa aplikasi tambahan.

## Fitur

- **Beranda dua kolom**
  - Jadwal kuliah **besok sampai 7 hari ke depan**, dikelompokkan per tanggal dengan label relatif ("Besok", "Lusa", "3 hari lagi", …). Hari tanpa jadwal tidak ditampilkan.
  - Daftar tugas di sidebar, dikelompokkan jadi Hari ini, Besok, Minggu ini, dan Nanti. Tugas yang deadlinenya sudah lewat tidak ditampilkan di beranda (lihat **Riwayat tugas** di `/tugas`).
- **Jadwal per tanggal, bukan per hari minggu.** Jam kuliah sering bergeser dan metode bisa berubah, jadi setiap entri jadwal menyimpan tanggal, jam mulai/selesai, metode, dan dosen pengampu sesi itu:
  - **Tatap muka** → wajib isi ruangan.
  - **Online** → wajib isi tautan (URL) kelas.
  - Catatan opsional untuk info seperti "kelas pengganti" atau "link aktif 10 menit sebelum mulai".
  - Kalau mata kuliah punya lebih dari satu dosen, form jadwal menampilkan pilihan dosen pengampu; kalau hanya satu, dosen terisi otomatis.
- **Data master mata kuliah**: kode, nama, dosen (wajib, bisa lebih dari satu untuk team teaching), SKS. Menghapus mata kuliah ikut menghapus jadwal dan tugasnya.
- **Kelola tugas**: judul, mata kuliah, deskripsi opsional, deadline. Tugas tidak punya status — aplikasi ini untuk kelas bersama, bukan daftar tugas pribadi, jadi penanda "selesai" tidak bermakna. Tugas aktif diurutkan per deadline; yang deadlinenya sudah lewat masuk section **Riwayat tugas** di bagian bawah `/tugas`.
- **Filter tugas per mata kuliah** di `/tugas`, langsung jalan begitu pilihan dropdown berubah (butuh JavaScript; tanpa JS filter tidak diterapkan).

### Fitur baru di V2

- **Pemilih versi.** Modal muncul sekali di awal dan menutup sendiri setelah 6 detik. Tombol ×, klik latar, dan tombol Escape juga menutupnya. Tombol **Ganti versi** di navbar membukanya lagi.
- **Pengumuman kelas.** Tulis, pin, dan hapus pengumuman. Maksimal 3 pengumuman bisa di-pin. Pengumuman yang di-pin tampil di atas papan jadwal beranda.
- **Generator kelompok.** Bagi mahasiswa secara acak ke 2–10 kelompok. Selisih jumlah anggota antar kelompok paling banyak satu orang. Hasil bisa disimpan dengan nama tugas dan mata kuliah, lalu dilihat atau dihapus.
- **Data mahasiswa.** Daftar NIM dan nama; bisa ditambah, diubah, dan dihapus. Data ini dipakai generator kelompok.
- **Kas kelas.** Catat pemasukan dan pengeluaran. Halaman menampilkan total pemasukan, total pengeluaran, dan saldo saat ini. Riwayat transaksi bisa dihapus.

## Tampilan

Gambar diambil dari aplikasi yang berjalan di `127.0.0.1:8000`. V2 tampil lebih dulu, lalu V1. Berkas V2 ada di folder [`ScreenshootV2/`](ScreenshootV2), berkas V1 di [`ScreenshootV1/`](ScreenshootV1).

### V2 (versi UTS)

#### Modal pilih versi

Modal muncul sekali di awal sesi. **V2** bertanda **Default** dan sudah terpilih. Modal menutup sendiri setelah 6 detik; tombol ×, klik latar, atau Escape juga menutupnya.

![Modal pilih versi V1 atau V2](ScreenshootV2/Screenshot%202026-12-14%20at%2022.20.31.png)

#### Beranda dengan pengumuman

Pengumuman yang di-pin tampil di atas papan jadwal. Badge **V2** dan tombol **Ganti versi** ada di navbar.

![Beranda V2 dengan pengumuman yang di-pin](ScreenshootV2/Screenshot%202026-12-14%20at%2021.34.39.png)

#### Papan pengumuman

Form tulis pengumuman di atas, daftar semua pengumuman di bawah. Tiap pengumuman punya tombol pin dan hapus.

![Papan pengumuman V2](ScreenshootV2/Screenshot%202026-12-14%20at%2021.34.59.png)

#### Generator kelompok

Masukkan jumlah kelompok, lalu klik **Acak kelompok**. Hasilnya tampil per kelompok dan bisa disimpan.

![Generator pembagian kelompok V2](ScreenshootV2/Screenshot%202026-12-14%20at%2021.35.26.png)

#### Data mahasiswa

Daftar mahasiswa diurutkan menurut NIM, dengan tombol Ubah dan Hapus di tiap baris.

![Daftar mahasiswa V2](ScreenshootV2/Screenshot%202026-12-14%20at%2021.35.55.png)

#### Tambah mahasiswa

Form isian NIM dan nama lengkap.

![Form tambah mahasiswa V2](ScreenshootV2/Screenshot%202026-12-14%20at%2021.46.20.png)

#### Kas kelas

Ringkasan total pemasukan, total pengeluaran, dan saldo di atas. Di bawahnya form catat transaksi dan riwayat transaksi.

![Halaman kas kelas V2](ScreenshootV2/Screenshot%202026-12-14%20at%2021.36.06.png)

#### Daftar tugas

Sama seperti V1, dengan menu V2 yang ikut tampil di navbar. Tugas dikelompokkan per jarak deadline.

![Daftar tugas V2](ScreenshootV2/Screenshot%202026-12-14%20at%2021.46.02.png)

#### Tambah tugas

Form judul, mata kuliah, deadline, dan deskripsi opsional.

![Form tambah tugas V2](ScreenshootV2/Screenshot%202026-12-14%20at%2021.46.42.png)

#### Mata kuliah

Data master beserta jadwal per tanggal dan form tambah jadwal inline di tiap kartu.

![Halaman mata kuliah V2](ScreenshootV2/Screenshot%202026-12-14%20at%2021.47.28.png)

#### Tambah mata kuliah

Form kode, nama, dosen (bisa lebih dari satu), dan SKS.

![Form tambah mata kuliah V2](ScreenshootV2/Screenshot%202026-12-14%20at%2021.47.44.png)

### V1 (versi tugas)

#### Beranda

Jadwal 7 hari ke depan di kiri, tugas terdekat di kanan. Tidak ada pengumuman.

![Beranda V1: papan jadwal dan daftar tugas](ScreenshootV1/Screenshot%202026-12-12%20at%2002.53.08.png)

#### Daftar tugas

Tugas dikelompokkan per jarak deadline, dengan filter mata kuliah di atas dan tombol Ubah/Hapus per tugas.

![Daftar tugas V1 dengan filter mata kuliah](ScreenshootV1/Screenshot%202026-12-12%20at%2002.53.12.png)

#### Mata kuliah

Data master beserta jadwal per tanggal dan form tambah jadwal inline di tiap kartu.

![Halaman mata kuliah V1 dengan jadwal dan form tambah jadwal](ScreenshootV1/Screenshot%202026-12-12%20at%2002.53.15.png)

#### Tambah tugas (form kosong)

Form kosong sebelum diisi.

![Form tambah tugas V1 kosong](ScreenshootV1/Screenshot%202026-12-12%20at%2002.53.20.png)

#### Tambah tugas (form terisi)

Form terisi sebelum disimpan: judul, mata kuliah, deadline, dan deskripsi.

![Form tambah tugas V1 terisi](ScreenshootV1/Screenshot%202026-12-12%20at%2002.54.28.png)

#### Setelah tugas disimpan

Kembali ke daftar tugas dengan pesan sukses di atas.

![Daftar tugas V1 setelah tugas berhasil ditambahkan](ScreenshootV1/Screenshot%202026-12-12%20at%2002.54.40.png)

#### Tambah mata kuliah (form kosong)

Form kosong dengan satu baris dosen.

![Form tambah mata kuliah V1 kosong](ScreenshootV1/Screenshot%202026-12-12%20at%2003.03.13.png)

#### Tambah mata kuliah (dua dosen)

Form dengan dua dosen (team teaching). Baris dosen bisa ditambah dan dihapus.

![Form tambah mata kuliah V1 dengan dua dosen](ScreenshootV1/Screenshot%202026-12-12%20at%2003.04.03.png)

#### Mata kuliah dengan dua dosen

Kalau mata kuliah punya lebih dari satu dosen, form jadwal menampilkan dropdown **Dosen**; mata kuliah dengan satu dosen tidak menampilkannya.

![Daftar mata kuliah V1 dengan dropdown dosen pada form jadwal](ScreenshootV1/Screenshot%202026-12-12%20at%2003.04.13.png)

## Cara kerja

1. **Semua data masuk lewat form biasa.** Tidak ada login, jadi setiap request dianggap anonim; pengamanannya hanya CSRF token pada form dan validasi di `app/Http/Requests/*`.
2. **Jadwal disimpan per tanggal, bukan sebagai jadwal mingguan berulang.** Saat menambah jadwal, tanggal dan jam dicatat apa adanya ke `jadwal_kuliah`. Karena itu kelas pengganti, jam yang bergeser, atau sesi online dadakan cukup ditambah sebagai entri baru — tidak ada template mingguan yang harus disunting.
3. **Beranda membaca jendela 7 hari.** `PapanJadwalController` mengambil jadwal dengan `whereDate` dari besok sampai 6 hari setelahnya, mengelompokkannya per `tanggal`, mengurutkan tiap hari berdasarkan jam mulai, lalu membuang hari yang kosong. Tugas diambil semua, dikelompokkan `GrupTugas`, dan kelompok **Riwayat tugas** dibuang dari beranda.
4. **Pengelompokan tugas murni dari deadline**, dibandingkan dengan waktu sekarang: lewat → Riwayat tugas, hari ini, besok, sampai akhir minggu ini, lalu Nanti. Tidak ada status yang perlu diubah manual.
5. **Zona waktu.** `config/app.php` memakai `Asia/Makassar`, jadi `now()` dan semua tanggal yang diformat (`Tanggal::labelRelatif`, `Tanggal::lengkap`) otomatis WITA. Tanggal dan jam disimpan tanpa konversi zona.
6. **Dosen per sesi.** Daftar dosen mata kuliah disimpan sebagai array JSON. Tiap entri jadwal menyimpan nama dosen pengampunya sendiri; kalau mata kuliah hanya punya satu dosen, nama itu diisi otomatis oleh controller.
7. **Normalisasi di controller.** `storeJadwal` mengosongkan `ruangan` untuk kelas online dan mengosongkan `tautan` untuk kelas tatap muka, supaya tidak ada data lokasi yang bertentangan.
8. **JavaScript hanya untuk kenyamanan.** Toggle ruangan/tautan mengikuti metode, tombol tambah/hapus baris dosen, dan filter yang langsung submit saat dropdown berubah. Semua form tetap bisa dipakai tanpa JS, kecuali filter otomatis tadi.
9. **Render Blade + Tailwind.** Tidak ada API atau SPA; setiap halaman dirender server-side.
10. **Versi disimpan di sesi.** `AturVersi` mengisi default `v2` dan membagikan `$versi` ke semua view. `PastikanVersiV2` menolak rute fitur baru saat sesi berisi `v1` dan mengalihkan ke beranda dengan pesan gagal. Modal versi hanya dibuka sekali per sesi lewat flag `versi_ditanyakan`.
11. **Pembagian kelompok acak merata.** `PembagiKelompok` mengocok mahasiswa, lalu mengisi kelompok satu per satu. Selisih anggota antar kelompok paling banyak satu orang.

## Cara penggunaan

Contoh alur dari nol sampai papan terisi.

1. **Tambah mata kuliah** — buka `/mata-kuliah` → **+ Tambah mata kuliah**. Isi kode (mis. `IF201`), nama, minimal satu dosen (klik **+ Tambah dosen** kalau team teaching), dan SKS. Simpan.
2. **Tambah jadwal** — di kartu mata kuliah pada `/mata-kuliah`, isi baris form jadwal:
   - tanggal kuliah (default besok),
   - jam mulai dan selesai,
   - metode: **Tatap muka** (isi ruangan) atau **Online** (isi tautan kelas),
   - dosen, hanya muncul kalau mata kuliah punya lebih dari satu dosen,
   - catatan bila perlu (mis. "kelas pengganti"),

   lalu klik **+ Jadwal**. Entri langsung tampil di bawah mata kuliah dan di beranda kalau tanggalnya masuk 7 hari ke depan.
3. **Tambah tugas** — buka `/tugas` → **+ Tambah tugas**. Pilih mata kuliah, isi judul, deadline (WITA), deskripsi opsional. Tugas tanpa deskripsi tetap sah.
4. **Baca beranda** — `/` menampilkan jadwal per hari (Besok, Lusa, …) beserta metode, ruangan/tautan, dosen, dan catatan; sidebar kanan menampilkan tugas terdekat. Tugas yang deadlinenya sudah lewat tidak muncul di sini.
5. **Pantau semua tugas** — `/tugas` menampilkan seluruh tugas: Hari ini, Besok, Minggu ini, Nanti, dan **Riwayat tugas** (deadline sudah lewat) di bagian paling bawah. Pilih mata kuliah di dropdown untuk menyaring; daftar langsung berubah tanpa tombol terapkan, dan tautan **Reset filter** mengembalikannya.
6. **Perbaiki data** — tombol **Ubah** tersedia di tiap tugas dan mata kuliah. Jadwal dihapus lewat tombol **Hapus** pada baris jadwal; menghapus mata kuliah sekaligus menghapus semua jadwal dan tugasnya, jadi pastikan itu memang yang diinginkan.

## Stack

- Laravel 13.46 (PHP 8.3+), Blade, Tailwind CSS v4 + Vite
- Database: SQLite (default `.env.example`) atau MySQL/MariaDB
- Tes: PHPUnit 12

## Menjalankan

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
php artisan migrate --seed   # skema + data demo (mata kuliah, jadwal, tugas, pengumuman, kas, 22 mahasiswa)
npm install
npm run dev                  # atau: npm run build
php artisan serve
```

Buka `http://localhost:8000`.

> Data demo di `database/seeders/DemoDataSeeder.php` memakai tanggal relatif terhadap hari ini, jadi jadwal dan tugasnya selalu terlihat "dekat". IF305 sengaja dibuat team teaching (dua dosen) sebagai contoh pemilihan dosen per sesi. `MahasiswaSeeder` mengisi 22 mahasiswa agar generator kelompok di V2 langsung bisa dicoba.

## Deploy

| Tujuan | Cara | Panduan |
| --- | --- | --- |
| Homeserver | pasang manual: `composer install --no-dev`, `npm run build`, docroot ke `public/` | [`docs/deploy.md`](docs/deploy.md) Bab 2 |
| InfinityFree (cadangan) | paket siap unggah: `bash docs/paket-infinityfree.sh` | [`docs/deploy.md`](docs/deploy.md) Bab 1 |

Paket InfinityFree sudah memuat `vendor/` produksi, hasil `npm run build`, `.env` dengan `APP_KEY` baru, dan `install.php` sekali pakai untuk menjalankan migrasi tanpa SSH. Hasilnya `deploy-infinityfree/` dan `KelasKita-infinityfree.zip`; isi folder itu diunggah ke `htdocs`.

Hosting ini hanya punya MySQL, jadi `DB_CONNECTION=mysql`. Sesi, cache, dan queue memakai file atau `sync` karena tidak ada cron dan queue worker.

## Halaman

| URL | Isi |
| --- | --- |
| `/` | Beranda: papan jadwal 7 hari + daftar tugas |
| `/tugas` | Semua tugas, filter per mata kuliah |
| `/tugas/create`, `/tugas/{id}/edit` | Form tambah/ubah tugas |
| `/mata-kuliah` | Daftar mata kuliah + jadwal per tanggal, form tambah jadwal inline |
| `/mata-kuliah/create`, `/mata-kuliah/{id}/edit` | Form tambah/ubah mata kuliah (dosen bisa lebih dari satu baris) |
| `POST /versi` | Simpan pilihan versi (V1/V2) ke sesi |
| `/pengumuman` | Papan pengumuman, pin maksimal 3 (**V2**) |
| `/kelompok` | Generator dan riwayat pembagian kelompok (**V2**) |
| `/mahasiswa`, `/mahasiswa/create`, `/mahasiswa/{id}/edit` | Data mahasiswa (**V2**) |
| `/kas` | Kas kelas: pemasukan, pengeluaran, saldo (**V2**) |

## Struktur penting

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

## Skema data

| Tabel | Kolom penting |
| --- | --- |
| `mata_kuliah` | `kode` (unik), `nama`, `dosen` (JSON array nama), `sks`, `warna` (default `#6366f1`) |
| `jadwal_kuliah` | `mata_kuliah_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `metode`, `dosen` (nullable), `ruangan`, `tautan`, `catatan` |
| `tugas` | `mata_kuliah_id`, `judul`, `deskripsi`, `deadline` |
| `pengumuman` | `judul`, `isi`, `pinned` (indeks) |
| `mahasiswa` | `nim` (unik), `nama` |
| `pembagian_kelompok` | `mata_kuliah_id`, `nama_tugas`, `jumlah_kelompok` |
| `anggota_kelompok` | `pembagian_kelompok_id`, `mahasiswa_id`, `nomor_kelompok` (unik per pasangan) |
| `transaksi_kas` | `jenis` (`pemasukan`/`pengeluaran`), `keterangan`, `jumlah`, `tanggal` |

`mata_kuliah` → `jadwal_kuliah` (1:N) dan `tugas` (1:N), keduanya `cascadeOnDelete`. Dosen disimpan sebagai array di mata kuliah dan sebagai nama tunggal di tiap sesi jadwal, sehingga menghapus satu dosen dari mata kuliah tidak merusak jadwal lama. `pembagian_kelompok` → `anggota_kelompok` (1:N), dan `mahasiswa` dipakai di `anggota_kelompok`; keduanya juga `cascadeOnDelete`.

## Tes

```bash
php artisan test
```

62 tes (270 assertions) mencakup pengelompokan tanggal di beranda, urutan jam, tampilan online vs tatap muka, dosen wajib & team teaching, validasi jadwal dan tugas, filter mata kuliah, penghapusan berantai, pemilih versi V1/V2, pengumuman & batas pin, pengujian white-box *Basis Path Testing* pada `PengumumanController::pin()` (`tests/Feature/WhiteBoxPinPengumumanTest.php`), generator kelompok, data mahasiswa, serta kas dan saldonya.

## Catatan

- **Tanpa autentikasi.** Siapa pun yang bisa membuka aplikasi bisa menambah, mengubah, dan menghapus data. Jangan taruh kredensial atau data sensitif di sini.
- Migrasi awal sempat diubah langsung saat pengembangan. Kalau punya database lama, jalankan `php artisan migrate:fresh --seed` — jangan `migrate` biasa.
- `database/*.sqlite` di-`.gitignore`.
- Setelah mengubah `resources/views/**`, jalankan `npm run build` agar kelas Tailwind baru ikut ter-compile (Tailwind v4 memindai saat build).

## Identitas

- Nama : MOHAMAD NAZRIL R. DAUD
- NIM : 531424083
- Kelas : SI-D
