<?php
$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$filterKat   = $filter['kategori_id'] ?? '';
$filterTipe  = $filter['tipe'] ?? '';
$filterBulan = $filter['bulan'] ?? '';
$filterTahun = $filter['tahun'] ?? '';
$filterQ     = $filter['q'] ?? '';
$isFiltered  = !empty($filterKat) || !empty($filterTipe) || !empty($filterBulan) || !empty($filterTahun) || !empty($filterQ);

// Query string for print link
$queryPrint = http_build_query(array_filter($filter));
?>

<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon" style="background:#eff6ff; color:var(--primary);">
      <?= Icon::get('book', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title">Buku Agenda & Pembukuan Persuratan</h1>
      <p class="page-subtitle">Rekapitulasi terpadu seluruh naskah surat masuk dan penerbitan nomor surat keluar dinas</p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/pembukuan/cetak<?= !empty($queryPrint) ? '?' . $queryPrint : '' ?>" target="_blank" class="btn btn-primary" title="Buka format cetak / simpan ke PDF">
      <?= Icon::get('printer', '', 15) ?>
      <span>Cetak Pembukuan</span>
    </a>
  </div>
</div>

<!-- 4 Kartu Metrik Ringkasan Pembukuan -->
<div class="stats-grid" style="margin-bottom: 22px;">
  
  <div class="stat-card" style="border-left: 4px solid var(--primary);">
    <div class="stat-top-row">
      <div class="stat-icon-wrap" style="background:#eff6ff; color:var(--primary);">
        <?= Icon::get('layers', '', 22) ?>
      </div>
      <span class="badge badge-primary">Semua Transaksi</span>
    </div>
    <div class="stat-counter-wrap">
      <div class="stat-num"><?= $stats['total'] ?></div>
      <div class="stat-label">Total Naskah Terbuku</div>
    </div>
  </div>

  <div class="stat-card accent-masuk">
    <div class="stat-top-row">
      <div class="stat-icon-wrap color-masuk">
        <?= Icon::get('inbox', '', 22) ?>
      </div>
      <span class="badge badge-primary">Surat Masuk</span>
    </div>
    <div class="stat-counter-wrap">
      <div class="stat-num"><?= $stats['masuk'] ?></div>
      <div class="stat-label">Surat Masuk Tercatat</div>
    </div>
  </div>

  <div class="stat-card accent-keluar">
    <div class="stat-top-row">
      <div class="stat-icon-wrap color-keluar">
        <?= Icon::get('send', '', 22) ?>
      </div>
      <span class="badge badge-success">Surat Keluar</span>
    </div>
    <div class="stat-counter-wrap">
      <div class="stat-num"><?= $stats['keluar'] ?></div>
      <div class="stat-label">Surat Keluar Diterbitkan</div>
    </div>
  </div>

  <div class="stat-card accent-kat">
    <div class="stat-top-row">
      <div class="stat-icon-wrap color-kat">
        <?= Icon::get('tag', '', 22) ?>
      </div>
      <span class="badge" style="background:#f5f3ff; color:#7c3aed; border:1px solid #ddd6fe;">Klasifikasi</span>
    </div>
    <div class="stat-counter-wrap">
      <?php if ($selectedKategori): ?>
        <div style="font-size: 15px; font-weight: 800; color: #4338ca; line-height: 1.2; margin-bottom: 4px;">
          <?= htmlspecialchars($selectedKategori['kode']) ?>
        </div>
        <div class="stat-label" style="font-size: 11.5px;"><?= htmlspecialchars(mb_strimwidth($selectedKategori['nama'], 0, 32, '…')) ?></div>
      <?php else: ?>
        <div class="stat-num"><?= count($kategoris) ?></div>
        <div class="stat-label">Semua Kategori Aktif</div>
      <?php endif; ?>
    </div>
  </div>

</div>

<!-- Filter Pembukuan (Bisa filter per kode klasifikasi misal PR 01.01) -->
<div class="filter-card">
  <form method="GET" action="<?= BASE_URL ?>/pembukuan" class="filter-form">
    
    <!-- Filter Kategori dengan Searchable Dropdown -->
    <div class="filter-group" style="min-width: 260px; max-width: 340px;">
      <select name="kategori_id" class="form-control searchable-select" title="Pilih Kategori">
        <option value="">Semua Kategori (303 Klasifikasi)</option>
        <?php foreach ($kategoris as $k): ?>
          <option value="<?= $k['id'] ?>" data-kode="<?= htmlspecialchars($k['kode']) ?>" <?= $filterKat == $k['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($k['kode'] . ' – ' . $k['nama']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Filter Tipe Surat -->
    <div class="filter-group" style="max-width: 170px;">
      <select name="tipe" class="form-control" title="Pilih Jenis Surat">
        <option value="">Semua Jenis (SM & SK)</option>
        <option value="masuk" <?= $filterTipe === 'masuk' ? 'selected' : '' ?>>Surat Masuk</option>
        <option value="keluar" <?= $filterTipe === 'keluar' ? 'selected' : '' ?>>Surat Keluar</option>
      </select>
    </div>

    <!-- Filter Bulan -->
    <div class="filter-group" style="max-width: 150px;">
      <select name="bulan" class="form-control" title="Pilih Bulan">
        <option value="">Semua Bulan</option>
        <?php foreach ($namaBulan as $no => $nm): ?>
          <option value="<?= $no ?>" <?= $filterBulan == $no ? 'selected' : '' ?>><?= $nm ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Filter Tahun -->
    <div class="filter-group" style="max-width: 100px;">
      <input type="number" name="tahun" class="form-control" placeholder="Tahun"
             value="<?= htmlspecialchars($filterTahun) ?>" min="2000" max="2500">
    </div>

    <!-- Keyword Search -->
    <div class="filter-search-wrap">
      <span class="filter-search-icon"><?= Icon::get('search', '', 16) ?></span>
      <input type="text" name="q" class="form-control filter-search-input" 
             placeholder="Cari nomor, perihal, pihak terkait, pengguna..."
             value="<?= htmlspecialchars($filterQ) ?>">
    </div>

    <!-- Actions -->
    <div class="filter-actions">
      <button type="submit" class="btn btn-primary">
        <?= Icon::get('filter', '', 15) ?>
        <span>Terapkan</span>
      </button>
      <?php if ($isFiltered): ?>
        <a href="<?= BASE_URL ?>/pembukuan" class="btn btn-secondary" title="Bersihkan Filter">
          <?= Icon::get('refresh', '', 14) ?>
          <span>Reset</span>
        </a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- Active Filter Notice Banner -->
<?php if ($selectedKategori): ?>
  <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:var(--radius-md); padding:10px 16px; margin-bottom:18px; display:flex; align-items:center; justify-content:space-between; gap:12px;">
    <div style="display:flex; align-items:center; gap:8px;">
      <?= Icon::get('tag', 'text-primary', 18) ?>
      <span style="font-size:13.5px; color:#1e40af;">
        Menampilkan pembukuan khusus klasifikasi: 
        <strong class="font-mono" style="background:#dbeafe; padding:2px 6px; border-radius:4px;"><?= htmlspecialchars($selectedKategori['kode']) ?></strong>
        <strong><?= htmlspecialchars($selectedKategori['nama']) ?></strong>
        (Ditemukan <strong><?= count($items) ?></strong> transaksi)
      </span>
    </div>
    <a href="<?= BASE_URL ?>/pembukuan" class="btn btn-sm btn-secondary" style="background:#ffffff;" title="Hapus filter kategori">
      <?= Icon::get('x', '', 13) ?>
      <span>Tampilkan Semua Kategori</span>
    </a>
  </div>
<?php endif; ?>

<!-- Tabel Buku Agenda Terpadu -->
<div class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title">Daftar Rekapitulasi Buku Agenda</h2>
      <span class="badge badge-neutral"><?= count($items) ?> Transaksi</span>
      <?php if (!empty($filterTipe)): ?>
        <span class="badge <?= $filterTipe === 'masuk' ? 'badge-primary' : 'badge-success' ?>">
          <?= $filterTipe === 'masuk' ? 'Surat Masuk' : 'Surat Keluar' ?>
        </span>
      <?php endif; ?>
    </div>
  </div>
  <div class="card-body p0">
    <?php if (empty($items)): ?>
      <div class="empty-state">
        <div class="empty-state-icon"><?= Icon::get('book', '', 32) ?></div>
        <h3 class="empty-state-title">Tidak ada data pembukuan</h3>
        <p class="empty-state-desc">
          <?= $isFiltered 
              ? 'Tidak ada catatan surat masuk maupun surat keluar yang cocok dengan kriteria filter yang Anda pilih. Coba sesuaikan pilihan kategori atau reset filter.' 
              : 'Belum ada data surat masuk maupun surat keluar yang tercatat dalam sistem.' ?>
        </p>
        <?php if ($isFiltered): ?>
          <a href="<?= BASE_URL ?>/pembukuan" class="btn btn-secondary">Reset Filter Pembukuan</a>
        <?php else: ?>
          <div style="display:flex; gap:10px; justify-content:center;">
            <a href="<?= BASE_URL ?>/suratmasuk/create" class="btn btn-primary">+ Catat Surat Masuk</a>
            <a href="<?= BASE_URL ?>/suratkeluar/create" class="btn btn-success">+ Ambil Nomor Keluar</a>
          </div>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th width="45">No</th>
              <th width="110">Jenis</th>
              <th>Nomor Register Resmi</th>
              <th>Kode</th>
              <th>Tanggal</th>
              <th>Pihak Terkait</th>
              <th>Pengguna</th>
              <th>Perihal</th>
              <th style="text-align: right;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $i => $row): ?>
            <tr>
              <td style="color:var(--text-muted); font-size:12px;"><?= $i + 1 ?></td>
              
              <!-- Tipe Naskah -->
              <td>
                <?php if ($row['tipe'] === 'masuk'): ?>
                  <span class="badge badge-primary" style="font-weight:700;">
                    <?= Icon::get('inbox', '', 12) ?>
                    <span>Masuk</span>
                  </span>
                <?php else: ?>
                  <span class="badge badge-success" style="font-weight:700;">
                    <?= Icon::get('send', '', 12) ?>
                    <span>Keluar</span>
                  </span>
                <?php endif; ?>
              </td>

              <!-- Nomor Surat -->
              <td>
                <span class="code-badge">
                  <span class="font-mono" style="font-weight:700; color:<?= $row['tipe'] === 'masuk' ? 'var(--primary)' : 'var(--success)' ?>;">
                    <?= htmlspecialchars($row['nomor_surat']) ?>
                  </span>
                  <button type="button" class="btn-copy-inline" onclick="copyToClipboard('<?= htmlspecialchars($row['nomor_surat']) ?>')" title="Salin Nomor">
                    <?= Icon::get('copy', '', 13) ?>
                  </button>
                </span>
              </td>

              <!-- Kode Kategori -->
              <td>
                <span class="badge" style="background:#eef2ff; color:#4338ca; border:1px solid #c7d2fe; font-family:'JetBrains Mono', monospace; font-weight:700;" title="<?= htmlspecialchars($row['nama_kategori']) ?>">
                  <?= htmlspecialchars($row['kode_kategori']) ?>
                </span>
              </td>

              <!-- Tanggal -->
              <td style="white-space:nowrap; font-size:13px; color:var(--text-muted);">
                <?= date('d/m/Y', strtotime($row['tanggal'])) ?>
              </td>

              <!-- Pihak Terkait (Pengirim / Penerima) -->
              <td>
                <strong style="color:var(--text-main); font-weight:600;">
                  <?= htmlspecialchars(mb_strimwidth($row['pihak_terkait'] ?? '', 0, 24, '…')) ?>
                </strong>
              </td>

              <!-- Pengguna / Staf -->
              <td>
                <?php if (!empty($row['nama_pengguna']) && $row['nama_pengguna'] !== '-'): ?>
                  <div style="display:flex; align-items:center; gap:5px;">
                    <?= Icon::get('user', 'text-muted', 13) ?>
                    <span style="font-size:12.5px; font-weight:600; color:var(--text-main);">
                      <?= htmlspecialchars($row['nama_pengguna']) ?>
                    </span>
                  </div>
                <?php else: ?>
                  <span style="color:var(--text-muted); font-size:12px;">-</span>
                <?php endif; ?>
              </td>

              <!-- Perihal -->
              <td>
                <span style="color:var(--text-muted); font-size:13.5px;">
                  <?= htmlspecialchars(mb_strimwidth($row['perihal'] ?? '', 0, 32, '…')) ?>
                </span>
              </td>

              <!-- Aksi -->
              <td class="action-col">
                <?php if ($row['tipe'] === 'masuk'): ?>
                  <a href="<?= BASE_URL ?>/suratmasuk/detail/<?= $row['id'] ?>" class="btn btn-sm btn-secondary" title="Lihat Detail Surat Masuk">
                    <?= Icon::get('eye', '', 14) ?>
                    <span>Detail</span>
                  </a>
                <?php else: ?>
                  <a href="<?= BASE_URL ?>/suratkeluar/detail/<?= $row['id'] ?>" class="btn btn-sm btn-secondary" title="Lihat Detail Nomor Surat Keluar">
                    <?= Icon::get('eye', '', 14) ?>
                    <span>Detail</span>
                  </a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
