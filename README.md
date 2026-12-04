# 📋 Sistem Informasi Manajemen & Penomoran Persuratan Digital (SIM-Surat)
### Balai Pemasyarakatan (Bapas) Kelas I Cirebon

Aplikasi web persuratan dinas modern berbasis arsitektur **Pure PHP 8.3 MVC** (tanpa ketergantungan library vendor/framework berat) yang dirancang untuk otomatisasi tata kelola naskah dinas, register buku agenda, penerbitan nomor surat otomatis, pembuatan naskah dinas siap cetak (PDF & Word .docx), serta dilengkapi **Visualisasi Interaktif (Data Visualization Dashboard)** untuk memenuhi kualifikasi konsentrasi **Sistem Media Interaktif**.

---

## ✨ Fitur Utama Aplikasi

### 📊 1. Visualisasi Data & Media Interaktif (Interactive Media System)
* **Interactive Combo Chart (Tren Bulanan):** Grafik visual interaktif gabungan Bar & Line Chart berbasis *Chart.js* yang memetakan aktivitas volume Surat Masuk dan Surat Keluar selama 12 bulan pada tahun berjalan.
* **Smart Hover Tooltips & Legend Filtering:** Interaksi pengguna secara *real-time* dengan visual data — pengguna dapat menyentuh/mengarahkan kursor (*hover*) untuk melihat rincian jumlah berkas dinas, serta mengklik legenda grafik untuk memfilter/menyembunyikan seri data secara dinamis tanpa memuat ulang halaman (*zero-reload*).
* **Donut Chart (Distribusi Top Kategori Surat Keluar):** Diagram donat interaktif proporsional dengan pewarnaan bergradasi sistematis untuk mengidentifikasi klasifikasi surat dinas paling aktif/dominan pada tahun berjalan.
* **Live Interactive Metrik & Visual Meter:** Kartu ringkasan metrik dengan indikator rasio perbandingan surat masuk vs keluar dan *chips* kategori aktif.

### 🔢 2. Manajemen & Penomoran Surat Otomatis
* **Penomoran Cerdas (Auto-Generate):** Nomor urut register di-generate secara otomatis dan **direset kembali ke 001 setiap awal tahun (1 Januari)** sesuai kaidah Tata Naskah Dinas Kementerian Hukum dan HAM.
* **Auto-Rewind / Smart Synchronization:** Jika terjadi pembatalan atau penghapusan surat nomor terakhir, sistem otomatis menyinkronkan kembali counter urutan sehingga nomor tidak melompat (*gap-free*).
* **Real-time AJAX Preview:** Pratinjau nomor urut dinas muncul secara langsung saat memilih tanggal dan kategori tanpa perlu me-refresh halaman.
* **Input Fleksibel & Terpisah:** Kolom `Hal Surat` dapat diketik bebas/otomatis terisi nama kategori, `Isi Ringkas Surat` dengan area teks yang dapat diperlebar (*expandable textarea*), serta `Keterangan/Seksi` pengelola (TU, BKD, dsb).

### 🖨️ 3. Cetak Lembar Dinas & Generator Word (.docx)
* **Cetak Standar Kemenkumham (Format Folio / F4):** Lembar surat dinas dan disposisi siap cetak langsung atau *Save as PDF* dengan kop resmi, batas garis ganda, metadata presisi, dan tanda tangan kepala instansi.
* **Pure OpenXML Word Generator (`.docx`):** Fitur ekspor berkas naskah surat resmi langsung ke format dokumen Microsoft Word (.docx) secara murni (*native PHP zip/xml engine*) tanpa memerlukan Composer maupun Microsoft Word Server.
* **Buku Pembukuan Agenda Terpadu:** Cetak rekapitulasi buku agenda gabungan (Surat Masuk & Surat Keluar) lengkap dengan tanda tangan Kepala Balai Pemasyarakatan dan pelaksana pengelola.

### 👥 4. Multi-User & Akses Jaringan Lokal (LAN / Wi-Fi)
* **Role & Session Management:** Multi-pengguna (Petugas/Pengelola A, B, dan C) dengan identitas pengelola tersemat otomatis pada setiap naskah yang diterbitkan.
* **Multi-Device Support:** Aplikasi dapat diakses secara bersamaan dari berbagai laptop maupun smartphone melalui koneksi Wi-Fi/LAN lokal menggunakan alamat IPv4.

---

## 📂 Struktur Proyek

```text
surat-app/
├── app/
│   ├── config/
│   │   └── (opsional helper config)
│   ├── controllers/
│   │   ├── AuthController.php          ← Otentikasi & manajemen sesi user
│   │   ├── HomeController.php          ← Dashboard utama & penyedia data visual chart
│   │   ├── KategoriController.php      ← CRUD kode & klasifikasi surat
│   │   ├── PembukuanController.php     ← Rekapitulasi buku agenda & cetak laporan
│   │   ├── SuratKeluarController.php   ← Alur surat keluar, detail, cetak & docx
│   │   └── SuratMasukController.php    ← Alur surat masuk, disposisi & cetak
│   ├── core/
│   │   ├── Controller.php              ← Base Controller MVC
│   │   ├── Database.php                ← Singleton PDO MySQL Connection
│   │   ├── DocxGenerator.php           ← Generator naskah resmi Microsoft Word (.docx)
│   │   ├── Icon.php                    ← SVG Icon engine terintegrasi
│   │   ├── Model.php                   ← Base Model CRUD & Query Helper
│   │   └── Router.php                  ← URL Rewriting & Dispatcher
│   ├── models/
│   │   ├── KategoriSurat.php           ← Model klasifikasi arsip
│   │   ├── NomorSurat.php              ← Algoritma penomoran dinas & sinkronisasi
│   │   ├── Pembukuan.php               ← Model agregasi buku agenda
│   │   ├── SuratKeluar.php             ← Model surat keluar & analitik bulanan
│   │   ├── SuratMasuk.php              ← Model surat masuk & analitik bulanan
│   │   └── User.php                    ← Model data petugas/pengguna
│   └── views/
│       ├── auth/login.php              ← Halaman masuk sistem
│       ├── home/index.php              ← Dashboard interaktif, metrik & Chart.js
│       ├── kategori/                   ← Tampilan manajemen klasifikasi
│       ├── pembukuan/                  ← Tampilan buku register & cetak laporan
│       └── surat/                      ← Form naskah, detail, cetak PDF & Word
├── config/
│   └── database.php                    ← Konfigurasi koneksi MySQL & profil instansi
├── database/
│   └── surat_db.sql                    ← Skema tabel kosong, klasifikasi surat & akun dummy
├── public/
│   ├── css/style.css                   ← Desain responsif modern & style naskah
│   ├── img/                            ← Logo instansi & kop dinas
│   ├── js/app.js                       ← Helper interaktif & clipboard
│   ├── .htaccess                       ← Apache rewrite engine
│   └── index.php                       ← Front-controller web entry point
├── .htaccess
└── README.md
```

---

## 🚀 Panduan Instalasi & Penggunaan (Laragon / XAMPP)

### 1. Kebutuhan Sistem
* **Web Server:** Apache (dengan modul `mod_rewrite` aktif)
* **PHP:** Versi 8.1 / 8.2 / 8.3
* **Ekstensi PHP:** `pdo_mysql`, `zip` (untuk unduh Word .docx), `mbstring`
* **Database:** MySQL 5.7+ atau MariaDB 10.4+

---

### 2. Langkah Pemasangan di Laragon

1. **Salin Folder Project:**  
   Ekstrak atau letakkan folder `surat-app` ke direktori root Laragon:
   ```text
   C:\laragon\www\surat-app\
   ```

2. **Impor Database:**  
   * Buka Laragon, lalu klik **Start All**.
   * Buka menu **Database** (HeidiSQL / phpMyAdmin).
   * Buat database baru bernama: `surat_db`
   * Buka dan eksekusi file SQL yang disediakan pada:
     ```text
     database/surat_db.sql
     ```

3. **Cek Konfigurasi Database:**  
   Pastikan pengaturan pada `config/database.php` sesuai dengan lingkungan server Anda:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');          // Default Laragon: kosong
   define('DB_NAME', 'surat_db');
   ```

4. **Akses Aplikasi Melalui Browser:**  
   Buka alamat berikut di browser Anda:
   ```text
   http://localhost/surat-app/public
   ```

---

## 🔑 Akun Masuk Sistem (Default)

Sistem telah dilengkapi data akun pengelola tata usaha Bapas:

| Username | Password | Nama Lengkap | Hak Akses |
|:---|:---|:---|:---|
| `usera` | `password123` | Petugas Admin | Administrator |
| `userb` | `password123` | Petugas B | Operator Bapas |
| `userc` | `password123` | Petugas C | Operator Bapas |

---

## 📱 Akses Antar Perangkat (Laptop Lain / Smartphone)

Aplikasi dirancang responsif dan dapat diakses bersamaan oleh beberapa staf melalui jaringan lokal:
1. Pastikan seluruh perangkat terhubung pada **jaringan Wi-Fi yang sama**.
2. Periksa alamat IPv4 laptop server (misal: `192.168.1.50`).
3. Buka browser di smartphone atau laptop lain dengan format:
   ```text
   http://192.168.1.50/surat-app/public
   ```

---

## 📜 Format Tata Naskah Surat Dinas

Penomoran surat mengacu pada standar resmi tata persuratan dinas:

```text
[NOMOR URUT]/[KODE KLASIFIKASI]/[TIPE NASKAH]/[BULAN ROMAWI]/[TAHUN]
```

* **Contoh Surat Keluar:** `001/TI 01.02/SK/XI/2026`  
  *(Nomor urut 001, Klasifikasi Penyusunan Program, Surat Keluar, Bulan November, Tahun 2026)*
* **Contoh Surat Masuk:** `001/SM/XI/2026`  
  *(Nomor agenda penerimaan 001, Surat Masuk, Bulan November, Tahun 2026)*

> **Aturan Reset:** Nomor urut otomatis di-reset kembali ke `001` setiap awal pergantian tahun (1 Januari).

---

## 👨‍💻 Kontribusi Akademik

Aplikasi ini dikembangkan untuk mengintegrasikan kebutuhan **administrasi tata naskah dinas kedinasan** dengan elemen **Sistem Media Interaktif**, yaitu melalui representasi data analitik visual dinamis yang mempermudah pimpinan dan staf dalam membaca tren aktivitas persuratan serta mendukung transparansi operasional secara digital.
