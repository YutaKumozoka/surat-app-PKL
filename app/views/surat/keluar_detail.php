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

$tglCatatObj = !empty($surat['created_at']) ? strtotime($surat['created_at']) : null;
$tglCatatFmt = $tglCatatObj ? date('j', $tglCatatObj) . ' ' . ($namaBulanIndo[(int)date('n', $tglCatatObj)] ?? '') . ' ' . date('Y, H:i', $tglCatatObj) : '-';
?>

<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon" style="background:var(--success-light); color:var(--success);">
      <?= Icon::get('send', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title">Detail Nomor Surat Keluar</h1>
      <p class="page-subtitle">Informasi registrasi nomor urut resmi dan pencatatan staf pengguna nomor</p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/suratkeluar" class="btn btn-secondary">
      <?= Icon::get('arrow-left', '', 14) ?>
      <span>Kembali ke Daftar</span>
    </a>
    <a href="<?= BASE_URL ?>/suratkeluar/docx/<?= $surat['id'] ?>" class="btn btn-secondary" title="Unduh Format Word (.docx)">
      <?= Icon::get('download', '', 14) ?>
      <span>Unduh Word (.docx)</span>
    </a>
    <a href="<?= BASE_URL ?>/suratkeluar/cetak/<?= $surat['id'] ?>" target="_blank" class="btn btn-success" title="Cetak Naskah Surat Resmi (PDF / Print)">
      <?= Icon::get('printer', '', 15) ?>
      <span>Cetak Surat</span>
    </a>
    <button type="button" class="btn btn-secondary" onclick="copyToClipboard('<?= htmlspecialchars($surat['nomor_surat']) ?>', 'Nomor Surat')">
      <?= Icon::get('copy', '', 14) ?>
      <span>Salin Nomor</span>
    </button>
    <?php 
      $roleUser = strtolower($_SESSION['user']['role'] ?? '');
      $unameUser = strtolower($_SESSION['user']['username'] ?? '');
      if ($unameUser === 'usera' || str_contains($roleUser, 'admin')): 
    ?>
    <button type="button"
            class="btn btn-secondary"
            data-action="<?= BASE_URL ?>/suratkeluar/delete/<?= $surat['id'] ?>"
            data-confirm="Apakah Anda yakin ingin menghapus nomor surat <?= htmlspecialchars($surat['nomor_surat']) ?>? Urutan nomor akan otomatis disesuaikan kembali."
            title="Hapus Data Nomor (Administrator)">
      <span style="color:var(--danger);"><?= Icon::get('trash', '', 14) ?></span>
      <span style="color:var(--danger);">Hapus</span>
    </button>
    <?php endif; ?>
  </div>
</div>

<div style="max-width: 860px;">
  <div class="card">
    <div class="card-header">
      <div class="card-title-group">
        <?= Icon::get('bookmark', 'text-success', 18) ?>
        <h2 class="card-title">Lembar Registrasi Nomor Surat Keluar</h2>
      </div>
      <span class="badge badge-success"><?= htmlspecialchars($surat['kode_kategori']) ?></span>
    </div>
    <div class="card-body p0">
      <table class="detail-table">
        <tr>
          <th style="width: 220px;">Nomor Urut Surat</th>
          <td>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
              <span class="code-badge" style="font-size: 16px; padding: 5px 14px; background:#ecfdf5; border-color:#a7f3d0;">
                <span class="font-mono" style="color:var(--success); font-weight:800;"><?= sprintf('%03d', $surat['nomor_urut']) ?></span>
                <button type="button" class="btn-copy-inline" onclick="copyToClipboard('<?= sprintf('%03d', $surat['nomor_urut']) ?>', 'Nomor Urut Surat')" title="Salin Nomor Urut">
                  <?= Icon::get('copy', '', 14) ?>
                </button>
              </span>
              <span style="font-size:12.5px; color:var(--text-muted);">
                Format resmi naskah: <code><?= htmlspecialchars($surat['nomor_surat']) ?></code>
                <button type="button" class="btn-copy-inline" onclick="copyToClipboard('<?= htmlspecialchars($surat['nomor_surat']) ?>', 'Format Lengkap')" title="Salin Format Lengkap">
                  <?= Icon::get('copy', '', 12) ?>
                </button>
              </span>
            </div>
          </td>
        </tr>
        <tr>
          <th>Pengelola (Pembuat Surat)</th>
          <td>
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
              <div style="display:flex; align-items:center; gap:6px;">
                <?= Icon::get('user', 'text-success', 18) ?>
                <strong style="font-size: 15.5px; color: var(--text-main);">
                  <?= !empty($surat['nama_pengguna']) ? htmlspecialchars($surat['nama_pengguna']) : '<span style="color:var(--text-muted); font-weight:normal;">-</span>' ?>
                </strong>
              </div>
              <?php if (!empty($surat['nama_pengguna'])): ?>
                <a href="<?= BASE_URL ?>/suratkeluar?q=<?= urlencode($surat['nama_pengguna']) ?>" 
                   class="btn btn-sm btn-secondary" 
                   style="padding: 3px 10px; font-size: 12px; border-radius: 20px;"
                   title="Lihat semua riwayat nomor yang diambil oleh <?= htmlspecialchars($surat['nama_pengguna']) ?>">
                  <?= Icon::get('search', '', 12) ?>
                  <span>Lihat Semua Nomor <?= htmlspecialchars($surat['nama_pengguna']) ?></span>
                </a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <tr>
          <th>Kategori / Klasifikasi</th>
          <td>
            <strong style="color:var(--text-main);"><?= htmlspecialchars($surat['nama_kategori']) ?></strong>
            <span style="color:var(--text-muted); margin-left:6px;">(Kode: <code><?= htmlspecialchars($surat['kode_kategori']) ?></code>)</span>
          </td>
        </tr>
        <tr>
          <th>Tujuan Surat</th>
          <td>
            <?= !empty($surat['penerima']) ? '<span style="color:var(--text-main); font-weight:600; font-size:14.5px;">' . nl2br(htmlspecialchars($surat['penerima'])) . '</span>' : '<span style="color:var(--text-muted);">-</span>' ?>
          </td>
        </tr>
        <tr>
          <th>Hal Surat</th>
          <td>
            <strong style="font-size: 14.5px; color: var(--text-main);">
              <?= htmlspecialchars($surat['perihal']) ?>
            </strong>
          </td>
        </tr>
        <tr>
          <th>Isi Ringkas Surat</th>
          <td>
            <div style="font-size: 14px; line-height: 1.6; color: var(--text-main); white-space: pre-line;">
              <?= htmlspecialchars(!empty($surat['isi_ringkas']) ? $surat['isi_ringkas'] : $surat['perihal']) ?>
            </div>
          </td>
        </tr>
        <tr>
          <th>Tanggal Surat</th>
          <td><strong><?= $tanggalFormatted ?></strong></td>
        </tr>
        <tr>
          <th>Keterangan / Seksi</th>
          <td>
            <?php if (!empty($surat['keterangan'])): ?>
              <span class="badge" style="background:#f1f5f9; border:1px solid #cbd5e1; color:#334155; font-weight:600; font-size:13px; padding:4px 10px;">
                <?= htmlspecialchars($surat['keterangan']) ?>
              </span>
            <?php else: ?>
              <span style="color:var(--text-muted); font-style:italic;">-</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <th>Waktu Pencatatan Sistem</th>
          <td style="color:var(--text-muted); font-size:12.5px;">
            <?= $tglCatatFmt ?> WIB
          </td>
        </tr>
      </table>
    </div>
    <div class="card-footer" style="justify-content: space-between;">
      <span style="font-size:12.5px; color:var(--text-muted);">
        💡 Nomor surat otomatis ini dapat langsung disalin dan dicantumkan pada naskah yang diketik.
      </span>
      <div style="display:flex; gap:8px;">
        <a href="<?= BASE_URL ?>/suratkeluar/docx/<?= $surat['id'] ?>" class="btn btn-sm btn-secondary" title="Unduh Format Word (.docx)">
          <?= Icon::get('download', '', 13) ?>
          <span>Word (.docx)</span>
        </a>
        <a href="<?= BASE_URL ?>/suratkeluar/cetak/<?= $surat['id'] ?>" target="_blank" class="btn btn-sm btn-success" title="Cetak Naskah Surat (PDF / Print)">
          <?= Icon::get('printer', '', 13) ?>
          <span>Cetak Surat</span>
        </a>
        <button type="button" class="btn btn-sm btn-secondary" onclick="copyToClipboard('<?= htmlspecialchars($surat['nomor_surat']) ?>', 'Nomor Surat')">
          <?= Icon::get('copy', '', 13) ?>
          <span>Salin Nomor</span>
        </button>
        <a href="<?= BASE_URL ?>/suratkeluar/create" class="btn btn-sm btn-success">
          <?= Icon::get('plus', '', 13) ?>
          <span>Ambil Nomor Baru</span>
        </a>
      </div>
    </div>
  </div>
</div>
