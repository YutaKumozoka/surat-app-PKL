<?php
$namaBulan = [
    1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
    5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
    9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
];
$filterBulan  = $filter['bulan'] ?? '';
$filterTahun  = $filter['tahun'] ?? '';
$filterQ      = $filter['q'] ?? '';
$isFiltered   = !empty($filterBulan) || !empty($filterTahun) || !empty($filterQ);
?>

<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon">
      <?= Icon::get('inbox', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title">Buku Surat Masuk</h1>
      <p class="page-subtitle">Pencatatan & pembukuan register surat dinas masuk dan penerbitan nomor agenda</p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/suratmasuk/create" class="btn btn-primary">
      <?= Icon::get('plus', '', 16) ?>
      <span>Catat Surat Masuk</span>
    </a>
  </div>
</div>

<!-- Filter Card -->
<div class="filter-card">
  <form method="GET" action="<?= BASE_URL ?>/suratmasuk" class="filter-form">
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

    <!-- Keyword Search -->
    <div class="filter-search-wrap">
      <span class="filter-search-icon"><?= Icon::get('search', '', 16) ?></span>
      <input type="text" name="q" class="form-control filter-search-input" 
             placeholder="Cari perihal / asal surat / nomor / penerima..."
             value="<?= htmlspecialchars($filterQ) ?>">
    </div>

    <!-- Actions -->
    <div class="filter-actions">
      <button type="submit" class="btn btn-primary">
        <?= Icon::get('filter', '', 15) ?>
        <span>Terapkan</span>
      </button>
      <?php if ($isFiltered): ?>
        <a href="<?= BASE_URL ?>/suratmasuk" class="btn btn-secondary" title="Bersihkan Filter">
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
      <h2 class="card-title">Daftar Agenda Surat Masuk</h2>
      <span class="badge badge-neutral"><?= count($surats) ?> Data</span>
    </div>
  </div>
  <div class="card-body p0">
    <?php if (empty($surats)): ?>
      <div class="empty-state">
        <div class="empty-state-icon">
          <?= Icon::get('inbox', '', 32) ?>
        </div>
        <h3 class="empty-state-title">Tidak ada data surat masuk</h3>
        <p class="empty-state-desc">
          <?= $isFiltered ? 'Tidak ada surat yang cocok dengan kriteria filter pencarian Anda. Coba atur ulang filter.' : 'Belum ada surat masuk yang dicatat dalam sistem.' ?>
        </p>
        <?php if ($isFiltered): ?>
          <a href="<?= BASE_URL ?>/suratmasuk" class="btn btn-secondary">Bersihkan Filter</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/suratmasuk/create" class="btn btn-primary">+ Catat Surat Masuk Pertama</a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th width="70">No Agenda</th>
              <th>Hal / Isi Ringkas</th>
              <th>Asal Surat</th>
              <th>Nomor & Tgl Asal</th>
              <th>Tgl Diterima</th>
              <th>Penerima</th>
              <th>Keterangan</th>
              <th style="text-align: right;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($surats as $i => $s): ?>
            <tr>
              <td style="font-weight:700; color:var(--text-main); font-size:13px;">
                <?= htmlspecialchars((string)($s['nomor_urut'] ?? ($i + 1))) ?>
              </td>
              <td>
                <strong style="color:var(--text-main); font-weight:600; display:block;">
                  <?= htmlspecialchars(mb_strimwidth($s['perihal'] ?? '', 0, 48, '…')) ?>
                </strong>
                <?php if (!empty($s['lampiran'])): ?>
                  <span style="font-size:11px; color:var(--text-muted);">
                    Lampiran: <?= htmlspecialchars($s['lampiran']) ?>
                  </span>
                <?php endif; ?>
              </td>
              <td>
                <span style="color:var(--text-main); font-weight:500;"><?= htmlspecialchars($s['pengirim'] ?? '-') ?></span>
              </td>
              <td style="font-size:12px;">
                <div style="font-weight:500; color:var(--text-main);"><?= htmlspecialchars($s['nomor_surat_asal'] ?: '-') ?></div>
                <div style="color:var(--text-muted); font-size:11px; margin-top:2px;">
                  <?= !empty($s['tanggal_surat']) ? date('d/m/Y', strtotime($s['tanggal_surat'])) : '-' ?>
                </div>
              </td>
              <td style="white-space:nowrap; font-size:12.5px; color:var(--text-main);">
                <?= date('d/m/Y', strtotime($s['tanggal_terima'])) ?>
              </td>
              <td>
                <span class="badge badge-primary">
                  <?= htmlspecialchars($s['penerima'] ?: '-') ?>
                </span>
              </td>
              <td style="font-size:12px; color:var(--text-muted); max-width: 140px;">
                <?= htmlspecialchars(mb_strimwidth($s['keterangan'] ?? '-', 0, 30, '…')) ?>
              </td>
              <td class="action-col">
                <div class="action-btn-group">
                  <a href="<?= BASE_URL ?>/suratmasuk/detail/<?= $s['id'] ?>" class="btn btn-sm btn-secondary" title="Lihat Lembar Detail">
                    <?= Icon::get('eye', '', 14) ?>
                  </a>
                  <a href="<?= BASE_URL ?>/suratmasuk/cetak/<?= $s['id'] ?>" target="_blank" class="btn btn-sm btn-primary" title="Cetak Lembar Disposisi (PDF / Print)">
                    <?= Icon::get('printer', '', 14) ?>
                  </a>
                  <?php 
                    $roleUser = strtolower($_SESSION['user']['role'] ?? '');
                    $unameUser = strtolower($_SESSION['user']['username'] ?? '');
                    if ($unameUser === 'usera' || str_contains($roleUser, 'admin')): 
                  ?>
                  <button type="button"
                          class="btn btn-sm btn-secondary"
                          data-action="<?= BASE_URL ?>/suratmasuk/delete/<?= $s['id'] ?>"
                          data-confirm="Apakah Anda yakin ingin menghapus data surat masuk dari <?= htmlspecialchars($s['pengirim']) ?>?"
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
