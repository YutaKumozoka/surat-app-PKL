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

// Base64 logo / kop
$kopBase64 = '';
$kopPath = ROOT_PATH . '/public/img/kop_surat.png';
if (file_exists($kopPath)) {
    $kopData = file_get_contents($kopPath);
    $kopBase64 = 'data:image/png;base64,' . base64_encode($kopData);
}
?>
<html xmlns:o='urn:schemas-microsoft-com:office:office'
      xmlns:w='urn:schemas-microsoft-com:office:word'
      xmlns='http://www.w3.org/TR/REC-html40'>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($surat['nomor_surat']) ?></title>
  <!--[if gte mso 9]>
  <xml>
    <w:WordDocument>
      <w:View>Print</w:View>
      <w:Zoom>100</w:Zoom>
      <w:DoNotOptimizeForBrowser/>
    </w:WordDocument>
  </xml>
  <![endif]-->
  <style>
    @page Section1 {
      size: 609.4pt 935.4pt; /* Ukuran F4 / Folio (21.5 x 33 cm) */
      margin: 45pt 55pt 50pt 55pt;
      mso-header-margin: 35.4pt;
      mso-footer-margin: 35.4pt;
      mso-paper-source: 0;
    }
    div.Section1 {
      page: Section1;
    }
    body {
      font-family: "Bookman Old Style", "Times New Roman", serif;
      font-size: 12pt;
      line-height: 1.4;
      color: #000000;
    }
    table {
      border-collapse: collapse;
      mso-table-lspace: 0pt;
      mso-table-rspace: 0pt;
    }
    .kop-img {
      width: 100%;
      max-height: 120px;
    }
    .kop-double-line {
      border-top: 2.5pt solid #000000;
      border-bottom: 1pt solid #000000;
      height: 4pt;
      margin-top: 5pt;
      margin-bottom: 16pt;
    }
    .meta-table {
      width: 100%;
      margin-bottom: 15pt;
      font-size: 11pt;
    }
    .meta-table td {
      padding: 1.5pt 0;
      vertical-align: top;
    }
    .tujuan-box {
      margin-top: 10pt;
      margin-bottom: 18pt;
      font-size: 11pt;
      line-height: 1.35;
    }
    .isi-box {
      font-size: 11pt;
      line-height: 1.55;
      text-align: justify;
      margin-bottom: 22pt;
    }
    .isi-box p {
      margin-bottom: 10pt;
      text-indent: 30pt;
    }
    .isi-box p.no-indent {
      text-indent: 0pt;
    }
    .ttd-table {
      width: 100%;
      margin-top: 25pt;
      font-size: 11pt;
    }
  </style>
</head>
<body>
<div class="Section1">

  <!-- KOP SURAT (LOGO & TEKS LANGSUNG) -->
  <table style="width: 100%; border-collapse: collapse; margin-bottom: 2pt;">
    <tr>
      <td style="width: 65pt; vertical-align: middle; text-align: center;">
        <img src="<?= (file_exists(ROOT_PATH . '/public/img/logo.png')) ? BASE_URL . '/img/logo.png' : INSTANSI_LOGO_URL ?>" width="62" height="62" style="width: 62pt; height: 62pt;" alt="Logo Instansi">
      </td>
      <td style="text-align: center; vertical-align: middle; padding-left: 6pt;">
        <div style="font-size: 11pt; font-weight: normal; text-transform: uppercase; line-height: 1.25;"><?= INSTANSI_INDUK_1 ?></div>
        <div style="font-size: 11pt; font-weight: normal; text-transform: uppercase; line-height: 1.25;"><?= INSTANSI_INDUK_2 ?></div>
        <div style="font-size: 11pt; font-weight: normal; text-transform: uppercase; line-height: 1.25;"><?= INSTANSI_KANWIL ?></div>
        <div style="font-size: 11pt; font-weight: bold; text-transform: uppercase; line-height: 1.25; margin-top: 1pt;"><?= INSTANSI_NAMA ?></div>
        <div style="font-size: 9.5pt; line-height: 1.3; margin-top: 2pt;"><?= INSTANSI_ALAMAT ?> Telepon/Faksimile : <?= INSTANSI_TELP ?> Pos-el : <?= INSTANSI_EMAIL ?></div>
      </td>
    </tr>
  </table>

  <!-- GARIS GANDA KOP SURAT (KOMPATIBEL MICROSOFT WORD & LIBREOFFICE) -->
  <table style="width: 100%; border-collapse: collapse; margin-top: 3pt; margin-bottom: 14pt;">
    <tr>
      <td style="border-bottom: 3.0pt double #000000; mso-border-bottom-alt: double windowtext 2.25pt; font-size: 1pt; line-height: 1pt; height: 1pt; padding: 0;">&nbsp;</td>
    </tr>
  </table>

  <!-- METADATA & TANGGAL -->
  <table class="meta-table">
    <tr>
      <td style="width: 80pt;">Nomor</td>
      <td style="width: 12pt; text-align: center;">:</td>
      <td style="width: 250pt; font-weight: bold;"><?= htmlspecialchars($surat['nomor_surat']) ?></td>
      <td style="text-align: right;"><?= $tanggalFormatted ?></td>
    </tr>
    <tr>
      <td>Sifat</td>
      <td style="text-align: center;">:</td>
      <td>Biasa</td>
      <td></td>
    </tr>
    <tr>
      <td>Lampiran</td>
      <td style="text-align: center;">:</td>
      <td><?= !empty($surat['lampiran']) ? htmlspecialchars($surat['lampiran']) : '-' ?></td>
      <td></td>
    </tr>
    <tr>
      <td>Hal</td>
      <td style="text-align: center;">:</td>
      <td><?= htmlspecialchars(!empty($surat['perihal']) ? $surat['perihal'] : (!empty($surat['nama_kategori']) ? $surat['nama_kategori'] : '-')) ?></td>
      <td></td>
    </tr>
  </table>

  <!-- TUJUAN -->
  <div class="tujuan-box">
    <div>Yth. &nbsp;<?= htmlspecialchars($surat['penerima']) ?></div>
    <div style="margin-left: 28pt; margin-top: 2pt;">di -</div>
    <div style="margin-left: 45pt;">Tempat</div>
  </div>

  <!-- ISI NASKAH -->
  <div class="isi-box">
    <p class="no-indent">Dengan hormat,</p>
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
    <p>Demikian disampaikan, atas perhatian dan kerja sama Saudara diucapkan terima kasih.</p>
  </div>

  <!-- TANDA TANGAN -->
  <table class="ttd-table">
    <tr>
      <td style="width: 55%;"></td>
      <td style="width: 45%;">
        <div><?= INSTANSI_KEPALA_JABATAN ?></div>
        <div><?= INSTANSI_KEPALA_UNIT ?>,</div>
        <div style="height: 60pt;">&nbsp;</div>
        <div style="font-weight: bold; text-decoration: underline;"><?= INSTANSI_KEPALA_NAMA ?></div>
        <div style="font-size: 10pt; margin-top: 2pt;"><?= INSTANSI_KEPALA_NIP ?></div>
      </td>
    </tr>
  </table>

</div>
</body>
</html>
