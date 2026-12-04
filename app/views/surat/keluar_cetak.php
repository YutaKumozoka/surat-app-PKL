<?php
$namaBulanIndo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$tglObj  = strtotime($surat['tanggal_surat']);
$tglHari = date('j', $tglObj);
$tglBln  = $namaBulanIndo[(int)date('n', $tglObj)] ?? date('F', $tglObj);
$tglThn  = date('Y', $tglObj);
$tanggalFormatted = $tglHari . ' ' . $tglBln . ' ' . $tglThn;

$logoSrc = INSTANSI_LOGO_URL;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($surat['nomor_surat']) ?> - Cetak Surat</title>
  <style>
    /* =========================================================
       SURAT RESMI DINAS / NASKAH DINAS PEMERINTAH (F4 / FOLIO)
       ========================================================= */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Times New Roman", Times, serif;
      font-size: 11pt;
      line-height: 1.45;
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

    /* Kertas Surat F4 / Folio */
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
      margin-bottom: 18px;
    }

    /* Section Metadata & Tanggal */
    .meta-table-wrap {
      width: 100%;
      margin-bottom: 16px;
    }
    .meta-table {
      width: 100%;
      border-collapse: collapse;
      font-family: 'Times New Roman', Times, serif;
      font-size: 11pt;
    }
    .meta-table td {
      vertical-align: top;
      padding: 1.5px 0;
    }
    .meta-label {
      width: 80px;
    }
    .meta-colon {
      width: 15px;
      text-align: center;
    }
    .meta-value {
    }
    .meta-date {
      text-align: right;
      vertical-align: top;
      white-space: nowrap;
    }

    /* Penerima / Tujuan */
    .tujuan-section {
      margin-top: 14px;
      margin-bottom: 20px;
      font-family: 'Times New Roman', Times, serif;
      font-size: 11pt;
      line-height: 1.4;
    }
    .tujuan-yth {
      margin-bottom: 2px;
    }
    .tujuan-nama {
      padding-left: 32px;
    }
    .tujuan-di {
      margin-top: 2px;
      padding-left: 32px;
    }
    .tujuan-tempat {
      padding-left: 56px;
    }

    /* Badan Surat */
    .isi-surat {
      font-family: 'Times New Roman', Times, serif;
      font-size: 11pt;
      text-align: justify;
      line-height: 1.55;
    }
    .isi-surat p {
      margin-bottom: 12px;
      text-indent: 38px;
    }
    .isi-surat .no-indent {
      text-indent: 0;
    }

    /* Tanda Tangan */
    .ttd-container {
      width: 100%;
      margin-top: 30px;
      display: flex;
      justify-content: flex-end;
      font-family: 'Times New Roman', Times, serif;
    }
    .ttd-box {
      width: 280px;
      text-align: left;
      font-size: 11pt;
      line-height: 1.35;
    }
    .ttd-space {
      height: 70px;
    }
    .ttd-nama {
      font-weight: bold;
      text-decoration: underline;
    }
    .ttd-nip {
      margin-top: 2px;
    }

    /* =========================================================
       PRINT RULES (Halaman Cetak / Save as PDF)
       ========================================================= */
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
      <strong>📄 Pratinjau Surat Resmi (F4 / Folio)</strong>
      <span style="opacity:0.8; margin-left: 8px;">Font: Times New Roman</span>
    </div>
    <div class="btn-group">
      <a href="<?= BASE_URL ?>/suratkeluar/docx/<?= $surat['id'] ?>" class="btn-action" style="background:#16a34a;">
        📥 Unduh Word (.docx)
      </a>
      <button onclick="window.print()" class="btn-action">
        🖨️ Cetak / Simpan PDF
      </button>
      <a href="<?= BASE_URL ?>/suratkeluar/detail/<?= $surat['id'] ?>" class="btn-action btn-back">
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

    <!-- METADATA SURAT & TANGGAL -->
    <div class="meta-table-wrap">
      <table class="meta-table">
        <tr>
          <td class="meta-label">Nomor</td>
          <td class="meta-colon">:</td>
          <td class="meta-value"><strong><?= htmlspecialchars($surat['nomor_surat']) ?></strong></td>
          <td class="meta-date"><?= $tanggalFormatted ?></td>
        </tr>
        <tr>
          <td class="meta-label">Sifat</td>
          <td class="meta-colon">:</td>
          <td class="meta-value">Biasa</td>
          <td></td>
        </tr>
        <tr>
          <td class="meta-label">Lampiran</td>
          <td class="meta-colon">:</td>
          <td class="meta-value"><?= !empty($surat['lampiran']) ? htmlspecialchars($surat['lampiran']) : '-' ?></td>
          <td></td>
        </tr>
        <tr>
          <td class="meta-label">Hal</td>
          <td class="meta-colon">:</td>
          <td class="meta-value"><?= htmlspecialchars(!empty($surat['perihal']) ? $surat['perihal'] : (!empty($surat['nama_kategori']) ? $surat['nama_kategori'] : '-')) ?></td>
          <td></td>
        </tr>
      </table>
    </div>

    <!-- TUJUAN SURAT -->
    <div class="tujuan-section">
      <p class="tujuan-yth">Yth. &nbsp;<?= htmlspecialchars($surat['penerima'] ?: 'Pimpinan / Kepala Instansi') ?></p>
      <p class="tujuan-di">di -</p>
      <p class="tujuan-tempat">Tempat</p>
    </div>

    <!-- ISI / BADAN SURAT -->
    <div class="isi-surat">
      <p class="no-indent" style="margin-bottom: 12px;">Dengan hormat,</p>
      
      <?php 
        $isiRingkas = trim(!empty($surat['isi_ringkas']) ? $surat['isi_ringkas'] : ($surat['perihal'] ?? ''));
        $paragrafs  = explode("\n", $isiRingkas);
        if (count($paragrafs) > 1):
          foreach ($paragrafs as $par):
            $parClean = trim($par);
            if (!empty($parClean)):
      ?>
        <p><?= htmlspecialchars($parClean) ?></p>
      <?php 
            endif;
          endforeach; 
        else: 
          if (stripos($isiRingkas, 'sehubungan') === 0 || stripos($isiRingkas, 'dengan ini') === 0):
      ?>
        <p><?= htmlspecialchars($isiRingkas) ?></p>
      <?php else: ?>
        <p>
          Sehubungan dengan <?= htmlspecialchars($isiRingkas) ?>, bersama ini kami sampaikan surat resmi untuk dapat dipergunakan sebagaimana mestinya.
        </p>
      <?php 
          endif;
        endif; 
      ?>

      <p>
        Demikian disampaikan, atas perhatian dan kerja sama Saudara diucapkan terima kasih.
      </p>
    </div>

    <!-- BLOK TANDA TANGAN -->
    <div class="ttd-container">
      <div class="ttd-box">
        <p><?= INSTANSI_KEPALA_JABATAN ?></p>
        <p><?= INSTANSI_KEPALA_UNIT ?>,</p>
        <div class="ttd-space"></div>
        <p class="ttd-nama"><?= INSTANSI_KEPALA_NAMA ?></p>
        <p class="ttd-nip"><?= INSTANSI_KEPALA_NIP ?></p>
      </div>
    </div>

  </div>

</body>
</html>
