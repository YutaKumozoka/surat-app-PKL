<?php
$namaBulan = [
    1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
    5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
    9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
];
$filterKat    = $filter['kategori_id'] ?? '';
$filterBulan  = $filter['bulan'] ?? '';
$filterTahun  = $filter['tahun'] ?? '';
$filterQ      = $filter['q'] ?? '';
$filterSort   = $filter['sort'] ?? 'kode';
$isFiltered   = !empty($filterKat) || !empty($filterBulan) || !empty($filterTahun) || !empty($filterQ) || ($filterSort !== 'kode');
?>

<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon" style="background:var(--success-light); color:var(--success);">
      <?= Icon::get('send', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title">Buku Surat Keluar</h1>
      <p class="page-subtitle">Penomoran otomatis surat keluar dan pencatatan staf pengguna nomor</p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/suratkeluar/create" class="btn btn-success">
      <?= Icon::get('plus', '', 16) ?>
      <span>Ambil Nomor Surat</span>
    </a>
  </div>
</div>

<!-- Filter Card -->
<div class="filter-card">
  <form method="GET" action="<?= BASE_URL ?>/suratkeluar" class="filter-form">
    <!-- Kategori -->
    <div class="filter-group">
      <select name="kategori_id" class="form-control searchable-select" title="Pilih Kategori">
        <option value="">Semua Kategori</option>
        <?php foreach ($kategoris as $k): ?>
          <option value="<?= $k['id'] ?>" data-kode="<?= htmlspecialchars($k['kode']) ?>" <?= $filterKat == $k['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($k['kode'] . ' – ' . $k['nama']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Bulan -->
    <div class="filter-group" style="max-width: 170px;">
      <select name="bulan" class="form-control" title="Pilih Bulan">
        <option value="">Semua Bulan</option>
        <?php foreach ($namaBulan as $no => $nm): ?>
          <option value="<?= $no ?>" <?= $filterBulan == $no ? 'selected' : '' ?>><?= $nm ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Tahun -->
    <div class="filter-group" style="max-width: 110px;">
      <input type="number" name="tahun" class="form-control" placeholder="Tahun"
             value="<?= htmlspecialchars($filterTahun) ?>" min="2020" max="2099">
    </div>

    <!-- Pilihan Urutan Data -->
    <div class="filter-group" style="max-width: 175px;">
      <select name="sort" class="form-control" title="Pilihan Urutan Data">
        <option value="kode" <?= $filterSort === 'kode' ? 'selected' : '' ?>>Urut: Per Kode Surat</option>
        <option value="tanggal" <?= $filterSort === 'tanggal' ? 'selected' : '' ?>>Urut: Tanggal Terbaru</option>
      </select>
    </div>

    <!-- Keyword Search -->
    <div class="filter-search-wrap">
      <span class="filter-search-icon"><?= Icon::get('search', '', 16) ?></span>
      <input type="text" name="q" class="form-control filter-search-input" 
             placeholder="Cari pengelola (User A/B/C), nomor, perihal, tujuan, seksi..."
             value="<?= htmlspecialchars($filterQ) ?>">
    </div>

    <!-- Actions -->
    <div class="filter-actions">
      <button type="submit" class="btn btn-primary">
        <?= Icon::get('filter', '', 15) ?>
        <span>Terapkan</span>
      </button>
      <?php if ($isFiltered): ?>
        <a href="<?= BASE_URL ?>/suratkeluar" class="btn btn-secondary" title="Bersihkan Filter">
          <?= Icon::get('refresh', '', 14) ?>
          <span>Reset</span>
        </a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- Table Card -->
<div class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title">Agenda Surat Keluar</h2>
      <span class="badge badge-neutral"><?= count($surats) ?> Data</span>
      <?php if (!empty($filterQ)): ?>
        <span class="badge badge-primary">Hasil Pencarian: "<?= htmlspecialchars($filterQ) ?>"</span>
      <?php endif; ?>
    </div>
  </div>
  <div class="card-body p0">
    <?php if (empty($surats)): ?>
      <div class="empty-state">
        <div class="empty-state-icon">
          <?= Icon::get('send', '', 32) ?>
        </div>
        <h3 class="empty-state-title">Tidak ada data nomor surat</h3>
        <p class="empty-state-desc">
          <?= $isFiltered ? 'Tidak ada nomor surat keluar yang cocok dengan kriteria pencarian Anda. Coba kata kunci atau filter lain.' : 'Belum ada nomor surat keluar yang diterbitkan dalam sistem.' ?>
        </p>
        <?php if ($isFiltered): ?>
          <a href="<?= BASE_URL ?>/suratkeluar" class="btn btn-secondary">Bersihkan Filter</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/suratkeluar/create" class="btn btn-success">+ Ambil Nomor Pertama</a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th width="45">No</th>
              <th>Tanggal Surat</th>
              <th>Tujuan Surat</th>
              <th>Isi Ringkas</th>
              <th>Kode</th>
              <th>Nomor Surat</th>
              <th>Pengelola</th>
              <th>Keterangan</th>
              <th style="text-align: right;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($surats as $i => $s): ?>
            <tr>
              <td style="color:var(--text-muted); font-size:12px;"><?= $i + 1 ?></td>
              <td style="white-space:nowrap; font-size:12.5px; color:var(--text-main);">
                <?= date('d/m/Y', strtotime($s['tanggal_surat'])) ?>
              </td>
              <td>
                <strong style="color:var(--text-main); font-weight:600;">
                  <?= !empty($s['penerima']) ? htmlspecialchars($s['penerima']) : '<span style="color:var(--text-muted); font-weight:normal;">-</span>' ?>
                </strong>
              </td>
              <td>
                <span style="color:var(--text-main); font-weight:600;"><?= htmlspecialchars(mb_strimwidth($s['perihal'] ?? '', 0, 32, '…')) ?></span>
                <?php if (!empty($s['isi_ringkas']) && $s['isi_ringkas'] !== $s['perihal']): ?>
                  <span style="display:block; font-size:11.5px; color:var(--text-muted); margin-top:2px;">
                    <?= htmlspecialchars(mb_strimwidth($s['isi_ringkas'], 0, 42, '…')) ?>
                  </span>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge badge-success"><?= htmlspecialchars($s['kode_kategori']) ?></span>
              </td>
              <td>
                <span class="code-badge" title="Format lengkap: <?= htmlspecialchars($s['nomor_surat']) ?>">
                  <span class="font-mono" style="font-weight:700;"><?= sprintf('%03d', $s['nomor_urut']) ?></span>
                  <button type="button" class="btn-copy-inline" onclick="copyToClipboard('<?= sprintf('%03d', $s['nomor_urut']) ?>', 'Nomor Urut Surat')" title="Salin Nomor Urut">
                    <?= Icon::get('copy', '', 13) ?>
                  </button>
                </span>
              </td>
              <td>
                <span class="badge badge-primary">
                  <?= htmlspecialchars($s['nama_pengguna'] ?: '-') ?>
                </span>
              </td>
              <td style="font-size:12.5px; color:var(--text-muted); white-space:nowrap;">
                <?= !empty($s['keterangan']) ? htmlspecialchars($s['keterangan']) : '-' ?>
              </td>
              <td class="action-col">
                <div class="action-btn-group">
                  <a href="<?= BASE_URL ?>/suratkeluar/detail/<?= $s['id'] ?>" class="btn btn-sm btn-secondary" title="Lihat Detail Nomor">
                    <?= Icon::get('eye', '', 14) ?>
                  </a>
                  <?php 
                    $roleUser = strtolower($_SESSION['user']['role'] ?? '');
                    $unameUser = strtolower($_SESSION['user']['username'] ?? '');
                    if ($unameUser === 'usera' || str_contains($roleUser, 'admin')): 
                  ?>
                  <button type="button"
                          class="btn btn-sm btn-secondary"
                          data-action="<?= BASE_URL ?>/suratkeluar/delete/<?= $s['id'] ?>"
                          data-confirm="Apakah Anda yakin ingin menghapus data nomor surat <?= htmlspecialchars($s['nomor_surat']) ?>? Urutan nomor akan otomatis disesuaikan kembali."
                          title="Hapus Data (Administrator)">
                    <span style="color:var(--danger);"><?= Icon::get('trash', '', 14) ?></span>
                  </button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>