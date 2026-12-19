# Lampiran Sesi Chat LLM · UAS Implementasi & Pengujian Perangkat Lunak

- **Nama:** MOHAMAD NAZRIL R. DAUD
- **NIM:** 531424083
- **Kelas:** D (Sistem Informasi)
- **Fokus Sesi Ini:** Pengerjaan UAS — Pengujian *White-Box Testing* (*Basis Path Testing*) dan Penyusunan Laporan
- **Transkrip Lengkap Percakapan:** Tersimpan pada `sesichatuas/transkrip-chat-uas-lengkap.md`
- **Aplikasi:** KelasKita V2 (`https://github.com/arieldauddotcom/KelasKitaV2`)
- **Tautan InfinityFree:** `https://kelaskita.infinityfree.me`
- **Fungsi Uji:** `PengumumanController::pin(Pengumuman $pengumuman)` (`app/Http/Controllers/PengumumanController.php`)
- **Tanggal Sesi:** 15–19 Desember 2026 (WITA)
- **Catatan Keamanan:** Seluruh kata sandi, kredensial basis data lokal, akun hosting, dan token akses telah disamarkan (`[DISAMARKAN]`) sesuai ketentuan UAS.

---

## Ringkasan Alur Interaksi Sesi Chat

### 1. Permintaan Awal Mahasiswa

> halo bantu saya mengerjakan UAS mata kuliah IMPLEMENTASI & PENGUJIAN PERANGKAT LUNAK ini. panduan UAS dari dosen anda bisa anda baca di Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html .

**Tindakan Asisten:**
- Memeriksa direktori kerja repositori KelasKita V2 serta membaca panduan resmi dosen `filedaridosendokumenutsdanuas/Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html` dan tangkapan layar instruksi tugas `filedaridosendokumenutsdanuas/lampiranuas.png`.
- Membaca laporan UTS sebelumnya (`docs/laporan-uts-bva.md`) dan catatan deploy InfinityFree (`docs/deploy-catatan-infinityfree.md`, dengan kredensial akun `[DISAMARKAN]`) untuk memastikan keselarasan identitas mahasiswa, tautan aplikasi InfinityFree (`https://kelaskita.infinityfree.me`), dan gaya dokumen.
- Mengaudit seluruh controller, request, model, dan kelas pendukung pada direktori `app/` guna menemukan kandidat fungsi bercabang yang paling sesuai untuk *White-Box Testing* dengan metode *Basis Path Testing*.

---

### 2. Klarifikasi Pemilihan Fungsi dan Ruang Lingkup Berkas

Asisten mengajukan dua pertanyaan konfirmasi kepada mahasiswa:
1. Pilihan fungsi objek *Basis Path Testing* di antara tiga kandidat utama: `PengumumanController::pin()` (lanjutan langsung fitur UTS, $V(G) = 4$, 3 jalur layak + 1 jalur *infeasible*), `Tanggal::labelRelatif()` ($V(G) = 7$), atau `MataKuliahController::storeJadwal()` ($V(G) = 4$).
2. Konfirmasi tautan InfinityFree `https://kelaskita.infinityfree.me` serta pembuatan laporan PDF seragam dengan format UTS ditambah berkas pengujian PHPUnit khusus UAS.

**Jawaban Mahasiswa:**
> 1. `PengumumanController::pin()` — lanjutan langsung fitur UTS (`V(G)=4`, 3 jalur layak + 1 jalur infeasible)
> 2. Ya, pakai `https://kelaskita.infinityfree.me` dan buat laporan PDF seragam dengan format UTS + tes PHPUnit khusus UAS

---

### 3. Analisis CFG, Kompleksitas Siklomatik, dan Pengujian PHPUnit

**Perancangan Graf Alur Kontrol & Jalur Independen:**
- Memetakan fungsi `PengumumanController::pin()` (baris 15 dan baris 37 sampai 50) menjadi 9 simpul (`1 Masuk`, `2 D1`, `3 D2`, `4 R1`, `5 A1`, `6 D3`, `7 R2`, `8 R3`, `9 Keluar`) dan 11 sisi (`e1` sampai `e11`) dengan menguraikan kondisi hubung singkat `&&` dan ekspresi ternary `? :` menjadi simpul keputusan biner terpisah.
- Menghitung kompleksitas siklomatik dengan tiga cara saling silang: $V(G) = E - N + 2 = 11 - 9 + 2 = 4$, $V(G) = P + 1 = 3 + 1 = 4$, dan jumlah wilayah graf planar $R = 4$.
- Menyusun 4 jalur basis (`WB-P1`, `WB-P2`, `WB-P3`, dan `WB-P4`) ditambah 1 uji pelengkap (`WB-P3b` untuk pelepasan pin saat kuota 3 penuh), serta membuktikan kontradiksi semantik pada `WB-P4` (`1 -> 2 -> 5 -> 6 -> 7 -> 9`) akibat mutasi `$pengumuman->update(['pinned' => ! $pengumuman->pinned])` di simpul `5 (A1)`.

**Implementasi dan Eksekusi Suite Uji PHPUnit:**
- Membuat berkas pengujian `tests/Feature/WhiteBoxPinPengumumanTest.php` menggunakan `php artisan make:test --phpunit WhiteBoxPinPengumumanTest`.
- Setiap metode pengujian memverifikasi redirect, pesan flash sesi (`sukses` / `gagal`), perubahan status `pinned` di basis data SQLite in-memory (`RefreshDatabase`), total baris berstatus dipin, serta bukti cabang melalui `DB::enableQueryLog()` (memastikan eksekusi atau pelewatan query `select count(*)` pada `D2` dan `update` pada `A1`).
- Menjalankan `vendor/bin/phpunit --testdox tests/Feature/WhiteBoxPinPengumumanTest.php`: seluruh **4 pengujian dan 32 asersi lulus** dalam `0,339` detik.
- Menjalankan regresi penuh `php artisan test`: seluruh **62 pengujian dan 270 asersi lulus**.
- Merekam jejak query SQL aktual untuk `WB-P1`, `WB-P2`, `WB-P3`, dan `WB-P3b` pada basis data SQLite in-memory terisolasi (`docs/bukti-uas-basis-path/trace-sql-jalur.txt`).

---

### 4. Pembuatan Diagram Bukti dan Penyusunan Laporan Awal

- Membuat diagram vektor beresolusi tinggi pada `docs/bukti-uas-basis-path/`:
  - `cfg-pengumuman-pin.svg`: Control Flow Graph lengkap bernomor simpul `1` sampai `9` dan sisi `e1` sampai `e11`.
  - `jejak-basis-path.svg`: perbandingan 4 panel jalur `WB-P1`, `WB-P2`, `WB-P3`, dan titik kontradiksi `WB-P4`.
  - `bukti-phpunit-testdox.svg`: visualisasi keluaran verbatim PHPUnit `WhiteBoxPinPengumumanTest`.
  - `bukti-trace-sql.svg`: visualisasi jejak query SQL aktual per jalur eksekusi.
- Menyusun naskah laporan awal pada `docs/laporan-uas-basis-path.md`, templat `docs/template-uas.html`, gaya cetak `docs/uas-basis-path.css`, dan skrip `docs/build-uas-basis-path.sh` serta membangun draf PDF awal.

---

### 5. Pemindahan ke Google Docs (Format Laporan Akademik UNG), Pemecahan Diagram, dan Penambahan Penjelasan

**Permintaan Lanjutan Mahasiswa (15–19 Desember 2026):**
1. Memindahkan laporan UAS ke Google Docs dengan format akademik seragam mengikuti laporan UTS sebelumnya di Google Drive mahasiswa (sampul resmi Universitas Negeri Gorontalo, dosen pengampu Dr. Mohamad Syafri Tuloli, ST, MT, logo UNG, font Times New Roman, tabel header `#DBEAFE`, margin A4 `54/54/64/64 pt`, keterangan tabel dan gambar rata tengah di bawah objek).
2. Memecah Gambar 3.1 (peta 4 jalur basis) menjadi 4 gambar penuh terpisah (1 gambar per halaman) dengan penomoran dan rujukan Tabel 3.1 yang disinkronkan ulang (`Gambar 3.1` untuk `WB-P1`, `Gambar 3.2` untuk `WB-P2`, `Gambar 3.3` untuk `WB-P3`, `Gambar 3.4` untuk `WB-P4`, `Gambar 3.5` untuk bukti PHPUnit, dan `Gambar 3.6` untuk jejak query SQL).
3. Menambahkan paragraf penjelasan rinci tepat di bawah keterangan setiap gambar (`Gambar 2.1` dan `Gambar 3.1` sampai `Gambar 3.6`).
4. Melakukan audit menyeluruh kesesuaian seluruh isi laporan UAS terhadap `Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html` dan `lampiranuas.png`.

**Tindakan Asisten:**
- Membuat 4 diagram penuh beresolusi tinggi per jalur basis (`docs/bukti-uas-basis-path/jejak-wb-p1.svg` sampai `jejak-wb-p4.svg`) serta merender versi PNG 2x retina untuk disisipkan ke Google Docs.
- Menyusun dan menyunting dokumen Google Docs (`LAPORAN UAS IPPL - White-Box Testing Basis Path Testing (KelasKita V2)`) dalam mode halaman A4, menyisipkan logo UNG serta 7 gambar bukti, dan menambahkan penjelasan terstruktur di bawah setiap gambar.
- Mengekspor dokumen Google Docs ke PDF dan memeriksa visual seluruh 16 halaman (`pdftoppm`) untuk memastikan nol halaman kosong, nol font asing, nol placeholder tersisa, serta keutuhan Tabel 3.1 dan seluruh caption pada halamannya masing-masing.
- Melakukan audit akhir terhadap keempat poin wajib instruksi UAS, metrik cakupan, redaksi keamanan sesi chat (nol kata sandi/token bocor), serta kesiapan unggah berkas UAS ke repositori GitHub.
