<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon" style="background:#f5f3ff; color:#7c3aed;">
      <?= Icon::get('tag', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title">Kategori Surat</h1>
      <p class="page-subtitle">Kelola klasifikasi naskah dinas dan kode singkatan yang dipakai dalam nomor surat</p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/kategori/import" class="btn btn-secondary">
      <?= Icon::get('upload', '', 15) ?>
      <span>Import Massal</span>
    </a>
    <a href="<?= BASE_URL ?>/kategori/create" class="btn btn-primary">
      <?= Icon::get('plus', '', 16) ?>
      <span>Tambah Kategori</span>
    </a>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title">Daftar Kategori Surat Aktif</h2>
      <span class="badge badge-neutral"><?= count($kategoris) ?> Kategori</span>
    </div>
  </div>
  <div class="card-body p0">
    <?php if (empty($kategoris)): ?>
      <div class="empty-state">
        <div class="empty-state-icon"><?= Icon::get('tag', '', 32) ?></div>
        <h3 class="empty-state-title">Belum ada kategori surat</h3>
        <p class="empty-state-desc">Tambahkan setidaknya satu kategori (misal: UM, KP, KEU) agar sistem dapat menerbitkan nomor surat otomatis.</p>
        <a href="<?= BASE_URL ?>/kategori/create" class="btn btn-primary">+ Tambah Kategori Baru</a>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th width="60">No</th>
              <th width="120">Kode Singkat</th>
              <th>Nama Klasifikasi Kategori</th>
              <th>Keterangan / Deskripsi</th>
              <th style="text-align: right; width: 140px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kategoris as $i => $k): ?>
            <tr>
              <td style="color:var(--text-muted); font-size:12px;"><?= $i + 1 ?></td>
              <td>
                <span class="code-badge" style="font-size: 13.5px; font-weight:800; color:#4338ca; background:#eef2ff; border-color:#c7d2fe;">
                  <?= htmlspecialchars($k['kode']) ?>
                </span>
              </td>
              <td>
                <strong style="color:var(--text-main); font-size:14px;"><?= htmlspecialchars($k['nama']) ?></strong>
              </td>
              <td>
                <span style="color:var(--text-muted);"><?= htmlspecialchars($k['deskripsi'] ?? '-') ?></span>
              </td>
              <td class="action-col">
                <div class="action-btn-group">
                  <a href="<?= BASE_URL ?>/kategori/edit/<?= $k['id'] ?>" class="btn btn-sm btn-secondary" title="Edit Kategori">
                    <?= Icon::get('pencil', '', 14) ?>
                    <span>Edit</span>
                  </a>
                  <?php 
                    $roleUser = strtolower($_SESSION['user']['role'] ?? '');
                    $unameUser = strtolower($_SESSION['user']['username'] ?? '');
                    if ($unameUser === 'usera' || str_contains($roleUser, 'admin')): 
                  ?>
                  <button type="button"
                          class="btn btn-sm btn-secondary"
                          data-action="<?= BASE_URL ?>/kategori/delete/<?= $k['id'] ?>"
                          data-confirm="Hapus kategori <?= htmlspecialchars($k['nama']) ?> (<?= htmlspecialchars($k['kode']) ?>)? Data nomor yang sudah terbit tetap tersimpan."
                          title="Hapus Kategori (Administrator)">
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
