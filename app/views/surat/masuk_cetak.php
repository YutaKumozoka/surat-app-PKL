<?php
$namaBulanIndo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$tglTerimaObj = !empty($surat['tanggal_terima']) ? strtotime($surat['tanggal_terima']) : null;
$tglTerimaFmt = $tglTerimaObj ? date('j', $tglTerimaObj) . ' ' . ($namaBulanIndo[(int)date('n', $tglTerimaObj)] ?? '') . ' ' . date('Y', $tglTerimaObj) : '-';

$tglSuratObj  = !empty($surat['tanggal_surat']) ? strtotime($surat['tanggal_surat']) : null;
$tglSuratFmt  = $tglSuratObj ? date('j', $tglSuratObj) . ' ' . ($namaBulanIndo[(int)date('n', $tglSuratObj)] ?? '') . ' ' . date('Y', $tglSuratObj) : '-';

$logoSrc = INSTANSI_LOGO_URL;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($surat['nomor_surat']) ?> - Cetak Lembar Disposisi</title>
  <style>
    /* =========================================================
       LEMBAR DISPOSISI NASKAH DINAS PEMERINTAH (F4 / FOLIO)
       ========================================================= */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Times New Roman", Times, serif;
      font-size: 11pt;
      line-height: 1.4;
      color: #000000;
      background: #e2e8f0;
      padding: 20px 0 40px;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    /* Floating Toolbar Screen Only */
    .screen-toolbar {
      width: 215mm;
      margin: 0 auto 15px auto;
      background: #1b2a47;
      color: #ffffff;
      padding: 12px 20px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      font-family: 'Segoe UI', Tahoma, sans-serif;
      font-size: 13px;
    }
    .screen-toolbar .btn-group {
      display: flex;
      gap: 10px;
    }
    .btn-action {
      background: #2563eb;
      color: #ffffff;
      border: none;
      padding: 8px 16px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      font-size: 13px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
    }
    .btn-action:hover {
      background: #1d4ed8;
    }
    .btn-back {
      background: #475569;
    }
    .btn-back:hover {
      background: #334155;
    }

    /* Kertas F4 / Folio */
    .sheet {
      width: 215mm;
      min-height: 330mm;
      margin: 0 auto;
      background: #ffffff;
      padding: 18mm 25mm 25mm 25mm;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      position: relative;
    }

    /* KOP SURAT TABEL */
    .kop-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2px;
    }
    .kop-logo-td {
      width: 85px;
      vertical-align: middle;
      text-align: center;
      padding-right: 10px;
    }
    .kop-logo-td img {
      width: 78px;
      height: 78px;
      object-fit: contain;
      display: block;
      margin: 0 auto;
    }
    .kop-text-td {
      vertical-align: middle;
      text-align: center;
      font-family: 'Times New Roman', Times, serif;
    }
    .kop-line-induk {
      font-size: 11pt;
      font-weight: normal;
      text-transform: uppercase;
      line-height: 1.25;
      letter-spacing: 0.2px;
    }
    .kop-line-kanwil {
      font-size: 11pt;
      font-weight: normal;
      text-transform: uppercase;
      line-height: 1.25;
    }
    .kop-line-nama {
      font-size: 11pt;
      font-weight: bold;
      text-transform: uppercase;
      line-height: 1.25;
      margin-top: 1px;
    }
    .kop-line-alamat {
      font-size: 10pt;
      line-height: 1.3;
      margin-top: 3px;
      font-weight: normal;
    }

    /* Garis Ganda Kop Surat */
    .kop-separator {
      border-top: 2.5px solid #000000;
      border-bottom: 1px solid #000000;
      height: 3px;
      margin-top: 6px;
      margin-bottom: 16px;
    }

    /* Judul Dokumen */
    .doc-title-wrap {
      text-align: center;
      margin-bottom: 16px;
    }
    .doc-title {
      font-size: 13pt;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
      text-decoration: underline;
    }
    .doc-subtitle {
      font-size: 10.5pt;
      margin-top: 3px;
    }

    /* Tabel Formulir Disposisi Bergaris Tegas */
    .disposisi-table {
      width: 100%;
      border-collapse: collapse;
      border: 1.5px solid #000000;
      font-size: 10.5pt;
    }
    .disposisi-table td, .disposisi-table th {
      border: 1px solid #000000;
      padding: 6px 10px;
      vertical-align: top;
    }
    .disposisi-table th {
      background: #f1f5f9;
      text-align: left;
      font-weight: 600;
    }

    /* Checkbox list */
    .check-list {
      list-style: none;
      padding-left: 0;
      margin: 0;
    }
    .check-list li {
      margin-bottom: 5px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .check-box {
      display: inline-block;
      width: 13px;
      height: 13px;
      border: 1.2px solid #000000;
      flex-shrink: 0;
    }

    /* Area Catatan */
    .catatan-box {
      min-height: 100px;
      padding: 6px;
    }

    /* Area TTD Pimpinan */
    .ttd-box {
      text-align: center;
      padding-top: 10px;
      padding-bottom: 8px;
    }

    /* Cetak Print Setup */
    @page {
      size: 215mm 330mm;
      margin: 0; /* Menghilangkan otomatis header & footer browser seperti tanggal / jam / URL */
    }

    @media print {
      body {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
      }
      .screen-toolbar {
        display: none !important;
      }
      .sheet {
        width: 100% !important;
        min-height: auto !important;
        margin: 0 !important;
        padding: 15mm 20mm 15mm 20mm !important;
        box-shadow: none !important;
      }
    }
  </style>
</head>
<body>

  <!-- Floating bar for Screen (Hidden on Print) -->
  <div class="screen-toolbar">
    <div>
      <strong>📄 Pratinjau Lembar Disposisi Surat Masuk (F4 / Folio)</strong>
      <span style="opacity:0.8; margin-left: 8px;">Font: Times New Roman</span>
    </div>
    <div class="btn-group">
      <button onclick="window.print()" class="btn-action">
        🖨️ Cetak / Simpan PDF
      </button>
      <a href="<?= BASE_URL ?>/suratmasuk/detail/<?= $surat['id'] ?>" class="btn-action btn-back">
        ← Kembali
      </a>
    </div>
  </div>

  <!-- A4 Paper Document -->
  <div class="sheet">
    
    <!-- KOP SURAT (TABEL PRESISI) -->
    <table class="kop-table">
      <tr>
        <td class="kop-logo-td">
          <img src="<?= $logoSrc ?>" alt="Logo Instansi">
        </td>
        <td class="kop-text-td">
          <div class="kop-line-induk"><?= INSTANSI_INDUK_1 ?></div>
          <div class="kop-line-induk"><?= INSTANSI_INDUK_2 ?></div>
          <div class="kop-line-kanwil"><?= INSTANSI_KANWIL ?></div>
          <div class="kop-line-nama"><?= INSTANSI_NAMA ?></div>
          <div class="kop-line-alamat"><?= INSTANSI_ALAMAT ?> Telepon/Faksimile : <?= INSTANSI_TELP ?> Pos-el : <?= INSTANSI_EMAIL ?></div>
        </td>
      </tr>
    </table>

    <!-- GARIS PEMBATAS KOP GANDA -->
    <div class="kop-separator"></div>

    <!-- JUDUL NASKAH DINAS -->
    <div class="doc-title-wrap">
      <div class="doc-title">LEMBAR DISPOSISI SURAT MASUK</div>
      <div class="doc-subtitle">No. Agenda Bapas : <strong><?= htmlspecialchars((string)($surat['nomor_urut'] ?? 1)) ?></strong></div>
    </div>

    <!-- TABEL UTAMA DISPOSISI RESMI -->
    <table class="disposisi-table">
      <tr>
        <td style="width: 50%;">
          <strong>Surat Dari:</strong><br>
          <span style="font-size: 11pt;"><?= htmlspecialchars($surat['pengirim']) ?></span>
        </td>
        <td style="width: 50%;">
          <strong>Diterima Tanggal:</strong> <?= $tglTerimaFmt ?><br>
          <strong>Penerima (Petugas):</strong> <?= htmlspecialchars($surat['penerima'] ?: '-') ?>
        </td>
      </tr>
      <tr>
        <td>
          <strong>Nomor Surat Asal:</strong><br>
          <?= !empty($surat['nomor_surat_asal']) ? htmlspecialchars($surat['nomor_surat_asal']) : '-' ?>
        </td>
        <td>
          <strong>Tanggal Surat Asal:</strong> <?= $tglSuratFmt ?><br>
          <strong>Lampiran:</strong> <?= !empty($surat['lampiran']) ? htmlspecialchars($surat['lampiran']) : '-' ?>
        </td>
      </tr>
      <tr>
        <td colspan="2">
          <strong>Perihal / Isi Ringkas:</strong><br>
          <p style="margin-top: 3px; font-size: 11pt; font-weight: 500;"><?= htmlspecialchars($surat['perihal']) ?></p>
          <?php if (!empty($surat['keterangan'])): ?>
            <div style="margin-top: 6px; font-size: 10pt; color: #333333; background: #fcfcfc; padding: 4px 8px; border-left: 2px solid #64748b;">
              <em>Catatan Pengadministrasi:</em> <?= nl2br(htmlspecialchars($surat['keterangan'])) ?>
            </div>
          <?php endif; ?>
        </td>
      </tr>
      <tr>
        <!-- Kolom Diteruskan Kepada -->
        <td style="width: 50%; vertical-align: top;">
          <strong>DITERUSKAN KEPADA:</strong>
          <ul class="check-list" style="margin-top: 8px;">
            <li><span class="check-box"></span> Kasubsi Bimbingan Klien Dewasa (BKD)</li>
            <li><span class="check-box"></span> Kasubsi Bimbingan Klien Anak (BKA)</li>
            <li><span class="check-box"></span> Kasubsi Pengelolaan</li>
            <li><span class="check-box"></span> Pembimbing Kemasyarakatan (PK)</li>
            <li><span class="check-box"></span> Pengelola Kepegawaian / Keuangan</li>
            <li><span class="check-box"></span> ...................................................................</li>
          </ul>
        </td>
        <!-- Kolom Petunjuk / Disposisi -->
        <td style="width: 50%; vertical-align: top;">
          <strong>DISPOSISI / PETUNJUK:</strong>
          <ul class="check-list" style="margin-top: 8px;">
            <li><span class="check-box"></span> Tindak lanjuti / Selesaikan</li>
            <li><span class="check-box"></span> Pelajari / Buat telaahan pertimbangan</li>
            <li><span class="check-box"></span> Koordinasikan / Konfirmasikan</li>
            <li><span class="check-box"></span> Hadiri / Wakili</li>
            <li><span class="check-box"></span> Untuk diketahui / Monitor perkembangan</li>
            <li><span class="check-box"></span> Simpan / Arsipkan (File)</li>
          </ul>
        </td>
      </tr>
      <tr>
        <!-- Catatan Arahan Pimpinan & TTD -->
        <td colspan="2" style="padding: 10px;">
          <strong>CATATAN / ARAHAN KHUSUS PIMPINAN:</strong>
          <div class="catatan-box" style="margin-top: 6px;"></div>
          
          <table style="width: 100%; border: none; margin-top: 15px;">
            <tr style="border: none;">
              <td style="border: none; width: 50%; vertical-align: bottom; font-size: 9.5pt; color: #555;">
                <em>Dicatat dalam Buku Registrasi Surat Masuk Bapas Cirebon</em>
              </td>
              <td style="border: none; width: 50%; text-align: center; vertical-align: top;">
                <div>Cirebon, ............................................</div>
                <div style="font-weight: 500; margin-top: 2px;"><?= INSTANSI_KEPALA_JABATAN ?></div>
                <div><?= INSTANSI_KEPALA_UNIT ?>,</div>
                <div style="margin-top: 55px; font-weight: bold; text-decoration: underline;"><?= INSTANSI_KEPALA_NAMA ?></div>
                <div style="font-size: 9.5pt;"><?= INSTANSI_KEPALA_NIP ?></div>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

  </div>

</body>
</html>
