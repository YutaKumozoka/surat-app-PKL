<?php
$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$tglTerimaObj = !empty($surat['tanggal_terima']) ? strtotime($surat['tanggal_terima']) : null;
$tglTerimaFmt = $tglTerimaObj ? date('j', $tglTerimaObj) . ' ' . ($namaBulan[(int)date('n', $tglTerimaObj)] ?? '') . ' ' . date('Y', $tglTerimaObj) : '-';

$tglSuratObj  = !empty($surat['tanggal_surat']) ? strtotime($surat['tanggal_surat']) : null;
$tglSuratFmt  = $tglSuratObj ? date('j', $tglSuratObj) . ' ' . ($namaBulan[(int)date('n', $tglSuratObj)] ?? '') . ' ' . date('Y', $tglSuratObj) : '-';

$tglCatatObj  = !empty($surat['created_at']) ? strtotime($surat['created_at']) : null;
$tglCatatFmt  = $tglCatatObj ? date('j', $tglCatatObj) . ' ' . ($namaBulan[(int)date('n', $tglCatatObj)] ?? '') . ' ' . date('Y, H:i', $tglCatatObj) : '-';
?>

<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon">
      <?= Icon::get('file-text', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title">Detail Surat Masuk</h1>
      <p class="page-subtitle">Informasi lengkap registrasi naskah masuk dan lembar disposisi</p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/suratmasuk" class="btn btn-secondary">
      <?= Icon::get('arrow-left', '', 14) ?>
      <span>Kembali</span>
    </a>
    <a href="<?= BASE_URL ?>/suratmasuk/cetak/<?= $surat['id'] ?>" target="_blank" class="btn btn-primary">
      <?= Icon::get('printer', '', 15) ?>
      <span>Cetak Lembar Disposisi (PDF)</span>
    </a>
  </div>
</div>

<div style="max-width: 900px;">
  <div class="card">
    <div class="card-header">
      <div class="card-title-group">
        <?= Icon::get('bookmark', 'text-primary', 18) ?>
        <h2 class="card-title">Data Registrasi Agenda Bapas</h2>
      </div>
      <span class="badge badge-primary">Surat Masuk</span>
    </div>
    <div class="card-body p0">
      <table class="detail-table">
        <tr>
          <th>No Agenda Buku</th>
          <td>
            <strong style="color:var(--primary); font-size: 16px; font-weight:800;"><?= htmlspecialchars((string)($surat['nomor_urut'] ?? 1)) ?></strong>
          </td>
        </tr>
        <tr>
          <th>Petugas Penerima</th>
          <td>
            <strong style="color:var(--primary); font-size:14px;"><?= htmlspecialchars($surat['penerima'] ?: '-') ?></strong>
          </td>
        </tr>
        <tr>
          <th>Tanggal Diterima Fisik</th>
          <td><strong><?= $tglTerimaFmt ?></strong></td>
        </tr>
        <tr>
          <th>Tanggal Naskah Pengirim</th>
          <td><?= $tglSuratFmt ?></td>
        </tr>
        <tr>
          <th>Nomor Surat Asal (Pengirim)</th>
          <td>
            <?= !empty($surat['nomor_surat_asal']) ? '<code>' . htmlspecialchars($surat['nomor_surat_asal']) . '</code>' : '<span style="color:var(--text-muted);">-</span>' ?>
          </td>
        </tr>
        <tr>
          <th>Instansi / Pengirim</th>
          <td>
            <span style="font-weight: 700; font-size: 15px; color: var(--text-main);"><?= htmlspecialchars($surat['pengirim']) ?></span>
          </td>
        </tr>
        <tr>
          <th>Perihal Surat</th>
          <td>
            <span style="font-size: 14.5px; line-height: 1.5; color: var(--text-main);"><?= htmlspecialchars($surat['perihal']) ?></span>
          </td>
        </tr>
        <tr>
          <th>Lampiran</th>
          <td>
            <?= !empty($surat['lampiran']) ? htmlspecialchars($surat['lampiran']) : '<span style="color:var(--text-muted);">-</span>' ?>
          </td>
        </tr>
        <tr>
          <th>Disposisi & Catatan</th>
          <td>
            <?php if (!empty($surat['keterangan'])): ?>
              <div style="background:var(--bg-subtle); border:1px solid var(--border); padding:12px 16px; border-radius:var(--radius-md); font-size:13.5px; line-height:1.6;">
                <?= nl2br(htmlspecialchars($surat['keterangan'])) ?>
              </div>
            <?php else: ?>
              <span style="color:var(--text-muted); font-style:italic;">Tidak ada catatan tambahan.</span>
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
    <div class="card-footer">
      <span style="font-size:12.5px; color:var(--text-muted);">
        💡 Klik "Cetak Lembar Disposisi" untuk mencetak formulir disposisi standar naskah dinas.
      </span>
      <a href="<?= BASE_URL ?>/suratmasuk/cetak/<?= $surat['id'] ?>" target="_blank" class="btn btn-sm btn-primary">
        <?= Icon::get('printer', '', 14) ?>
        <span>Buka Disposisi</span>
      </a>
    </div>
  </div>
</div>
