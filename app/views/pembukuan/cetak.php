<?php
$namaBulanIndo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$tglNow = date('j') . ' ' . ($namaBulanIndo[(int)date('n')] ?? '') . ' ' . date('Y');
$logoSrc = INSTANSI_LOGO_URL;

$filterInfo = [];
if (!empty($selectedKategori)) {
    $filterInfo[] = "Klasifikasi: [" . htmlspecialchars($selectedKategori['kode']) . "] " . htmlspecialchars($selectedKategori['nama']);
}
if (!empty($filter['tipe'])) {
    $filterInfo[] = "Jenis: " . ($filter['tipe'] === 'masuk' ? 'Surat Masuk' : 'Surat Keluar');
}
if (!empty($filter['bulan'])) {
    $filterInfo[] = "Bulan: " . ($namaBulanIndo[(int)$filter['bulan']] ?? '');
}
if (!empty($filter['tahun'])) {
    $filterInfo[] = "Tahun: " . $filter['tahun'];
}
if (!empty($filter['q'])) {
    $filterInfo[] = "Kata Kunci: \"" . htmlspecialchars($filter['q']) . "\"";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Buku Agenda Persuratan – <?= INSTANSI_NAMA ?></title>
  <style>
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
      background: #f1f5f9;
      padding: 20px 0 40px;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    .screen-toolbar {
      width: 297mm;
      max-width: 95%;
      margin: 0 auto 15px auto;
      background: #0b1329;
      color: #ffffff;
      padding: 12px 20px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    .btn-action {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 6px;
      font-weight: 600;
      font-size: 13px;
      text-decoration: none;
      border: none;
      cursor: pointer;
      color: #ffffff;
      background: #2563eb;
    }
    .btn-action:hover { background: #1d4ed8; }
    .btn-close { background: #475569; }
    .btn-close:hover { background: #334155; }

    .print-sheet {
      width: 297mm;
      min-height: 210mm;
      max-width: 95%;
      margin: 0 auto;
      background: #ffffff;
      padding: 15mm 20mm;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .kop-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2px;
    }
    .kop-table td {
      vertical-align: middle;
      text-align: center;
    }
    .kop-logo {
      width: 75px;
      height: 75px;
      object-fit: contain;
    }
    .kop-title-1 { font-size: 11pt; text-transform: uppercase; }
    .kop-title-2 { font-size: 11pt; text-transform: uppercase; }
    .kop-title-3 { font-size: 11pt; text-transform: uppercase; }
    .kop-title-instansi { font-size: 12pt; font-weight: bold; text-transform: uppercase; margin-top: 1px; }
    .kop-contact { font-size: 9.5pt; margin-top: 3px; }

    .kop-divider {
      border-top: 2.5px solid #000;
      border-bottom: 1px solid #000;
      height: 4px;
      margin-top: 6px;
      margin-bottom: 14px;
    }

    .doc-title {
      text-align: center;
      margin-bottom: 14px;
    }
    .doc-title h2 {
      font-size: 13pt;
      font-weight: bold;
      text-decoration: underline;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .doc-title p {
      font-size: 10pt;
      margin-top: 3px;
      color: #333333;
    }

    .agenda-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
      font-size: 10pt;
    }
    .agenda-table th, .agenda-table td {
      border: 1px solid #000;
      padding: 6px 8px;
    }
    .agenda-table th {
      background: #f1f5f9;
      text-align: center;
      font-weight: bold;
    }

    .badge-print {
      display: inline-block;
      padding: 1px 5px;
      border-radius: 3px;
      font-size: 8.5pt;
      font-weight: bold;
      border: 1px solid #000;
    }

    .summary-box {
      margin-top: 10px;
      font-size: 10pt;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }

    .ttd-box {
      width: 220px;
      text-align: center;
      font-size: 10pt;
      margin-left: auto;
    }

    @media print {
      body {
        background: #ffffff;
        padding: 0;
      }
      .screen-toolbar { display: none !important; }
      .print-sheet {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 10mm 15mm;
        box-shadow: none;
      }
      @page {
        size:F4 landscape;
        margin: 10mm;
      }
    }
  </style>
</head>
<body>

  <!-- Floating Screen Toolbar -->
  <div class="screen-toolbar">
    <div>
      <strong>Mode Cetak Buku Agenda & Pembukuan</strong>
      <span style="opacity:0.75; font-size:12px; margin-left:10px;">(Format Rekapitulasi Dinas Landscape)</span>
    </div>
    <div style="display:flex; gap:10px;">
      <button type="button" class="btn-action" onclick="window.print()">
        🖨️ Cetak Dokumen / Simpan PDF
      </button>
      <button type="button" class="btn-action btn-close" onclick="window.close()">
        ✕ Tutup
      </button>
    </div>
  </div>

  <div class="print-sheet">
    
    <!-- KOP RESMI -->
    <table class="kop-table">
      <tr>
        <td style="width: 80px; text-align: center; padding-right: 10px;">
          <img src="<?= $logoSrc ?>" alt="Logo Instansi" class="kop-logo">
        </td>
        <td style="text-align: center;">
          <div class="kop-title-1"><?= INSTANSI_INDUK_1 ?></div>
          <div class="kop-title-2"><?= INSTANSI_INDUK_2 ?></div>
          <div class="kop-title-3"><?= INSTANSI_KANWIL ?></div>
          <div class="kop-title-instansi"><?= INSTANSI_NAMA ?></div>
          <div class="kop-contact"><?= INSTANSI_ALAMAT ?> Telp: <?= INSTANSI_TELP ?> Pos-el: <?= INSTANSI_EMAIL ?></div>
        </td>
      </tr>
    </table>

    <div class="kop-divider"></div>

    <!-- JUDUL LAPORAN -->
    <div class="doc-title">
      <h2>BUKU AGENDA & REKAPITULASI PERSURATAN</h2>
      <p>
        <?= !empty($filterInfo) ? implode(' &bull; ', $filterInfo) : 'Rekapitulasi Seluruh Naskah Masuk & Keluar Dinas' ?>
      </p>
    </div>

    <!-- TABEL AGENDA -->
    <table class="agenda-table">
      <thead>
        <tr>
          <th style="width: 30px;">No</th>
          <th style="width: 65px;">Jenis</th>
          <th style="width: 170px;">Nomor Register Resmi</th>
          <th style="width: 75px;">Kode</th>
          <th style="width: 75px;">Tanggal</th>
          <th style="width: 160px;">Pihak Terkait</th>
          <th style="width: 90px;">Pengguna</th>
          <th>Perihal / Keperluan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr>
            <td colspan="8" style="text-align: center; padding: 20px; font-style: italic;">
              Tidak ada data transaksi persuratan yang tercatat pada filter ini.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($items as $idx => $r): ?>
          <tr>
            <td style="text-align: center;"><?= $idx + 1 ?></td>
            <td style="text-align: center;">
              <span class="badge-print">
                <?= $r['tipe'] === 'masuk' ? 'SM (Masuk)' : 'SK (Keluar)' ?>
              </span>
            </td>
            <td style="font-family:monospace; font-weight:bold;"><?= htmlspecialchars($r['nomor_surat']) ?></td>
            <td style="text-align: center; font-weight: bold;"><?= htmlspecialchars($r['kode_kategori']) ?></td>
            <td style="text-align: center; white-space: nowrap;"><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
            <td><?= htmlspecialchars($r['pihak_terkait']) ?></td>
            <td style="text-align: center;"><?= htmlspecialchars($r['nama_pengguna']) ?></td>
            <td><?= htmlspecialchars($r['perihal']) ?></td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <!-- RINGKASAN & TANDA TANGAN -->
    <div class="summary-box">
      <div>
        <p><strong>Total Naskah Terbuku:</strong> <?= $stats['total'] ?> Berkas</p>
        <p>&bull; Surat Masuk: <?= $stats['masuk'] ?> &nbsp;|&nbsp; &bull; Surat Keluar: <?= $stats['keluar'] ?></p>
        <p style="font-size: 8.5pt; color: #666; margin-top: 4px;">Dicetak melalui Sistem Persuratan Digital pada: <?= date('d/m/Y H:i') ?> WIB</p>
      </div>

      <div class="ttd-box">
        <p>Cirebon, <?= $tglNow ?></p>
        <p>Pengelola Administrasi Persuratan,</p>
        <div style="height: 55px;"></div>
        <p style="font-weight: bold; text-decoration: underline;">
          <?= !empty($_SESSION['user']['nama_lengkap']) ? htmlspecialchars($_SESSION['user']['nama_lengkap']) : 'Petugas Arsip' ?>
        </p>
        <p style="font-size: 9.5pt;"><?= !empty($_SESSION['user']['role']) ? htmlspecialchars($_SESSION['user']['role']) : 'Operator Bapas' ?></p>
      </div>
    </div>

  </div>

</body>
</html>
