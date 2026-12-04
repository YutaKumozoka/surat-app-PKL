-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 04, 2026 at 08:06 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `surat_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori_surat`
--

CREATE TABLE `kategori_surat` (
  `id` int NOT NULL,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_surat`
--

INSERT INTO `kategori_surat` (`id`, `kode`, `nama`, `deskripsi`, `created_at`) VALUES
(2, 'PR 01.01', 'Rencana pembangunan jangka panjang', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan rencana pembangungan jangka.', '2026-10-26 06:31:23'),
(4, 'PR 01.02', 'Rencana pembangunan jangka menengah', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan rencana pembangunan jangka menengah.', '2026-10-26 06:31:23'),
(6, 'PR 01.03', 'Recana strategis kementrian', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan rencana strategis, dimulai dari pengumpulan data, pengolahan sampai dengan penetapan.', '2026-11-06 08:28:05'),
(7, 'PR 01.04', 'Rencana strategis satuan kerja', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan rencana strategis satuan kerja.', '2026-11-06 08:30:05'),
(8, 'PR 01.05', 'Pertemuan Tiga Pihak (Thrilateral Meeting)', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pertemuan tiga pihak.', '2026-11-06 08:30:19'),
(9, 'PR 01.06', 'Rencana kerja', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan rencana kejra.', '2026-11-06 08:30:36'),
(10, 'PR 01.07', 'Rencana kerja dan anggaran', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan penyusunan rencana kerja dan anggaran kementrian/lembaga, didalamnya berisi pagu indikatif dan pagu definitif', '2026-11-06 08:30:45'),
(11, 'PR 02.01', 'Evaluasi dan kinerja kementrian', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan evaluasi program dan kinerja pada kementrian', '2026-11-09 03:03:39'),
(12, 'PR 02.02', 'Evaluasi dan kinerja satuan kerja', 'Rekaman kegiatan atau peristiwa yang berkaitan evaluasi program dan kinerja pada satuan kerja.', '2026-11-09 03:03:50'),
(13, 'PR 04.01', 'Laporan Tteap Periodik', 'Rekaman kegiatan atau peristiwa yang berkaitan denga laporan bulanan, triwulan, dan semester', '2026-11-09 03:04:04'),
(14, 'PR 04.02', 'Laporan Tahunan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan laporan tahunan', '2026-11-09 03:04:22'),
(15, 'PR 04.03', 'Laporan Insidentil', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan laporan Tahunan', '2026-11-09 03:04:38'),
(16, 'PR 05.01', 'Rapat Kerja dengan Dewan Perwakilan Rakyat', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penyusunan bahan rapat kerja dengan Dewa Perwakilan Rakyat.', '2026-11-09 03:04:54'),
(17, 'PR 05.02', 'Rapat Kerja Tingkat Kementrian', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penyusunan bahan rapat kerja tingkat Kementrian.', '2026-11-09 03:05:04'),
(27, 'PR 03', 'Laporan Akuntabilitas Kinerja Instansi Pemerintah', NULL, '2026-11-09 03:17:35'),
(33, 'PR 05.03', 'Rapat Kerja Unit Utama atau Rapat Kera Teknis', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penyusunan bahan rapat kerja tingkat unit utama.', '2026-11-09 03:17:35'),
(34, 'PR 05.04', 'Rapat Kerja Tingkat Kantor Wilayah', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penyusunan bahan rapat kerja tingkat kantor wilayah.', '2026-11-09 03:17:35'),
(35, 'PR 05.05', 'Rapat Pimpinan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penyusunan bahan rapat kerja tingkat kantor wilayah.', '2026-11-09 03:17:35'),
(36, 'PR 05.06', 'Rapat Staf', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penyusunan bahan rapat staf', '2026-11-09 03:17:35'),
(37, 'PR 06.01', 'Sidang Kabinet Terbatas', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penyusunan bahan rapat pimpinan.', '2026-11-09 03:17:35'),
(38, 'PR 06.02', 'Sidang Kabinet Paripurna', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penyusunan bahan sidang kabinet paripurna.', '2026-11-09 03:17:35'),
(39, 'PR 07.01', 'Perjanjian Kinerja Jabatan Pimpinan Tinggi Utama dan Madya', 'Rekaman kegiatan atau peristiwa yang berkaitan perjanjian kinerja jabatan pimpinan tinggi utama dan madya.', '2026-11-09 03:17:35'),
(40, 'PR 07.02', 'Perjanjian Kinerja Jabatan Pimpinan Tinggi Pratama ke Bawah', 'Rekaman kegiatan atau peristiwa yang berkaitan perjanjian kinerja jabatan pimpinan tinggi pratama ke bawah.', '2026-11-09 03:17:35'),
(41, 'KU 01.01', 'Pedoman, Petunjuk, dan Administrasi pelaksanaan Anggaran', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pedoman, petunjuk, dan administrasi pelaksanaan anggaran seperti langkah-langkah awal tahun, akhir tahun, capaian, dan evaluasi pelaksanaan anggaran per triwulan, semseter, dan tahunan', '2026-11-09 03:17:35'),
(42, 'KU 01.02', 'Daftar Iisian Pelaksanaan Anggaran', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan daftar isian pelaksanaan anggaran, yaitu :  Surat pengesahan;  Surat usulan revisi; dan  Surat persetujuan, surat pernyataan, dan surat pengantar usulan revisi.', '2026-11-09 03:17:35'),
(43, 'KU 01.03', 'Penerimaan Negara Bukan Pajak', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pengelolaan perbendaharaan dalam rangka penerimaan negara bukan pajak, baik berupa penerimaan non pajak, yaitu:  Surat usulan target penerimaan negara bukan pajak;  Surat oerubahan target; dan  Surat usulan perubahan jenis dan tarif penerimaan negara bukan pajak, surat pengantar ijin penggunaan penerimaan negara bukan pajak.', '2026-11-09 03:17:35'),
(44, 'KU 02.01', 'Pedoman dan Petunjuk Administrasi keuangan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pedoman dan petunjuk pengelolaan keuangan seperti tata cara pengelolaan hibah, tata cara pengelolaan rekening pemerintah, tata cara peneteapan pejabat perbendaharaan, fnugsi dan tugas kuasa pengguna anggaran, standar operasional prosedur penyelesaian kerugian negara, standar operasional prosedur pengangkatan kuasa pengguna anggaran, standar operasional prosedur revisi kuasa pengguna anggaran, laporan hibah, standar operasional prosedur daftar piutang negara, standar operasional prosedur surat keputusan pembebanan ganti rugi negara, standar operasional prosedur pengajuan surat perintah membayar ganti yang persediaan nihil/tambahan uang persediaan nihil, standar opersional prosedur laporan realisasi penerimaan negara bukan pajak, standar opersional prosedur pelaksanaan rekonsiliasi data laporan keuangan, standar opersional prosedur penyusunan, dan penyampaian laporan keuangan tingkat kementrian.', '2026-11-09 03:17:35'),
(45, 'KU 02.02', 'Penatausahaan Hibah', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pengelolaan hibah seperti hibah luar negeri dan dalam negeri, rekonsiliasi hibah, tindak lanjut hasil rekonsiliasi hibah, pembinaan, dan monitoring hibah.', '2026-11-09 03:17:35'),
(46, 'KU 02.03', 'Pejabat Perbendaharaan Negara', 'Rekaman kegiatan atau persitiwa yang berkaitan dengan kegiatan pengelolaan perbendaharaan, yaitu:  Surat keputusan pengangkatan kuasa pengguna anggaran; dan  Pejabat pembuat komitmen, pejabat penandatanganan Surat Perintah Membayar, bendahara penerimaan, bendahara pengeluaran, dan bendahara pengeluaran pembantu, pembinaan dan monitoring pejabat perbendaharaan negara.', '2026-11-09 03:17:35'),
(47, 'KU 02.04', 'Penyelesaian Kerugian Negara', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan penyelesaian kerugian negara berupa tuntutan ganti rugi seperti piutang negara, tuntutan perbendaharaaan, tuntutan ganti rugi, rekonsiliasi tuntutan ganti rugi, rekonsiliasi tuntutan perbendaharaan tindak lanjut laporan hasil pemeriksaan Badan Pemeriksa Keuangan Republik Indonesia, Inspektorat Jenderal, dan pembinaan dan monitoring penyelesaian kerugian negara.', '2026-11-09 03:17:35'),
(48, 'KU 02.05', 'Penatausahaan Rekening Pemerintah', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pengelolaan rekening pemerintah seperti pembikaan dan penutupan rekening, restrukturisasi rekening, rekonsilasi rekening, dan tindak lanjt hasil rekonsiliasi rekening.', '2026-11-09 03:17:35'),
(49, 'KU 03.01', 'Pertanggungjawaban Belanja', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pertanggungjawaban belanja di lingkungan Sekretariat Jenderal seperti surat permintaan pembayaran dan surat perintah membayar, kuitansi, pengeluaran real, dan surat penyediaan dana.', '2026-11-09 03:17:35'),
(50, 'KU 03.02', 'Buku Kas Umum dan Buku Pembantu', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pencatatan, penerimaan, dan pengeluaran permintaan belanja dari bendahara pembantu pengeluaran di lingkungan Sekretarian Jenderal.', '2026-11-09 03:17:35'),
(51, 'KU 03.03', 'Laporan Pertanggungjawaban Bendahara Pengeluaran', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pertanggungjawaban belanja bendahara pengeluaran dan Bendahara Pengeluaran Pembantu di lingkungan Sekretariat Jenderal.', '2026-11-09 03:17:35'),
(52, 'KU 03.04', 'Laporan Pertanggungjawaban Bendahara Penerimaan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pertanggungjawaban pendapatan bendahara penerimaaan.', '2026-11-09 03:17:35'),
(53, 'KU 03.05', 'Penerimaan Negara Pajak', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pertanggungjawaban penerimaan neara pajak.', '2026-11-09 03:17:35'),
(54, 'KU 04.01', 'Laporan Keungan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pelaporan komponen laporan keuangan antara lain laporan realisasi anggaran, laporan operasional, laporan perubahan ekuitas, neraca, catatan atas laporan keuangan, catatan atas laporan barang milik negara dan representasi manajemen, dan laporan barang pengguna.', '2026-11-09 03:17:35'),
(55, 'KU 04.02', 'Rekonsiliasi dan Data Laporan Keuangan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan rekonsiliasi komponen laporan keuangan secara intra (dengan pihak internal) maupun ekstra (dengan pihal eksternal) berupa berita acara rekonsiliasi, laporan kegaiatn, serta rekaman kegiatan atau peristiwa yang berkaitan dengan analisa data, pembinaan pendampingan, monitoring dan evaluasi penyusunan laporan keuangan.', '2026-11-09 03:17:35'),
(56, 'KU 04.03', 'Penyelesaian Tindak Lanjut Temuan Hasil Pemeriksaan Badan Pemeriksa Keuangan Repiblik Indonesia dan Inspektorat Jenderal', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan penyelesaian tindak lanjut temuan hasil pemeriksaan Badan Pemeriksa Keuangan Republik Indonesia dan Inspektorat Jenderal, berupa action plan, surat, nota dinas, laporan kegiatan, dan dokumen plekasanaan rekomendasi temuan hasil pemeriksaan.', '2026-11-09 03:17:35'),
(57, 'OT 01.01', 'Organisasi dan Tata Kerja Kementrian', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan organisasi dan tata kerja Kementrian.', '2026-11-09 03:17:35'),
(58, 'OT 01.02', 'Organisasi da Tata Kerja Kantor Wilayah', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan organisasi dan tat akerja kantor wilayah.', '2026-11-09 03:17:35'),
(59, 'OT 01.03', 'Organisasi dan Tata Kerja Unit Pelaksana Teknis', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan organisasi dan tata kerja unit pelaksana teknis.', '2026-11-09 03:17:35'),
(60, 'OT 01.04', 'Evaluasi Kelembagaan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan evaluasi kelembagaan.', '2026-11-09 03:17:35'),
(61, 'OT 02.01', 'Stabdarisasi Sarana Kerja', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan standarisasi sarana kerja.', '2026-11-09 03:17:35'),
(62, 'OT 02.02', 'Sistem, Prosedur, dan Metode Kerja', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan standar opersional prosedur.', '2026-11-09 03:17:35'),
(63, 'OT 02.03', 'Analisa dan Uraian Jabatan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan analisa dan uraian jabatan.', '2026-11-09 03:17:35'),
(64, 'OT 03.01', 'Penilaian Mandiri Pelaksanaan Reformasi Birokrasi', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penilaian mandiri pelaksanaan reformasi birokrasi.', '2026-11-09 03:17:35'),
(65, 'OT 03.02', 'Zona Integritas', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan zona integritas.', '2026-11-09 03:17:35'),
(66, 'OT 03.03', 'Evaluasi Reformasi Birokrasi', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan evaluasi reformasi birokrasi.', '2026-11-09 03:17:35'),
(67, 'OT 04', 'Instruksi Menteri', NULL, '2026-11-09 03:17:35'),
(68, 'SA 01.01', 'Inventaris Jabatan/Peta Jabatan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan inventarisasi jabatan/peta jabatan.', '2026-11-09 03:17:35'),
(69, 'SA 01.02', 'Evaluasi Jabatan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan evaluasi jabatan manajerial dan nonmanajerial.', '2026-11-09 03:17:35'),
(70, 'SA 01.03', 'Usulan Formasi', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan usulan formasi pegawai.', '2026-11-09 03:17:35'),
(71, 'SA 01.04', 'Alokasi Formasi', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan alokasi formasi pegawai.', '2026-11-09 03:17:35'),
(72, 'SA 02.01', 'Proses Penerimaan Sumber Daya Manusia Aparatur', 'Seleksi sumber daya manusia aparatur;  Penetapan kelulusan; dan  Pengumuman kelulusan.', '2026-11-09 03:17:35'),
(73, 'SA 02.02', 'Berkas Lamaran yang Tidak Diterima', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan berkan lamaran yang tidak diterima.', '2026-11-09 03:17:35'),
(74, 'SA 02.03', 'Surat Keputusan Calon Aparatur Sipil Negara/Aparatur Sipil Negara Kolektif', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan surat keputusan calon aparatur sipil/aparatur sipil negara kolektif.', '2026-11-09 03:17:35'),
(75, 'SA 02.04', 'Penerimaan Sumber Daya Manusia Sparatur Dari Sekolah Kedinasan Imigrasi dan Pemasyarakatan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penerimaan sumber daya manusia aparatur dari sekolah kedinasan imigrasi dan pemasyarakatan.', '2026-11-09 03:17:35'),
(76, 'SA 02.05', 'Ujian Dinas dan Ujian Penyesuaian Ijazah', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan ujian dinas dan ujian penyesuaian ijazah.', '2026-11-09 03:17:35'),
(77, 'SA 03.01', 'Pengangkatan Calon Aparatur Sipil Negara', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pengangkatan calon aparatur sipil negara yang antara lain yaitu keputusan pengangkatan calon aparatur sipil negara, surat pernyataan melaksanakan tugas, penempatan awal, proses pendidikan dan pelatihan, pembekalan calon aparatur sipil negara, program magang calon aparatur sipil negara di Unit Kerja, dan hasil pemeriksaan kesehatan jasmani rohani.', '2026-11-09 03:17:35'),
(78, 'SA 03.02', 'Pengangkatan Aparatur Sipil Negara', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pengangkatan aparatur sipil negara yang antara lain yaitu keputusan pengangkatan aparatur sipil negara, pengambilan sumpah/janji aparatur sipil negara, dan berita acara pelantikan aparatur sipil negara.', '2026-11-09 03:17:35'),
(79, 'SA 03.03', 'Pengangkatan Jabatan Struktural', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pengangkatan jabatan struktural yang antara lain yaitu keputusan pengangkatan jabatan struktural, pengambilan sumpah/janji aparatur sipil negara, dan berita acara pelantikan jabatan struktural.', '2026-11-09 03:17:35'),
(80, 'SA 03.04', 'Pengangkatan Jabatan Fungsional', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pengangkatan jabatan fungsional yang antara lain yaitu keputusan pengangkatan jabatan fungsional, pengambilan sumpah/janji aparatur sipil negara, dan berita acara pelantikan jabatan fungsional.', '2026-11-09 03:17:35'),
(81, 'SA 04.01', 'Alih Tugas/ Diperbantukan/ Dipekerjakan/ Pelaksana', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan alih tugas/diperbantukan/dipekerjakan/pelaksana.', '2026-11-09 03:17:35'),
(82, 'SA 04.02', 'Pelaksana Harian/ Pelaksana Tugas', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penunjukan pejabat pelaksana harian dikarenakan pejabat definitif tidak dapat menjalankan tugas luar, sakit, atau mengikuti pelatihan/kegiatan penunjukan pejabat pelaksana tugas untuk mengisi kekosongan jabatan apabila pejabat definitifnya belum dilantik.', '2026-11-09 03:17:35'),
(83, 'SA 04.03', 'Pencatuman Gelar Akademik', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pencantuman gelar akademik.', '2026-11-09 03:17:35'),
(84, 'SA 04.04', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan kenaikan gaji berkala pegawai', NULL, '2026-11-09 03:17:35'),
(85, 'SA 04.05', 'Kenaikan Pangkat/Golongan', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penyiapan bahan usul kenaikan pangkat/golongan.', '2026-11-09 03:17:35'),
(86, 'SA 04.06', 'Peninjauan Masa Kerja', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan peninjauan maa kerja.', '2026-11-09 03:17:35'),
(87, 'SA 04.07', 'Tim Penilai Kinerja', 'Rekaman kegiatan atau peristiwa yang berkaitan tim penilai kinerja pegawai.', '2026-11-09 03:17:35'),
(88, 'SA 04.08', 'Pengaktifan kembali dari Cuti di Luar Tanggunan Negara dan Pengaktifan Setelah Pemberhentian Sementara', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pengaktifan kembali dari cuti di luar tanggungan negara dan pengaktifan setelah pemberhentian sementara.', '2026-11-09 03:17:35'),
(89, 'SA 05.01', 'Penilaian Prestasi Kerja Pegawai', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan penilaian prestasi kerja pegawai termasuk yang berkaitan dengan daftar usul penetapan angka kredit/daftar usul penetapan nilai kinerja jabatan fungsional.', '2026-11-09 03:17:35'),
(90, 'SA 05.02', 'Pembinaan Disiplin dan Kode Etik', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pembinaan disiplin dan kode etik.', '2026-11-09 03:17:35'),
(91, 'SA 05.03', 'Pemberian Penghargaan dan Tanda Jasa', 'Rekaman kegiatan atau peristiwa yang berkaitan dengan pemberian penghargaan dan tanda jasa.', '2026-11-09 03:17:35'),
(92, 'SA 06.01', 'Pengembangan Kompetensi Jabatan Pimpinan Tinggi dan Administrasi', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengembangan kompetensi jabatan pimpinan tinggi dan administrasi.', '2026-11-09 03:17:35'),
(93, 'SA 06.02', 'Pengembangan Kompetensi Fungsional', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengembangan kompetensi fungsional.', '2026-11-09 03:17:35'),
(94, 'SA 06.03', 'Pengiriman Peserta Diklat', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengiriman peserta diklat.', '2026-11-09 03:17:35'),
(95, 'SA 06.04', 'Beasiswa Pegawai', 'rekaman kegiatan atau peristiwa yang berkaitan dengan beasiswa pegawai.', '2026-11-09 03:17:35'),
(96, 'SA 07.01', 'Tingkat Ringan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan proses hukuman disiplin tingkat ringan berupa pernyataan tidak puas, teguran lisan, dan teguran tertulis.', '2026-11-09 03:17:35'),
(97, 'SA 07.02', 'Tingkat Sedang', 'rekaman kegiatan atau peristiwa yang berkaitan dengan proses hukuman disiplin tingkat sedang berupa penundaan kenaikan gaji berkala, kenaikan pangkat.', '2026-11-09 03:17:35'),
(98, 'SA 07.03', 'Tingkat Berat', 'rekaman kegiatan atau peristiwa yang berkaitan dengan proses hukuman disiplin tingkat berat berupa penurunan pangkat, pembebasan jabatan, pemberhentian dengan hormat/tidak dengan hormat.', '2026-11-09 03:17:35'),
(99, 'SA 08.01', 'Data Sumber Daya Manusia Aparatur', 'rekaman kegiatan atau peristiwa yang berkaitan dengan data sumber daya manusia aparatur.', '2026-11-09 03:17:35'),
(100, 'SA 08.02', 'Identitas Pegawai', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengurusan identitas pegawai berupa kartu pegawai, kartu suami, dan kartu istri.', '2026-11-09 03:17:35'),
(101, 'SA 08.03', 'Izin Kepegawaian', 'rekaman kegiatan atau peristiwa yang berkaitan dengan izin kepegawaian berupa izin belajar, tugas belajar dalam negeri dan luar negeri.', '2026-11-09 03:17:35'),
(102, 'SA 08.04', 'Keanggotaan Sumber Daya Manusia Aparatur dalam Organisasi Sosial', 'rekaman kegiatan atau peristiwa yang berkaitan dengan keanggotaan sumber daya manusia aparatur dalam organisasi sosial.', '2026-11-09 03:17:35'),
(103, 'SA 08.05', 'Daftar Hadir/Absensi Sumber Daya Manusia Aparatur', 'rekaman kegiatan atau peristiwa yang berkaitan dengan daftar hadir/absensi sumber daya manusia aparatur.', '2026-11-09 03:17:35'),
(104, 'SA 09.01', 'Kesehatan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kesehatan pegawai dari aspek preventif, promotif, kuratif, dan rehabilitatif seperti medical check-up pegawai dan calon aparatur sipil negara, serta kegiatan peningkatan wawasan kesehatan.', '2026-11-09 03:17:35'),
(105, 'SA 09.02', 'Tabungan Perumahan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan tabungan perumahan bagi pegawai.', '2026-11-09 03:17:35'),
(106, 'SA 09.03', 'Tabungan dan Asuransi Pegawai Negeri', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengurusan tabungan dan asuransi pegawai negeri.', '2026-11-09 03:17:35'),
(107, 'SA 09.04', 'Cuti', 'rekaman kegiatan atau peristiwa yang berkaitan dengan permohonan usulan cuti pegawai berupa cuti tahunan, cuti besar, cuti bersalin, cuti karena alasan penting, cuti bersama, dan cuti di luar tanggungan negara.', '2026-11-09 03:17:35'),
(108, 'SA 09.05', 'Uang Duka Tewas', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pemberian uang duka tewas.', '2026-11-09 03:17:35'),
(109, 'SA 09.06', 'Pembekalan Purnabakti', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pembekalan purnabakti.', '2026-11-09 03:17:35'),
(110, 'SA 09.07', 'Mutasi Keluarga', 'rekaman kegiatan atau peristiwa yang berkaitan dengan administrasi nikah, anak, cerai, kematian, kartu suami, dan kartu istri.', '2026-11-09 03:17:35'),
(111, 'SA 09.08', 'Laporan Kekayaan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengurusan laporan kekayaan berupa laporan harta kekayaan aparatur sipil negara, dan laporan harta kekayaan penyelenggara negara.', '2026-11-09 03:17:35'),
(112, 'SA 10.01', 'Jabatan Pelaksana', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pembinaan jabatan pelaksana.', '2026-11-09 03:17:35'),
(113, 'SA 10.02', 'Jabatan Fungsional', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pembinaan jabatan fungsional.', '2026-11-09 03:17:35'),
(114, 'SA 11.01', 'Pemberhentian atas Permintaan Sendiri', 'rekaman kegiatan atau peristiwa yang berkaitan dengan proses pemberhentian atas permintaan sendiri.', '2026-11-09 03:17:35'),
(115, 'SA 11.02', 'Pemberhentian karena Batas Usia pensiun', 'rekaman kegiatan atau peristiwa yang berkaitan dengan proses pemberhentian karena batas usia pensiun.', '2026-11-09 03:17:35'),
(116, 'SA 11.03', 'Pemberhentian Karena Keuzuran/Kondisi Jasmani Dan Rohani/Meninggal Dunia (tewas)', 'rekaman kegiatan atau peristiwa yang berkaitan dengan proses pemberhentian karena keuzuran/kondisi jasmani dan rohani/meninggal dunia (tewas).', '2026-11-09 03:17:35'),
(117, 'SA 11.04', 'Pemberhentian karena Hilang', 'rekaman kegiatan atau peristiwa yang berkaitan dengan proses pemberhentian karena hilang.', '2026-11-09 03:17:35'),
(118, 'SA 11.05', 'Pemberhentian Sementara', 'rekaman kegiatan atau peristiwa yang berkaitan dengan proses pemberhentian sementara.', '2026-11-09 03:17:35'),
(119, 'SA 11.06', 'Pensiun Janda/Duda dan Anak', 'rekaman kegiatan atau peristiwa yang berkaitan dengan proses pensiun janda/duda dan anak', '2026-11-09 03:17:35'),
(120, 'SA 12', 'Berkas Perseorangan Pegawai Negeri Sipil', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pemberkasan personal file pegawai atau aparatur sipil negara selama menjadi pegawai, yaitu:a. nota penetapan nomor induk pegawai dan kelengkapannya;b. nota persetujuan/pertimbangan Kepala Badan Kepegawaian Negara;c. hasil pengujian kesehatan;d. surat keputusan pengangkatan calon pegawai negeri sipil;e. surat keputusan pengangkatan pegawai negeri sipil;f. surat keputusan peninjauan masa kerja;g. surat keputusan kenaikan pangkat;h. surat keputusan pengangkatan dalam atau pemberhentian dari jabatan struktural/fungsional;i. surat keputusan perpindahan wilayah kerja;j. surat keputusan perpindahan antar instansi;k. surat keputusan cuti di luar tanggungan negara;l. surat keputusan hukuman jabatan/hukuman disiplin pegawai negeri sipil;m. surat keputusan perbantuan/dipekerjakan di luar instansi induk;n. surat keputusan penarikan kembali dari perbantuan/dipekerjakan;o. surat keputusan pemberian uang tunggu;p. surat keputusan pembebasan dari jabatan organik karena diangkat sebagai pejabat negara;  q. surat keputusan pengalihan pegawai negeri sipil;r. surat keputusan pemberhentian sebagai pegawai negeri sipil;s. surat keputusan pemberhentian sementara;t. surat keputusan pengangkatan/pemberhentian sebagai pejabat negara;u. surat keputusan penempatan/penarikan pegawai;v. surat keputusan pengangkatan pada jabatan di luar instansi induk;w. surat keputusan pengaktifan kembali sebagai pegawai negeri sipil;x. surat keputusan pensiun;y. surat keputusan penggantian nama;z. surat keterangan pernyataan hilang;aa. surat keterangan kembalinya pegawai negeri sipil yang dinyatakan hilang;bb. surat perbaikan tanggal tahun kelahiran;cc. akta nikah/cerai;dd. akta kelahiran;ee. isian formulir pendataan ulang pegawai negeri sipil;ff. berita acara pemeriksaan termasuk keputusan/rekomendasi majelis kode etik;gg. berita acara pengambilan sumpah/janji pegawai negeri sipil dan jabatan;hh. surat pernyataan melaksanakan tugas/menduduki jabatan/surat pernyataan pelantikan;ii. surat permohonan menjadi anggota partai politik;jj. surat keterangan mutasi keluarga;kk. surat keterangan meninggal dunia;ll. surat keterangan peningkatan pendidikan;mm. surat keterangan hasil penelitian khusus;nn. surat pemberitahuan kenaikan gaji berkala;oo. surat tugas/izin belajar dalam/luar negeri;pp. surat izin berpergian keluar negeri;qq. surat pertimbangan status pegawai negeri sipil;rr. surat pernyataan pengunduran diri dari jabatan organik karena dicalonkan sebagai kepala/wakil kepala daerah;ss. penetapan angka kredit jabatan fungsional;tt. ijazah/sertifikat; danuu. pengembangan karir sumber daya manusia aparatur.', '2026-11-09 03:17:35'),
(121, 'SA 13', 'Berkas Perseorangan Pegawai Pemerintah Dengan Perjanjian Kerja', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pemberkasan personal pegawai pemerintah dengan perjanjian kerja.', '2026-11-09 03:17:35'),
(122, 'SA 14', 'Berkas Perseorangan Menteri, Wakil Menteri Dan Pejabat Negara Lainnya', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pemberkasan perseorangan Menteri, wakil Menteri, dan pejabat negara lainnya.', '2026-11-09 03:17:35'),
(123, 'SA 15', 'Berkas Perseorangan Pimpinan Tinggi Madya', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pemberkasan perseorangan pimpinan tinggi madya.', '2026-11-09 03:17:35'),
(124, 'SA 16', 'Berkas Perseorangan Aparatur Sipil Negara yang Secara Individual Ditentukan oleh Menteri Berjasa atau Terlibat Peristiwa Berskala Nasional', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pemberkasan perseorangan aparatur sipil negara yang secara individual ditentukan oleh Menteri berjasa atau terlibat peristiwa berskala nasional.', '2026-11-09 03:17:35'),
(125, 'SA 17.01', 'Korps Pegawai Republik Indonesia', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan Korps Pegawai Republik Indonesia.', '2026-11-09 03:17:35'),
(126, 'SA 17.02', 'Dharma Wanita', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan organisasi dharma wanita.', '2026-11-09 03:17:35'),
(127, 'SA 17.03', 'Koperasi', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan koperasi.', '2026-11-09 03:17:35'),
(128, 'PB 01.01', 'Usulan Rencana Kebutuhan Barang Milik Negara', NULL, '2026-11-09 03:17:35'),
(129, 'PB 01.02', 'Rencana Kebutuhan Barang Milik Negara Kementerian', NULL, '2026-11-09 03:17:35'),
(130, 'PB 01.03', 'Hasil Analisis Kebutuhan Barang Milik Negara', NULL, '2026-11-09 03:17:35'),
(131, 'PB 01.04', 'Rencana Kebutuhan Aset Berwujud', NULL, '2026-11-09 03:17:35'),
(132, 'PB 01.05', 'Rencana Kebutuhan Aset Tak Berwujud', NULL, '2026-11-09 03:17:35'),
(133, 'PB 02.01', 'Pengadaan Barang Persediaan (habis pakai)', NULL, '2026-11-09 03:17:35'),
(134, 'PB 02.02', 'Pengadaan Barang bukan Persediaan', NULL, '2026-11-09 03:17:35'),
(135, 'PB 02.03', 'Pengadaan Jasa Lainnya', NULL, '2026-11-09 03:17:35'),
(136, 'PB 02.04', 'Pengadaan Jasa Konsultasi', NULL, '2026-11-09 03:17:35'),
(137, 'PB 02.05', 'Pengadaan Teknis Aset Tetap (tanah)', NULL, '2026-11-09 03:17:35'),
(138, 'PB 02.06', 'Pengadaan Aset Tidak Berwujud (perangkat lunak)', NULL, '2026-11-09 03:17:35'),
(139, 'PB 02.07', 'Pengadaan Sewa', NULL, '2026-11-09 03:17:35'),
(140, 'PB 02.08', 'Pengadaan Modal Peralatan dan Mesin', NULL, '2026-11-09 03:17:35'),
(141, 'PB 02.09', 'Pekerjaan Konstruksi (bangunan)', NULL, '2026-11-09 03:17:35'),
(142, 'PB 02.10', 'Pengelolaan Layanan Pengadaan secara Elektronik dan Data Informasi Pengadaan Barang/Jasa', NULL, '2026-11-09 03:17:35'),
(143, 'PB 02.11', 'Pembinaan, Bimbingan, Pendampingan, Dan Konsultasi Teknis Pengadaan Barang/Jasa', NULL, '2026-11-09 03:17:35'),
(144, 'PB 02.12', 'Tindak Lanjut Hasil Pemeriksaan', NULL, '2026-11-09 03:17:35'),
(145, 'PB 02.13', 'Laporan Pengadaan Barang/Jasa', NULL, '2026-11-09 03:17:35'),
(146, 'PB 02.14', 'Telaahan Permasalahan Pengadaan Barang/Jasa', NULL, '2026-11-09 03:17:35'),
(147, 'PB 02.15', 'Unit Kerja Pengadaan Barang dan Jasa• Sekretariat Unit Kerja Pengadaan Barang dan Jasa• Satuan Pelaksana Unit Kerja Pengadaan Barang dan Jasa Wilayah', NULL, '2026-11-09 03:17:35'),
(148, 'PB 02.16', 'Pendistribusian Barang Milik Negara', NULL, '2026-11-09 03:17:35'),
(149, 'PB 03.01', 'Penggunaan Barang Milik Negara', 'a. berkas permohonan status penggunaan barang milik negara atau status penggunaan barang milik negara untuk dioperasionalkan oleh pihak lain;b. surat keputusan penetapan status penggunaan barang milik negara atau status penggunaan barang milik negara untuk dioperasionalkan oleh pihak lain;c. berkas penggunaan sementara barang milik negara (permohonan, surat keputusan, dan tindak lanjut);d. berkas pengalihan status penggunaan barang milik negara (permohonan, surat keputusan, dan tindak lanjut);e. berkas pengalihan penggunaan barang milik negara (permohonan, surat keputusan, dan tindak lanjut); danf. berkas alih fungsi barang milik negara (permohonan, surat keputusan, dan tindak lanjut).', '2026-11-09 03:17:35'),
(150, 'PB 03.02', 'Barang Milik Negara Bernilai Sejarah', 'rekaman kegiatan atau peristiwa yang berkaitan dengan barang milik negara yang bernilai sejarah.', '2026-11-09 03:17:35'),
(151, 'PB 03.03', 'pemanfaatan barang milik negara', 'rekaman kegiatan atau peristiwa yang berkaitan dengan permohonan, surat keputusan, dan tindak lanjut sewa, pinjam pakai, kerja sama pemanfaatan, bangunan guna serah, bangunan serah guna, dan kerja sama pemanfaatan infrastruktur', '2026-11-09 03:17:35'),
(152, 'PB 03.04', 'Permasalahan Barang Milik Negara dan Berkas Pengamanan dan Pemeliharaan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan permasalahan barang milik negara dan berkas pengamanan dan pemeliharaan berupa surat keputusan, tim, tindak lanjut penyelesaian masalah dan laporan data tanah.', '2026-11-09 03:17:35'),
(153, 'PB 03.05', 'Rumah Negara', 'a. berkas permohonan penetapan status penggolongan rumah negara;b. surat keputusan penetapan status penggolongan rumah negara;c. surat pembatalan ijin penghunian rumah negara; dand. surat ijin penghunian rumah negara.', '2026-11-09 03:17:35'),
(154, 'PB 04.01', 'Pencatataan Barang Milik Negara', NULL, '2026-11-09 03:17:35'),
(155, 'PB 04.02', 'Inventarisasi', NULL, '2026-11-09 03:17:35'),
(156, 'PB 04.03', 'Opname Fisik', NULL, '2026-11-09 03:17:35'),
(157, 'PB 04.04', 'Rekonsiliasi Data Barang Milik Negara', NULL, '2026-11-09 03:17:35'),
(158, 'PB 04.05', 'Pengawasan dan Pengendalian Barang Milik Negara', NULL, '2026-11-09 03:17:35'),
(159, 'PB 04.06', 'Laporan Barang Milik Negara', NULL, '2026-11-09 03:17:35'),
(160, 'PB 05.01', 'Penjualan', NULL, '2026-11-09 03:17:35'),
(161, 'PB 05.02', 'Tukar Menukar', NULL, '2026-11-09 03:17:35'),
(162, 'PB 05.03', 'Hibah', NULL, '2026-11-09 03:17:35'),
(163, 'PB 05.04', 'Pemusnahan dan Penghapusan Barang Milik Negara Tidak Bernilai Sejarah', NULL, '2026-11-09 03:17:35'),
(164, 'PB 05.05', 'Pemusnahan dan Penghapusan Barang Milik Negara Bernilai Sejarah', NULL, '2026-11-09 03:17:35'),
(165, 'KS 01.01', 'Lembaga Tinggi Negara', 'rekaman kegiatan atau peristiwa yang substansinya berkaitan dengan lembaga tinggi negara, baik dalam negeri maupun luar negeri, seperti Dewan Perwakilan Rakyat/Majelis Permusyawaratan Rakyat, Mahkamah Agung, Badan Pemeriksa Keuangan Republik Indonesia.', '2026-11-09 03:17:35'),
(166, 'KS 01.02', 'Lembaga Pemerintah', 'rekaman kegiatan atau peristiwa yang substansinya berkaitan dengan lembaga pemerintah, baik dalam negeri, seperti kementerian/lembaga, maupun perwakilan pemerintah negara sahabat (bilateral, regional, dan multilateral), dan organisasi internasional.', '2026-11-09 03:17:35'),
(167, 'KS 01.03', 'Organisasi Kemasyarakatan/Lembaga Swasta', 'rekaman kegiatan atau peristiwa yang substansinya berkaitan dengan organisasi kemasyarakatan/lembaga swasta, baik dalam negeri, maupun organisasi internasional non pemerintah.', '2026-11-09 03:17:35'),
(168, 'KS 01.04', 'Perguruan Tinggi/Sekolah', 'rekaman kegiatan atau peristiwa yang substansinya berkaitan dengan kerja sama/berhubungan dengan perguruan tinggi/sekolah.', '2026-11-09 03:17:35'),
(169, 'KS 02', 'Nota Kesepahaman/Nota Kesepakatan/Memorandum Of Understanding/Kontrak/ Perjanjian Kerja Sama Dalam Negeri dan Luar Negeri', 'rekaman kegiatan atau peristiwa yang substansinya berkaitan dengan proses penyusunan suatu perjanjian kerja sama, mulai dari penjajakan, perundingan, perumusan, hingga penandatanganan.', '2026-11-09 03:17:35'),
(170, 'KS 03', 'Permintaan dan Pengelolaan Data Kerja Sama', 'rekaman kegiatan atau peristiwa yang substansinya berkaitan dengan permintaan dan pengelolaan data kerja sama, baik dalam negeri maupun luar negeri.', '2026-11-09 03:17:35'),
(171, 'KS 04', 'Audiensi/Kunjungan', 'rekaman kegiatan atau peristiwa yang substansinya berkaitan dengan fasilitasi audiensi/kunjungan dari dan/kepada kementerian/lembaga, organisasi kemasyarakatan/lembaga swasta, organisasi internasional/organisasi internasional nonpemerintah.', '2026-11-09 03:17:35'),
(172, 'KS 05', 'Pemantauan dan Evaluasi', 'rekaman kegiatan atau peristiwa yang substansinya berkaitan dengan kegiatan pemantuan dan evaluasi atas pelaksanaan kerjasama, baik dalam negeri maupun luar negeri.', '2026-11-09 03:17:35'),
(173, 'KS 06', 'Administrasi Kerja Sama', 'rekaman kegiatan atau peristiwa yang berkaitan dengan permohonan izin tenaga asing, fasilitasi perpajakan dalam kerangka kerja sama teknik serta pengelolaan data hibah sebagai pertanggungjawaban dari suatu perjanjian kerja sama.', '2026-11-09 03:17:35'),
(174, 'HK 01.01', 'Penyusunan Rencana Pembentukan Peraturan Perundang-undangan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan penyusunan rencana pembentukan peraturan perundang-undangan.', '2026-11-09 03:17:35'),
(175, 'HK 01.02', 'Instrumen Hukum yang Bersifat Nasional', 'rekaman kegiatan atau peristiwa yang berkaitan dengan instrumen hukum yang bersifat nasional.', '2026-11-09 03:17:35'),
(176, 'HK 01.03', 'Instrumen Hukum yang Bersifat Internal', 'rekaman kegiatan atau peristiwa yang berkaitan dengan instrumen hukum yang bersifat internal.', '2026-11-09 03:17:35'),
(177, 'HK 02.01', 'Advokasi Hukum Litigasi', 'rekaman kegiatan atau peristiwa yang berkaitan dengan administrasi persidangan (surat dinas, nota dinas) serta dokumen/ naskah yang dibuat dalam rangka proses beracara berupa relaas panggilan, gugatan, eksepsi dan jawaban, replik, duplik, daftar bukti, dan kesimpulan.', '2026-11-09 03:17:35'),
(178, 'HK 02.02', 'Advokasi Hukum Nonlitigasi', 'rekaman kegiatan atau peristiwa yang berkaitan dengan administrasi perkara nonlitigasi berupa surat dinas atau nota dinas.', '2026-11-09 03:17:35'),
(179, 'HK 02.03', 'Pengaduan Hukum', 'rekaman kegiatan atau peristiwa yang berkaitan dengan tanggapan/respon terhadap pengaduan hukum berupa nota dinas atau surat dinas.', '2026-11-09 03:17:35'),
(180, 'HK 02.04', 'Bantuan Hukum', 'rekaman kegiatan atau peristiwa yang berkaitan dengan surat jawaban terhadap permohonan bantuan hukum yang diajukan berupa nota dinas atau surat dinas.', '2026-11-09 03:17:35'),
(181, 'HK 02.05', 'Layanan Aspirasi dan Pengaduan Online Rakyat', 'rekaman kegiatan atau peristiwa yang berkaitan dengan layanan aspirasi dan pengaduan online rakyat berupa nota dinas atau surat dinas.', '2026-11-09 03:17:35'),
(182, 'HK 02.06', 'Sistem Informasi Pelayanan Publik', 'rekaman kegiatan atau peristiwa yang berkaitan dengan sistem informasi pelayanan publik berupa nota dinas atau surat dinas.', '2026-11-09 03:17:35'),
(183, 'HK 02.07', 'Telaah Hukum', 'rekaman kegiatan atau peristiwa yang berkaitan dengan telaah hukum.', '2026-11-09 03:17:35'),
(184, 'HK 03', 'Sosialisasi/Penyuluhan dan Pembinaan Hukum', NULL, '2026-11-09 03:17:35'),
(185, 'UM 01.01', 'Penciptaan Arsip', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan Pencipta Arsip.', '2026-11-09 03:17:35'),
(186, 'UM 01.02', 'Layanan Penggunaan Arsip', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan layanan penggunaan Arsip.', '2026-11-09 03:17:35'),
(187, 'UM 01.03', 'Pemberkasan Arsip', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pemberkasan Arsip.', '2026-11-09 03:17:35'),
(188, 'UM 01.04', 'Penataan Arsip', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan jadwal piket, formulir check-list suhu dan kelembapan, fumigasi (permohonan, pengumuman, dan laporan), dan pengumuman/pemberitahuan ke Unit Pengolah.', '2026-11-09 03:17:35'),
(189, 'UM 01.05', 'Pemeliharaan dan Perawatan Arsip Inaktif', 'a. jadwal piket;b. formulir check-list suhu dan kelembapan;c. fumigasi (permohonan, pengumuman, dan laporan);d. pengumuman/pemberitahuan ke Unit Kerja; dane. pengolah.', '2026-11-09 03:17:35'),
(190, 'UM 01.06', 'Alih Media Arsip', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan alih media Arsip.', '2026-11-09 03:17:35'),
(191, 'UM 01.07', 'Program Arsip Vital dan Terjaga', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan program Arsip vital dan terjaga.', '2026-11-09 03:17:35'),
(192, 'UM 01.08', 'Unggah Informasi Kearsipan pada Sistem Informasi Kearsipan Nasional', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan unggah informasi kearsipan pada Sistem Informasi Kearsipan Nasional.', '2026-11-09 03:17:35'),
(193, 'UM 01.09', 'Pemindahan Arsip', 'a. berita acara pemindahan; danb. daftar Arsip yang dipindahkan.', '2026-11-09 03:17:35'),
(194, 'UM 01.10', 'Pemusnahan Arsip', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pemusnahan Arsip Inaktif, yaitu:a. surat keputusan tim penilai pemusnahan Arsip;b. notula rapat;c. rekomendasi/pertimbangan panitia penilai;d. Arsip;e. surat permintaan persetujuan kepada Kepala Arsip Nasional Republik Indonesia;f. surat persetujuan pemusnahan arsip dari Kepala Arsip Nasional Republik Indonesia;g. berita acara pemusnahan Arsip;h. daftar Arsip yang dimusnahkan; dani. surat keputusan pemusnahan Arsip dari Menteri.', '2026-11-09 03:17:35'),
(195, 'UM 01.11', 'Penyerahan Arsip', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan penyerahan Arsip permanen ke Arsip Nasional Republik Indonesia, yaitu:a. surat keputusan tim pembentukan panitia penilai Arsip;b. notula rapat panitia penilai Arsip;c. rekomendasi/pertimbangan panitia penilai Arsip;d. surat pernyataan autentik, terpercaya, utuh, dan dapat digunakan dari Pencipta Arsip;e. surat permohonan penyerahan arsip statis dari Menteri kepada Kepala Arsip Nasional Republik Indonesia;f. surat persetujuan dari Kepala Arsip Nasional Republik Indonesia;g. surat keputusan penyerahan/persetujuan penyerahan Arsip statis;h. berita acara penyerahan Arsip statis; dani. daftar Arsip yang diserahkan.', '2026-11-09 03:17:35'),
(196, 'UM 01.12', 'Pembinaan Kearsipan', NULL, '2026-11-09 03:17:35'),
(197, 'UM 01.13', 'Pengawasan Kearsipan', NULL, '2026-11-09 03:17:35'),
(198, 'UM 01.14', 'Monitoring dan Evaluasi', NULL, '2026-11-09 03:17:35'),
(199, 'UM 02.01', 'Administrasi Penggunaan Ruang dan Peralatan Kantor', 'rekaman Kegiatan atau Peristiwa yang Berkaitan dengan Peminjaman dan Penggunaan Ruang dan Peralatan Kantor.', '2026-11-09 03:17:35'),
(200, 'UM 02.02', 'Administrasi Peminjaman, Penggunaan, dan Penghunian Rumah Negara', 'rekaman kegiatan atau peristiwa yang berkaitan dengan peminjaman, penggunaan, dan penghunian rumah negara.', '2026-11-09 03:17:35'),
(201, 'UM 02.03', 'Administrasi Peminjaman, Penggunaan, dan Pemeliharaan Kendaraan Dinas', 'rekaman kegiatan atau peristiwa yang berkaitan dengan peminjaman, penggunaan, dan pemeliharaan kendaraan dinas.', '2026-11-09 03:17:35'),
(202, 'UM 02.04', 'Administrasi Peminjaman, Penggunaan dan Pemeliharaan Barang Elektronik serta Mesin', 'rekaman kegiatan atau peristiwa yang berkaitan dengan peminjaman, penggunaan, dan pemeliharaan barang elektronik serta mesin.', '2026-11-09 03:17:35'),
(203, 'UM 02.05', 'Administrasi Pemeliharaan Gedung dan Bangunan serta Area Kantor', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pemeliharaan gedung dan bangunan serta area kantor.', '2026-11-09 03:17:35'),
(204, 'UM 02.06', 'Administrasi Pemeliharaan Alat Kesehatan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pemeliharaan alat kesehatan.', '2026-11-09 03:17:35'),
(205, 'UM 02.07', 'Administrasi Perjalanan Dinas', 'rekaman kegiatan atau peristiwa yang berkaitan dengan usulan perjalanan dinas baik dalam maupun luar negeri.', '2026-11-09 03:17:35'),
(206, 'UM 02.08', 'Administrasi Penghematan Energi dan Air', 'rekaman kegiatan atau peristiwa yang berkaitan dengan penghematan energi dan air.', '2026-11-09 03:17:35'),
(207, 'UM 03.01', 'Penyelenggaraan Upacara Nasional', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan penyelenggaraan upacara nasional.', '2026-11-09 03:17:35'),
(208, 'UM 03.02', 'Pelayanan Tamu, Acara Kedinasan, Jamuan, dan Ramah Tamah', 'rekaman kegiatan atau peristiwa yang berkaitan dengan kegiatan pelayanan tamu, acara kedinasan, jamuan, dan ramah tamah.', '2026-11-09 03:17:35'),
(209, 'UM 03.03', 'Daftar Nama Pejabat dan Alamat', 'rekaman kegiatan atau peristiwa yang berkaitan dengan penyampaian informasi terkait dengan daftar nama pejabat dan alamat.', '2026-11-09 03:17:35'),
(210, 'UM 04.01', 'Pengamanan Personil', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengamanan personil very very important person / very important person.', '2026-11-09 03:17:35'),
(211, 'UM 04.02', 'Pengamanan Lingkungan, Fisik, dan Instalasi', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengamanan lingkungan, fisik, dan instalasi.', '2026-11-09 03:17:35'),
(212, 'UM 04.03', 'Pengamanan Dokumen dan Informasi Rahasia', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengamanan dokumen dan informasi rahasia.', '2026-11-09 03:17:35'),
(213, 'UM 04.04', 'Laporan Keamanan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan laporan pengamanan di lingkungan Unit Kerja.', '2026-11-09 03:17:35'),
(214, 'UM 04.05', 'Laporan Kejadian', 'rekaman kegiatan atau peristiwa yang berkaitan dengan laporan kejadian di lingkungan Unit Kerja.', '2026-11-09 03:17:35'),
(215, 'UM 04.06', 'Permintaan dan Bantuan Pengamanan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan permintaan dan bantuan pengamanan.', '2026-11-09 03:17:35'),
(216, 'UM 05.01', 'Layanan Keagamaan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan layanan keagamaan seperti permintaan rohaniawan, undangan kegiatan ceramah keagamaan, permohonan narasumber ceramah keagamaan, himbauan zakat, himbauan qurban, undangan shalat idul fitri, dan idul adha serta kegiatan keagamaan lainnya.', '2026-11-09 03:17:35'),
(217, 'UM 05.02', 'Layanan Kesehatan Jasmani', 'rekaman kegiatan atau peristiwa yang berkaitan dengan layanan kesehatan jasmani seperti pelaksanaan senam pagi, permintaan instruktur senam pagi, dan surat keputusan instruktur senam.', '2026-11-09 03:17:35'),
(218, 'UM 05.03', 'Pelayanan Kesehatan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pelayanan kesehatan seperti layanan medis poli gigi, poli umum, dan poli mata.', '2026-11-09 03:17:35'),
(219, 'UM 06.01', 'Akusisi', 'a. hadiah;b. hibah;c. tukar menukar;d. pendistribusian bahan pustaka surplus; dane. inventarisasi bahan pustaka (buku induk).', '2026-11-09 03:17:35'),
(220, 'UM 06.02', 'Pegolahan Bahan Pustaka', 'a. klasifikasi dan tajuk subyek;b. katalogisasi; danc. abstrak bahan pustaka.', '2026-11-09 03:17:35'),
(221, 'UM 06.03', 'Pangkalan Data Koleksi Perpustakaan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pangkalan data koleksi perpustakaan.', '2026-11-09 03:17:35'),
(222, 'UM 06.04', 'Layanan Perpustakaan', 'a. keanggotaan;b. sirkulasi;c. referensi;d. alih bahasa;e. kerja sama perpustakaan;f. pengembangan teknologi dan informasi perpustakaan; dang. penanyangan bahan pustaka.', '2026-11-09 03:17:35'),
(223, 'UM 06.05', 'Preservasi Bahan Pustaka', 'a. perawatan bahan pustaka;b. perbaikan bahan pustaka;c. penjilidan; dand. reproduksi foto.', '2026-11-09 03:17:35'),
(224, 'UM 06.06', 'Pengembangan Perpustakaan', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pengembangan perpustakaan, yaitu:a. standar nasional perpustakaan;b. pedoman perpustakaan;c. akreditasi perpustakaan;d. pengkajian perpustakaan; dane. promosi perpustakaan (publikasi, pameran).', '2026-11-09 03:17:35'),
(225, 'UM 06.07', 'Pendidikan dan Pelatihan Perpustakaan', NULL, '2026-11-09 03:17:35'),
(226, 'UM 06.08', 'Tenaga Perpustakaan', 'a. sertifikasi tenaga perpustakaan;b. pembinaan tenaga perpustakaan; danc. penilaian jabatan fungsional pustakawan.', '2026-11-09 03:17:35'),
(227, 'PW 01.01', 'Kebijakan Pengawasan', NULL, '2026-11-09 03:17:35'),
(228, 'PW 01.02', 'Program Kerja Pengawasan Tahunan', NULL, '2026-11-09 03:17:35'),
(229, 'PW 01.03', 'Program Kerja Administrasi Umum', NULL, '2026-11-09 03:17:35'),
(230, 'PW 01.04', 'Rapat Koordinasi Pengawasan', NULL, '2026-11-09 03:17:35'),
(231, 'PW 01.05', 'Ikhtisar Hasil Pengawasan', NULL, '2026-11-09 03:17:35'),
(232, 'PW 02.01', 'Audit Kinerja dan Informasi, Reviu, dan Evaluasi', NULL, '2026-11-09 03:17:35'),
(233, 'PW 02.02', 'Audit Tujuan Tertentu/Khusus', NULL, '2026-11-09 03:17:35'),
(234, 'PW 02.03', 'Pemantauan/Monitoring', 'a. pemantauan Badan Pemeriksa Keuangan Republik Indonesia;b. pemantauan Badan Pengawasan Keuangan dan Pembangunan Republik Indonesia;  c. pemantauan Ombudsman Republik Indonesia; dand. pemantauan Inspektorat Jenderal.', '2026-11-09 03:17:35'),
(235, 'PW 02.04', 'Pengawasan Lainnya, Pendampingan, Sosialisasi, dan Perjanjian Kerja Sama', NULL, '2026-11-09 03:17:35'),
(236, 'PW 03.01', 'Laporan Hasil Audit Kinerja, Informasi Data Pendukung Pemeriksaan Dalam Negeri dan Luar Negeri', NULL, '2026-11-09 03:17:35'),
(237, 'PW 03.02', 'Laporan Hasil Audit Tujuan Tertentu (audit khusus)', NULL, '2026-11-09 03:17:35'),
(238, 'PW 03.03', 'Pelaporan Pemantauan/Monitoring Badan pemeriksan keuangan Republik Indonesia, Badan Pengawasan Keuangan dan Pembangunan Republik Indonesia, Ombudsman Republik Indonesia, dan Inspektorat Jenderal', NULL, '2026-11-09 03:17:35'),
(239, 'PW 03.04', 'Pelaporan Pengawasan Lainnya, Pendampingan, Sosialisasi, dan Perjanjian Kerja Sama', NULL, '2026-11-09 03:17:35'),
(240, 'PW 03.05', 'Pelaporan Inspektorat Jenderal', NULL, '2026-11-09 03:17:35'),
(241, 'PW 04.01', 'Tindak Lanjut Hasil Audit Kinerja', NULL, '2026-11-09 03:17:35'),
(242, 'PW 04.02', 'Tindak Lanjut Hasil Audit Khusus', NULL, '2026-11-09 03:17:35'),
(243, 'PW 04.03', 'Tindak Lanjut Badan Pengawasan Keuangan dan Pembangunan Republik Indonesia, Badan Pemeriksa Keuangan Republik Indonesia, dan Inspektorat Jenderal', NULL, '2026-11-09 03:17:35'),
(244, 'PW 05', 'Reviu', 'rekaman kegiatan atas pelaksanaan kegiatan penelaahan yang dilakukan oleh aparat pengawasan intern pemerintah secara sistematis, objektif, dan terstruktur terhadap dokumen, data, dan/atau pelaksanaan kegiatan, guna menghasilkan rekomendasi perbaikan sebagai dasar untuk ditindaklanjuti oleh Unit Kerja terkait sesuai dengan ketentuan yang berlaku.', '2026-11-09 03:17:35'),
(245, 'PW 06.01', 'Whistle Blowing System', NULL, '2026-11-09 03:17:35'),
(246, 'PW 06.02', 'Gratifikasi', NULL, '2026-11-09 03:17:35'),
(247, 'PW 06.03', 'Pengaduan Tertulis (sms gateway, po box, dan surat elektronik)', NULL, '2026-11-09 03:17:35'),
(248, 'PW 06.04', 'Pengaduan melalui Aplikasi dan Layanan Aspirasi dan Pengaduan Online Rakyat', NULL, '2026-11-09 03:17:35'),
(249, 'PW 06.05', 'Pengaduan Ombudsman', NULL, '2026-11-09 03:17:35'),
(250, 'PW 07.01', 'Tanggapan/Telaahan Hukuman Disiplin yang Tidak Ditindaklanjuti', NULL, '2026-11-09 03:17:35'),
(251, 'PW 07.02', 'Tanggapan/Telaahan Hukuman Disiplin yang Ditindaklanjuti', NULL, '2026-11-09 03:17:35'),
(252, 'PW 07.03', 'Daftar Nama Pegawai Kementerian yang Dikenakan Sanksi Hukuman Disiplin/Kartu Cela', NULL, '2026-11-09 03:17:35'),
(253, 'TI 01.01', 'Rencana Induk Teknologi Informasi', 'rekaman kegiatan atau peristiwa yang berkaitan rencana induk teknologi informasi.', '2026-11-09 03:17:35'),
(254, 'TI 01.02', 'Penyusunan Program', 'rekaman kegiatan atau peristiwa yang berkaitan penyusunan program.', '2026-11-09 03:17:35'),
(255, 'TI 01.03', 'Pengembangan Aplikasi', 'rekaman kegiatan atau peristiwa yang berkaitan pengembangan aplikasi sumber daya manusia dan website.', '2026-11-09 03:17:35'),
(256, 'TI 01.04', 'Pengembangan Database, Situs Internet, dan Surat Elektronik', 'rekaman kegiatan atau peristiwa yang berkaitan dengan pelaksanaan pengembangan database, situs internet, dan surat elektronik.', '2026-11-09 03:17:35'),
(257, 'TI 02.01', 'Kuesioner, Data Pendukung, dan Analisis', NULL, '2026-11-09 03:17:35'),
(258, 'TI 03', 'Pengamanan Jaringan', 'a. pemeliharaan jaringan;b. audit jaringan; danc. laporan hasil audit.', '2026-11-09 03:17:35'),
(259, 'TI 04.01', 'Pedoman Standarisasi Teknologi dan Informasi', 'penyusunan pedoman standarisasi teknologi dan informasi yang berkaitan dengan peraturan menteri, keputusan Menteri dan standar operasional prosedur.', '2026-11-09 03:17:35'),
(260, 'TI 04.02', 'Implementasi Aplikasi', 'rekaman kegiatan atau peristiwa yang berkaitan dengan implementasi aplikasi seperti surat perencanaan komite teknologi, informasi, dan komunikasi, aplikasi satu data, tanda tangan digital, dan sertifikat elektronik.', '2026-11-09 03:17:35');
INSERT INTO `kategori_surat` (`id`, `kode`, `nama`, `deskripsi`, `created_at`) VALUES
(261, 'TI 04.03', 'Implementasi Situs Internet, Portal Internet, dan Surat Elektronik', 'rekaman kegiatan atau peristiwa yang berkaitan dengan implementasi situs internet, portal internet, dan surat elektronik.', '2026-11-09 03:17:35'),
(262, 'TI 04.04', 'Uji Coba Infrastruktur', NULL, '2026-11-09 03:17:35'),
(263, 'TI 05.01', 'Pengelolaan Jaringan', NULL, '2026-11-09 03:17:35'),
(264, 'TI 05.02', 'Pengelolaan Jaringan Sistem Informasi', NULL, '2026-11-09 03:17:35'),
(265, 'TI 05.03', 'Pengelolaan Database', NULL, '2026-11-09 03:17:35'),
(266, 'TI 05.04', 'Pengelolaan Situs Internet, Portal Internet, dan Surat Elektronik', NULL, '2026-11-09 03:17:35'),
(267, 'TI 05.05', 'Pengelolaan Aplikasi', NULL, '2026-11-09 03:17:35'),
(268, 'TI 05.06', 'Pengelolaan Alat Pendukung', NULL, '2026-11-09 03:17:35'),
(269, 'TI 06.01', 'Naskah Layanan Keluhan Layanan Pengadaan secara Elektronik', NULL, '2026-11-09 03:17:35'),
(270, 'TI 06.02', 'Tindak Lanjut Keluhan', NULL, '2026-11-09 03:17:35'),
(271, 'TI 06.03', 'Monitoring/Pemantauan Layanan Keluhan Tentang Perangat Lunak/Perangkat Keras', NULL, '2026-11-09 03:17:35'),
(272, 'TI 06.04', 'Evaluasi Teknologi Informasi', NULL, '2026-11-09 03:17:35'),
(273, 'TI 07.01', 'Media Massa (cetak, elektronik, dan media sosial)', NULL, '2026-11-09 03:17:35'),
(274, 'TI 07.02', 'Sosialisasi dan Diseminasi', NULL, '2026-11-09 03:17:35'),
(275, 'TI 07.03', 'Pengelolaan Pejabat Pengelola Informasi dan Dokumentasi', NULL, '2026-11-09 03:17:35'),
(276, 'TI 07.04', 'Badan Koordinasi Hubungan Masyarakat', NULL, '2026-11-09 03:17:35'),
(277, 'TI 07.05', 'Peliputan', NULL, '2026-11-09 03:17:35'),
(278, 'TI 07.06', 'Konferensi Pers', NULL, '2026-11-09 03:17:35'),
(279, 'TI 07.07', 'Siaran Pers', NULL, '2026-11-09 03:17:35'),
(280, 'TI 08.01', 'Dokumentasi/Liputan Kegiatan Kedinasan Menteri/wakil Menteri dalam Berbagai Media', 'a. film;b. foto;c. video grafis;d. narasi tunggal media massa elektronik;e. info grafis (poster, banner);f. surat penyerahan (bingkai foto);g. konten video revolusi media digital; danh. konten media sosial.', '2026-11-09 03:17:35'),
(281, 'TI 08.02', 'Dokumentasi/Liputan Kegiatan Kedinasan Pejabat Tinggi Madya ke bawah dalam Berbagai Media', NULL, '2026-11-09 03:17:35'),
(282, 'TI 08.03', 'Rekapitulasi Pemberitaan', NULL, '2026-11-09 03:17:35'),
(283, 'PK 01', 'Perumusan Kebijakan dan Standardisasi Pemasyarakatan', NULL, '2026-11-09 03:17:35'),
(284, 'PK 02.01', 'Registrasi Tahanan dan Anak', NULL, '2026-11-09 03:17:35'),
(285, 'PK 02.02', 'Registrasi Narapidana dan Anak Binaan', NULL, '2026-11-09 03:17:35'),
(286, 'PK 02.03', 'Registrasi Klien Pemasyarakatan', NULL, '2026-11-09 03:17:35'),
(287, 'PK 02.04', 'Registrasi Titipan', NULL, '2026-11-09 03:17:35'),
(288, 'PK 02.05', 'Administrasi Pelayanan Tahanan di luar Rumah Tahanan', NULL, '2026-11-09 03:17:35'),
(289, 'PK 02.06', 'Peminjaman/Bon Narapidana dan Anak Binaan', NULL, '2026-11-09 03:17:35'),
(290, 'PK 03.01', 'Admisi Orientasi', NULL, '2026-11-09 03:17:35'),
(291, 'PK 03.02', 'Asesmen dan Klasifikasi', NULL, '2026-11-09 03:17:35'),
(292, 'PK 04.01', 'Mutasi Tahanan dan Anak', NULL, '2026-11-09 03:17:35'),
(293, 'PK 04.02', 'Mutasi Narapidana dan Anak Binaan', NULL, '2026-11-09 03:17:35'),
(294, 'PK 04.03', 'Mutasi Klien Pemasyarakatan', NULL, '2026-11-09 03:17:35'),
(295, 'PK 05.01', 'Layanan Kepribadian', NULL, '2026-11-09 03:17:35'),
(296, 'PK 05.02', 'Layanan Kemandirian', NULL, '2026-11-09 03:17:35'),
(297, 'PK 05.03', 'Layanan Pelindungan Hukum Tahanan dan Anak', NULL, '2026-11-09 03:17:35'),
(298, 'PK 05.04', 'Pengeluaran Tahanan dan Anak', NULL, '2026-11-09 03:17:35'),
(299, 'PK 05.05', 'Pengeluaran Tahanan dan Anak', NULL, '2026-11-09 03:17:35'),
(300, 'PK 06.01', 'Pembinaan Kepribadian', NULL, '2026-11-09 03:17:35'),
(301, 'PK 06.02', 'Pembinaan Kemandirian', NULL, '2026-11-09 03:17:35'),
(302, 'PK 06.03', 'Asimilasi dan Integrasi Narapidana dan Anak Binaan', NULL, '2026-11-09 03:17:35'),
(303, 'PK 06.04', 'Pengeluaran Narapidana dan Anak Binaan', NULL, '2026-11-09 03:17:35'),
(304, 'PK 06.05', 'Pertimbangan Pemasyarakatan Pembinaan Narapidana dan Anak Binaan', NULL, '2026-11-09 03:17:35'),
(305, 'PK 07.01', 'Penelitian Kemasyarakatan', NULL, '2026-11-09 03:17:35'),
(306, 'PK 07.02', 'Pendampingan Klien Pemasyarakatan dan Upaya Keadilan Restoratif Pemasyarakatan', NULL, '2026-11-09 03:17:35'),
(307, 'PK 07.03', 'Pembimbingan Klien Pemasyarakatan', NULL, '2026-11-09 03:17:35'),
(308, 'PK 07.04', 'Pengawasan Klien Pemasyarakatan', NULL, '2026-11-09 03:17:35'),
(309, 'PK 07.05', 'Pertimbangan Pemasyarakatan Pembimbingan Klien Pemasyarakatan', NULL, '2026-11-09 03:17:35'),
(310, 'PK 08.01', 'Perawatan Kesehatan Dasar', NULL, '2026-11-09 03:17:35'),
(311, 'PK 08.02', 'Perawatan Kesehatan Lanjutan', NULL, '2026-11-09 03:17:35'),
(312, 'PK 08.03', 'Perawatan Kesehatan Khusus', NULL, '2026-11-09 03:17:35'),
(313, 'PK 08.04', 'Kebutuhan Dasar dan Kesehatan Lingkungan', NULL, '2026-11-09 03:17:35'),
(314, 'PK 09.01', 'Intelijen Pemasyarakatan', NULL, '2026-11-09 03:17:35'),
(315, 'PK 09.02', 'Pencegahan Gangguan Keamanan dan Pemeliharaan Keamanan', NULL, '2026-11-09 03:17:35'),
(316, 'PK 09.03', 'Penindakan dan Pemulihan', NULL, '2026-11-09 03:17:35'),
(317, 'PK 10.01', 'Pencegahan dan Pengendalian', NULL, '2026-11-09 03:17:35'),
(318, 'PK 10.02', 'Fasilitasi Advokasi dan Investigasi Internal', NULL, '2026-11-09 03:17:35'),
(319, 'PK 11.01', 'Pengelolaan Data Dan Informasi', 'a. statistik tahanan dan anak;b. statistik narapidana dan anak binaan;c. statistik klien pemasyarakatan; dand. statistik titipan.', '2026-11-09 03:17:35'),
(320, 'PK 11.02', 'Pengelolaan Data dan Informasi Narapidana Tindak Pidana yang Mengancam Keamanan Negara, Tahanan Politik, Perdagangan Manusia, Terorisme, Korupsi, Tindak Pidana Kejahatan Hak Asasi Manusia Berat, dan Tindak Pidana dengan Putusan Hukuman Mati', NULL, '2026-11-09 03:17:35');

-- --------------------------------------------------------

--
-- Table structure for table `nomor_urut`
--

CREATE TABLE `nomor_urut` (
  `id` int NOT NULL,
  `tipe` enum('masuk','keluar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` int NOT NULL DEFAULT '0',
  `bulan` tinyint NOT NULL,
  `tahun` smallint NOT NULL,
  `last_nomor` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id` int NOT NULL,
  `nomor_urut` int NOT NULL,
  `nomor_surat` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` int NOT NULL,
  `nama_pengguna` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_surat` date NOT NULL,
  `penerima` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perihal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi_ringkas` text COLLATE utf8mb4_unicode_ci,
  `lampiran` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `bulan` tinyint NOT NULL,
  `tahun` smallint NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id` int NOT NULL,
  `nomor_urut` int NOT NULL,
  `nomor_surat` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` int DEFAULT NULL,
  `tanggal_terima` date NOT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `nomor_surat_asal` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pengirim` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerima` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perihal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lampiran` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_scan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ocr_data` text COLLATE utf8mb4_unicode_ci,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `bulan` tinyint NOT NULL COMMENT '1-12',
  `tahun` smallint NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Operator Bapas',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users` (Akun dummy default; password: password123)
--

INSERT INTO `users` (`id`, `username`, `nama_lengkap`, `password`, `role`, `created_at`) VALUES
(1, 'usera', 'Petugas Admin', '$2y$10$rbBYRS3.86Vx2Dc04lySB.nVQvh8KfgIf.phUsjhrnQLSEtxBlBSu', 'Administrator', '2026-11-09 06:05:01'),
(2, 'userb', 'Petugas B', '$2y$10$rbBYRS3.86Vx2Dc04lySB.nVQvh8KfgIf.phUsjhrnQLSEtxBlBSu', 'Operator Bapas', '2026-11-09 06:05:01'),
(3, 'userc', 'Petugas C', '$2y$10$rbBYRS3.86Vx2Dc04lySB.nVQvh8KfgIf.phUsjhrnQLSEtxBlBSu', 'Operator Bapas', '2026-11-09 06:05:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori_surat`
--
ALTER TABLE `kategori_surat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `nomor_urut`
--
ALTER TABLE `nomor_urut`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_counter` (`tipe`,`kategori_id`,`bulan`,`tahun`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_surat` (`nomor_surat`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_surat` (`nomor_surat`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori_surat`
--
ALTER TABLE `kategori_surat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=326;

--
-- AUTO_INCREMENT for table `nomor_urut`
--
ALTER TABLE `nomor_urut`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD CONSTRAINT `surat_keluar_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_surat` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
