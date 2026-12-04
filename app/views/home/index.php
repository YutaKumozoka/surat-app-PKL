  <?php
$namaBulan = [
    1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
    5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
    9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
];
$bulanNow = (int)date('n');
$tglNow   = date('d');
$tahunNow = date('Y');

$totalSurat = $totalMasuk + $totalKeluar;
$pctMasuk  = $totalSurat > 0 ? round(($totalMasuk / $totalSurat) * 100) : 50;
$pctKeluar = $totalSurat > 0 ? (100 - $pctMasuk) : 50;

$romawiMap = [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII'];
$romawiNow = $romawiMap[$bulan] ?? 'XI';
?>

<!-- Header Bar: Ringkas & Langsung ke Aksi -->
<div class="dash-top-bar">
  <div class="dash-top-left">
    <h1 class="dash-heading">
      <span>Dashboard Persuratan</span>
      <span class="badge badge-primary" style="font-size:11.5px; font-weight:700;">Bapas Cirebon</span>
    </h1>
    <p class="dash-subheading">Ringkasan operasional dan penomoran naskah dinas bulan <?= $namaBulan[$bulan] ?> <?= $tahun ?></p>
  </div>

  <div class="dash-top-right">
    <div class="dash-date-pill">
      <?= Icon::get('calendar', 'text-primary', 15) ?>
      <span><?= $tglNow ?> <?= $namaBulan[$bulanNow] ?> <?= $tahunNow ?></span>
    </div>
    <a href="<?= BASE_URL ?>/suratmasuk/create" class="btn btn-primary">
      <?= Icon::get('plus', '', 15) ?>
      <span>Catat Surat Masuk</span>
    </a>
    <a href="<?= BASE_URL ?>/suratkeluar/create" class="btn btn-success">
      <?= Icon::get('send', '', 15) ?>
      <span>Terbitkan Surat Keluar</span>
    </a>
  </div>
</div>

<!-- 4 Kartu Metrik Visual -->
<div class="stats-grid">

  <!-- 1. Surat Masuk -->
  <div class="stat-card accent-masuk">
    <div class="stat-top-row">
      <div class="stat-icon-wrap color-masuk">
        <?= Icon::get('inbox', '', 22) ?>
      </div>
      <span class="badge badge-primary">Bulan Ini</span>
    </div>
    <div class="stat-counter-wrap">
      <div class="stat-num"><?= $totalMasuk ?></div>
      <div class="stat-label">Surat Masuk Tercatat</div>
    </div>
    <div class="stat-footer">
      <span style="color:var(--text-muted); font-weight:600;">Buku Agenda</span>
      <a href="<?= BASE_URL ?>/suratmasuk" class="stat-cta">
        <span>Buka Arsip</span>
        <?= Icon::get('arrow-right', '', 13) ?>
      </a>
    </div>
  </div>

  <!-- 2. Surat Keluar -->
  <div class="stat-card accent-keluar">
    <div class="stat-top-row">
      <div class="stat-icon-wrap color-keluar">
        <?= Icon::get('send', '', 22) ?>
      </div>
      <span class="badge badge-success">Bulan Ini</span>
    </div>
    <div class="stat-counter-wrap">
      <div class="stat-num"><?= $totalKeluar ?></div>
      <div class="stat-label">Surat Keluar Diterbitkan</div>
    </div>
    <div class="stat-footer">
      <span style="color:var(--text-muted); font-weight:600;">Naskah Dinas</span>
      <a href="<?= BASE_URL ?>/suratkeluar" class="stat-cta" style="color:var(--success);">
        <span>Buka Arsip</span>
        <?= Icon::get('arrow-right', '', 13) ?>
      </a>
    </div>
  </div>

  <!-- 3. Rasio Visual Meter -->
  <div class="stat-card accent-rasio">
    <div class="stat-top-row">
      <div class="stat-icon-wrap color-rasio">
        <?= Icon::get('layers', '', 22) ?>
      </div>
      <span class="badge badge-warning">Rasio</span>
    </div>
    <div class="stat-counter-wrap">
      <div class="stat-num"><?= $totalSurat ?></div>
      <div class="stat-label">Total Naskah Bulan Ini</div>
    </div>
    <div>
      <div class="stat-ratio-meter">
        <div class="meter-bar-masuk" style="width: <?= $totalSurat > 0 ? $pctMasuk : 50 ?>%;" title="Masuk: <?= $totalMasuk ?>"></div>
        <div class="meter-bar-keluar" style="width: <?= $totalSurat > 0 ? $pctKeluar : 50 ?>%;" title="Keluar: <?= $totalKeluar ?>"></div>
      </div>
      <div class="meter-legend">
        <span>● Masuk: <?= $totalMasuk ?> (<?= $totalSurat > 0 ? $pctMasuk : 0 ?>%)</span>
        <span>● Keluar: <?= $totalKeluar ?> (<?= $totalSurat > 0 ? $pctKeluar : 0 ?>%)</span>
      </div>
    </div>
  </div>

  <!-- 4. Kategori Aktif dengan Chips -->
  <div class="stat-card accent-kat">
    <div class="stat-top-row">
      <div class="stat-icon-wrap color-kat">
        <?= Icon::get('tag', '', 22) ?>
      </div>
      <span class="badge" style="background:#f5f3ff; color:#7c3aed; border:1px solid #ddd6fe;">Klasifikasi</span>
    </div>
    <div class="stat-counter-wrap">
      <div class="stat-num"><?= $totalKategori ?> <span style="font-size:16px; font-weight:600; color:var(--text-muted);">Kategori</span></div>
      <div class="stat-chips-list">
        <?php if (!empty($kategoris)): ?>
          <?php foreach (array_slice($kategoris, 0, 5) as $kat): ?>
            <span class="stat-chip" title="<?= htmlspecialchars($kat['nama']) ?>"><?= htmlspecialchars($kat['kode']) ?></span>
          <?php endforeach; ?>
          <?php if (count($kategoris) > 5): ?>
            <span class="stat-chip" style="background:none; border:none; color:var(--text-muted);">+<?= count($kategoris) - 5 ?></span>
          <?php endif; ?>
        <?php else: ?>
          <span style="font-size:12px; color:var(--text-muted);">-</span>
        <?php endif; ?>
      </div>
    </div>
    <div class="stat-footer">
      <span style="color:var(--text-muted); font-weight:600;">Kode Surat</span>
      <a href="<?= BASE_URL ?>/kategori" class="stat-cta" style="color:#7c3aed;">
        <span>Kelola</span>
        <?= Icon::get('arrow-right', '', 13) ?>
      </a>
    </div>
  </div>

</div>

<!-- Pita Format Nomor Surat (Visual, Ringkas, Tanpa Tembok Tulisan) -->
<div class="format-ribbon-card">
  <div class="format-ribbon-left">
    <div class="format-ribbon-icon">
      <?= Icon::get('hash', '', 18) ?>
    </div>
    <div>
      <div class="format-ribbon-title">Struktur Nomor Surat Otomatis</div>
      <div class="format-ribbon-sub">Nomor urut otomatis di-reset kembali ke 001 setiap awal tahun</div>
    </div>
  </div>

  <div class="format-ribbon-display" title="Format: Nomor Urut / Kode Kategori / SM atau SK / Bulan Romawi / Tahun">
    <span class="ribbon-part" title="Nomor urut bulanan">001</span>
    <span class="ribbon-sep">/</span>
    <span class="ribbon-part" style="color:#7c3aed; border-color:#ddd6fe;" title="Kode klasifikasi kategori">KODE</span>
    <span class="ribbon-sep">/</span>
    <span class="ribbon-part" style="color:#059669; border-color:#a7f3d0;" title="Surat Masuk atau Surat Keluar">SM|SK</span>
    <span class="ribbon-sep">/</span>
    <span class="ribbon-part" style="color:#d97706; border-color:#fde68a;" title="Bulan Romawi aktif"><?= $romawiNow ?></span>
    <span class="ribbon-sep">/</span>
    <span class="ribbon-part" style="color:#475569; border-color:#cbd5e1;" title="Tahun berjalan"><?= $tahun ?></span>
  </div>
</div>

<!-- 4 Pintasan Cepat Visual (Tile Cards) -->
<div class="action-tiles-grid">
  <a href="<?= BASE_URL ?>/suratmasuk/create" class="action-tile">
    <div class="action-tile-icon blue">
      <?= Icon::get('inbox', '', 20) ?>
    </div>
    <div class="action-tile-body">
      <div class="action-tile-title">Catat Surat Masuk</div>
      <div class="action-tile-desc">Register agenda naskah masuk</div>
    </div>
  </a>

  <a href="<?= BASE_URL ?>/suratkeluar/create" class="action-tile">
    <div class="action-tile-icon green">
      <?= Icon::get('send', '', 20) ?>
    </div>
    <div class="action-tile-body">
      <div class="action-tile-title">Buat Surat Keluar</div>
      <div class="action-tile-desc">Terbitkan nomor & naskah resmi</div>
    </div>
  </a>

  <a href="<?= BASE_URL ?>/kategori" class="action-tile">
    <div class="action-tile-icon purple">
      <?= Icon::get('tag', '', 20) ?>
    </div>
    <div class="action-tile-body">
      <div class="action-tile-title">Kelola Kategori</div>
      <div class="action-tile-desc">Atur kode & klasifikasi surat</div>
    </div>
  </a>

  <a href="<?= BASE_URL ?>/suratmasuk" class="action-tile">
    <div class="action-tile-icon amber">
      <?= Icon::get('search', '', 20) ?>
    </div>
    <div class="action-tile-body">
      <div class="action-tile-title">Pencarian Arsip</div>
      <div class="action-tile-desc">Filter per bulan, tahun & kategori</div>
    </div>
  </a>
</div>

<?php
// Siapkan label & data untuk Chart.js
$labelBulan   = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
$jsChartMasuk  = json_encode(array_values($chartMasuk),  JSON_NUMERIC_CHECK);
$jsChartKeluar = json_encode(array_values($chartKeluar), JSON_NUMERIC_CHECK);

// Top kategori: label & data
$topKatLabel = [];
$topKatData  = [];
$topKatColor = ['#3b82f6','#10b981','#f59e0b','#8b5cf6','#ef4444','#06b6d4'];
foreach ($chartTopKat as $k) {
    $topKatLabel[] = htmlspecialchars($k['kode'] . ' – ' . mb_strimwidth($k['nama'], 0, 24, '…'));
    $topKatData[]  = (int)$k['total'];
}
$jsTopKatLabel = json_encode($topKatLabel);
$jsTopKatData  = json_encode($topKatData, JSON_NUMERIC_CHECK);
?>

<!-- ======================================================
     SECTION: Chart Interaktif
     ====================================================== -->
<div class="dash-charts">

  <!-- Chart 1: Tren Bulanan (Bar + Line) -->
  <div class="card chart-card-main">
    <div class="card-header">
      <div class="card-title-group">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
             stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/>
          <line x1="6" y1="20" x2="6" y2="14"/>
        </svg>
        <h2 class="card-title">Tren Aktivitas Surat <?= $tahun ?></h2>
        <span class="badge badge-primary">Interaktif</span>
      </div>
      <span style="font-size:12px; color:var(--text-muted);">Hover untuk detail &bull; Klik legenda untuk sembunyikan</span>
    </div>
    <div class="card-body" style="padding:20px 24px 16px;">
      <canvas id="chartTren" height="90" aria-label="Grafik tren surat masuk dan keluar bulanan" role="img"></canvas>
    </div>
  </div>

  <!-- Chart 2: Donut Top Kategori -->
  <div class="card chart-card-side">
    <div class="card-header">
      <div class="card-title-group">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
             stroke="#8b5cf6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/><path d="M12 2a10 10 0 0 1 10 10"/>
        </svg>
        <h2 class="card-title">Top Kategori Keluar</h2>
        <span class="badge" style="background:#f5f3ff; color:#7c3aed; border:1px solid #ddd6fe;">Tahun <?= $tahun ?></span>
      </div>
    </div>
    <div class="card-body" style="padding:16px 20px; display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:280px; position:relative;">
      <?php if (empty($chartTopKat)): ?>
        <div class="empty-state" style="padding:20px 0;">
          <div class="empty-state-icon"><?= Icon::get('tag', '', 24) ?></div>
          <p class="empty-state-desc" style="margin-top:8px;">Belum ada data surat keluar tahun <?= $tahun ?>.</p>
        </div>
      <?php else: ?>
        <div style="position:relative; width:100%; max-width:240px; height:260px;">
          <canvas id="chartDonut" aria-label="Grafik donut kategori surat keluar terbanyak" role="img"></canvas>
        </div>
      <?php endif; ?>
    </div>
  </div>

</div><!-- /.dash-tables -->

<!-- ======================================================
     Chart.js — dimuat sekali di bawah halaman
     ====================================================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(function () {
  'use strict';

  /* ── Palet warna ── */
  const COLOR_MASUK     = '#3b82f6';
  const COLOR_KELUAR    = '#10b981';
  const COLOR_MASUK_BG  = 'rgba(59,130,246,0.12)';
  const COLOR_KELUAR_BG = 'rgba(16,185,129,0.12)';

  /* ── Data dari PHP ── */
  const labels      = <?= json_encode($labelBulan) ?>;
  const dataMasuk   = <?= $jsChartMasuk ?>;
  const dataKeluar  = <?= $jsChartKeluar ?>;
  const topKatLabel = <?= $jsTopKatLabel ?>;
  const topKatData  = <?= $jsTopKatData ?>;
  const topKatColor = <?= json_encode($topKatColor) ?>;

  /* ── Tooltip font style ── */
  Chart.defaults.font.family = "'Inter','Segoe UI',sans-serif";
  Chart.defaults.font.size   = 12.5;

  /* ════════════════════════════════════════════════
     Chart 1: Bar + Line — Tren Bulanan
  ════════════════════════════════════════════════ */
  const ctxTren = document.getElementById('chartTren');
  if (ctxTren) {
    new Chart(ctxTren, {
      data: {
        labels,
        datasets: [
          {
            type: 'bar',
            label: 'Surat Masuk',
            data: dataMasuk,
            backgroundColor: COLOR_MASUK_BG,
            borderColor: COLOR_MASUK,
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
            order: 2,
          },
          {
            type: 'line',
            label: 'Surat Keluar',
            data: dataKeluar,
            borderColor: COLOR_KELUAR,
            backgroundColor: COLOR_KELUAR_BG,
            borderWidth: 2.5,
            pointRadius: 5,
            pointHoverRadius: 7,
            pointBackgroundColor: COLOR_KELUAR,
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            tension: 0.35,
            fill: true,
            order: 1,
          },
        ],
      },
      options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        animation: { duration: 900, easing: 'easeInOutQuart' },
        plugins: {
          legend: {
            display: true,
            position: 'top',
            align: 'end',
            labels: { boxWidth: 12, boxHeight: 12, borderRadius: 3, useBorderRadius: true, padding: 16 },
          },
          tooltip: {
            backgroundColor: 'rgba(15,23,42,0.88)',
            titleColor: '#f1f5f9',
            bodyColor: '#cbd5e1',
            padding: 12,
            cornerRadius: 8,
            callbacks: {
              label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y} surat`,
            },
          },
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#94a3b8', font: { size: 12 } },
          },
          y: {
            beginAtZero: true,
            grid: { color: 'rgba(148,163,184,0.15)' },
            ticks: {
              color: '#94a3b8',
              stepSize: 1,
              precision: 0,
              font: { size: 12 },
            },
          },
        },
      },
    });
  }

  /* ════════════════════════════════════════════════
     Chart 2: Doughnut — Top Kategori Keluar
  ════════════════════════════════════════════════ */
  const ctxDonut = document.getElementById('chartDonut');
  if (ctxDonut && topKatData.length > 0) {
    new Chart(ctxDonut, {
      type: 'doughnut',
      data: {
        labels: topKatLabel,
        datasets: [{
          data: topKatData,
          backgroundColor: topKatColor,
          hoverBackgroundColor: topKatColor.map(c => c + 'dd'),
          borderColor: '#ffffff',
          borderWidth: 3,
          hoverOffset: 10,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        layout: {
          padding: 8
        },
        cutout: '62%',
        animation: { animateRotate: true, animateScale: true, duration: 900 },
        plugins: {
          legend: {
            display: true,
            position: 'bottom',
            labels: {
              boxWidth: 11,
              boxHeight: 11,
              borderRadius: 2,
              useBorderRadius: true,
              padding: 10,
              font: { size: 11.5 },
              color: '#475569',
            },
          },
          tooltip: {
            backgroundColor: 'rgba(15,23,42,0.92)',
            titleColor: '#f1f5f9',
            bodyColor: '#cbd5e1',
            padding: 10,
            cornerRadius: 8,
            titleFont: { size: 11.5, weight: '600' },
            bodyFont: { size: 11 },
            callbacks: {
              title: items => {
                if (!items.length) return '';
                const fullLabel = items[0].label || '';
                return fullLabel.length > 25 ? fullLabel.slice(0, 25) + '…' : fullLabel;
              },
              label: ctx => ` Jumlah: ${ctx.parsed} surat`,
            },
          },
        },
      },
    });
  }

})();
</script><!-- /.dash-charts -->

<!-- ======================================================
     Tabel Aktivitas Terbaru (Split 2 Kolom)
     ====================================================== -->
<div class="dash-tables">

  <!-- Surat Masuk Terbaru -->
  <div class="card">
    <div class="card-header">
      <div class="card-title-group">
        <?= Icon::get('inbox', 'text-primary', 18) ?>
        <h2 class="card-title">Surat Masuk Terbaru</h2>
        <span class="badge badge-primary">5 Terakhir</span>
      </div>
      <div style="display:flex; gap:8px;">
        <a href="<?= BASE_URL ?>/suratmasuk/create" class="btn btn-sm btn-primary">
          <?= Icon::get('plus', '', 13) ?>
          <span>Catat</span>
        </a>
        <a href="<?= BASE_URL ?>/suratmasuk" class="btn btn-sm btn-secondary">Semua</a>
      </div>
    </div>
    <div class="card-body p0">
      <?php if (empty($recentMasuk)): ?>
        <div class="empty-state">
          <div class="empty-state-icon"><?= Icon::get('inbox', '', 26) ?></div>
          <h3 class="empty-state-title">Belum ada surat masuk</h3>
          <p class="empty-state-desc">Pencatatan surat masuk bulan <?= $namaBulan[$bulan] ?> belum dimulai.</p>
          <a href="<?= BASE_URL ?>/suratmasuk/create" class="btn btn-sm btn-primary">+ Catat Surat Masuk</a>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th width="75">No Agenda</th>
                <th>Pengirim</th>
                <th>Perihal</th>
                <th>Tanggal</th>
                <th style="text-align: right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentMasuk as $s): ?>
              <tr>
                <td>
                  <strong style="color:var(--primary); font-weight:700; font-size:13px;"><?= htmlspecialchars((string)($s['nomor_urut'] ?? '-')) ?></strong>
                </td>
                <td><strong style="color:var(--text-main); font-weight:600;"><?= htmlspecialchars(mb_strimwidth($s['pengirim'] ?? '', 0, 24, '…')) ?></strong></td>
                <td><span style="color:var(--text-muted);"><?= htmlspecialchars(mb_strimwidth($s['perihal'] ?? '', 0, 28, '…')) ?></span></td>
                <td style="white-space:nowrap; font-size:12.5px;"><?= date('d/m/Y', strtotime($s['tanggal_terima'])) ?></td>
                <td class="action-col">
                  <a href="<?= BASE_URL ?>/suratmasuk/detail/<?= $s['id'] ?>" class="btn btn-sm btn-secondary" title="Lihat Lembar Detail">
                    <?= Icon::get('eye', '', 14) ?>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Surat Keluar Terbaru -->
  <div class="card">
    <div class="card-header">
      <div class="card-title-group">
        <?= Icon::get('send', 'text-success', 18) ?>
        <h2 class="card-title">Surat Keluar Terbaru</h2>
        <span class="badge badge-success">5 Terakhir</span>
      </div>
      <div style="display:flex; gap:8px;">
        <a href="<?= BASE_URL ?>/suratkeluar/create" class="btn btn-sm btn-success">
          <?= Icon::get('plus', '', 13) ?>
          <span>Terbitkan</span>
        </a>
        <a href="<?= BASE_URL ?>/suratkeluar" class="btn btn-sm btn-secondary">Semua</a>
      </div>
    </div>
    <div class="card-body p0">
      <?php if (empty($recentKeluar)): ?>
        <div class="empty-state">
          <div class="empty-state-icon"><?= Icon::get('send', '', 26) ?></div>
          <h3 class="empty-state-title">Belum ada surat keluar</h3>
          <p class="empty-state-desc">Penerbitan nomor surat keluar bulan <?= $namaBulan[$bulan] ?> belum dimulai.</p>
          <a href="<?= BASE_URL ?>/suratkeluar/create" class="btn btn-sm btn-success">+ Ambil Nomor</a>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Nomor Surat</th>
                <th>Pengguna</th>
                <th>Perihal</th>
                <th>Tanggal</th>
                <th style="text-align: right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentKeluar as $s): ?>
              <tr>
                <td>
                  <span class="code-badge" title="Format naskah: <?= htmlspecialchars($s['nomor_surat']) ?>">
                    <span class="font-mono" style="font-weight:700;"><?= sprintf('%03d', $s['nomor_urut']) ?></span>
                    <button type="button" class="btn-copy-inline" onclick="copyToClipboard('<?= sprintf('%03d', $s['nomor_urut']) ?>', 'Nomor Urut')" title="Salin Nomor Urut">
                      <?= Icon::get('copy', '', 13) ?>
                    </button>
                  </span>
                </td>
                <td>
                  <div style="display:flex; align-items:center; gap:6px;">
                    <?= Icon::get('user', 'text-muted', 13) ?>
                    <strong style="color:var(--text-main); font-weight:600;">
                      <?= htmlspecialchars(mb_strimwidth(!empty($s['nama_pengguna']) ? $s['nama_pengguna'] : (!empty($s['penerima']) ? $s['penerima'] : '-'), 0, 22, '…')) ?>
                    </strong>
                  </div>
                </td>
                <td><span style="color:var(--text-muted);"><?= htmlspecialchars(mb_strimwidth($s['perihal'] ?? '', 0, 28, '…')) ?></span></td>
                <td style="white-space:nowrap; font-size:12.5px;"><?= date('d/m/Y', strtotime($s['tanggal_surat'])) ?></td>
                <td class="action-col">
                  <a href="<?= BASE_URL ?>/suratkeluar/detail/<?= $s['id'] ?>" class="btn btn-sm btn-secondary" title="Lihat Detail Nomor">
                    <?= Icon::get('eye', '', 14) ?>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>