<?php

// Zona Waktu Resmi Indonesia Barat (WIB)
date_default_timezone_set('Asia/Jakarta');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'surat_db');

// ========================================================
// Informasi Instansi / Kop Surat Resmi (Teks Langsung)
// ========================================================
define('INSTANSI_INDUK_1',  'KEMENTERIAN IMIGRASI DAN PEMASYARAKATAN REPUBLIK INDONESIA');
define('INSTANSI_INDUK_2',  'DIREKTORAT JENDERAL PEMASYARAKATAN');
define('INSTANSI_KANWIL',   'KANTOR WILAYAH JAWA BARAT');
define('INSTANSI_NAMA',     'BALAI PEMASYARAKATAN CIREBON');
define('INSTANSI_UNIT',     'Cirebon');
define('INSTANSI_ALAMAT',   'Jalan Dr. Wahidin Sudirohusodo No. 54 Kota Cirebon 45122');
define('INSTANSI_TELP',     '(0231) 204701');
define('INSTANSI_EMAIL',    'bapascirebon@yahoo.com');
define('INSTANSI_WEBSITE',  '');
define('INSTANSI_KOTA',     'Cirebon');

// URL Logo Publik Kementerian Imigrasi dan Pemasyarakatan
define('INSTANSI_LOGO_URL', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/00/Logo_Kementrian_Imigrasi_dan_Pemasyarakatan_%282024%29.png/3840px-Logo_Kementrian_Imigrasi_dan_Pemasyarakatan_%282024%29.png?utm_source=id.wikipedia.org&utm_campaign=index&utm_content=thumbnail');

// Pejabat Penandatangan Default
define('INSTANSI_KEPALA_JABATAN', 'Kepala Balai Pemasyarakatan');
define('INSTANSI_KEPALA_UNIT',    'Cirebon');
define('INSTANSI_KEPALA_NAMA',    '..................................................');
define('INSTANSI_KEPALA_NIP',     'NIP. .................................................');
