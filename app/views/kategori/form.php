<?php
$isEdit  = !empty($kategori);
$action  = $isEdit
    ? BASE_URL . '/kategori/update/' . $kategori['id']
    : BASE_URL . '/kategori/store';
?>

<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon" style="background:#f5f3ff; color:#7c3aed;">
      <?= Icon::get('tag', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title"><?= $isEdit ? 'Edit Kategori Surat' : 'Tambah Kategori Baru' ?></h1>
      <p class="page-subtitle"><?= $isEdit ? 'Perbarui informasi dan kode klasifikasi kategori surat' : 'Daftarkan klasifikasi naskah baru untuk penomoran otomatis' ?></p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/kategori" class="btn btn-secondary">
      <?= Icon::get('arrow-left', '', 14) ?>
      <span>Kembali ke Daftar</span>
    </a>
  </div>
</div>

<div style="max-width: 620px; margin: 0 auto;">
  <div class="card">
    <div class="card-header">
      <div class="card-title-group">
        <?= Icon::get($isEdit ? 'pencil' : 'plus', 'text-primary', 18) ?>
        <h2 class="card-title"><?= $isEdit ? 'Formulir Perubahan Kategori' : 'Formulir Kategori Baru' ?></h2>
      </div>
    </div>
    <div class="card-body">
      <form action="<?= $action ?>" method="POST">
        
        <div class="form-group">
          <label for="kode">Kode Singkat Kategori <span class="required">*</span></label>
          <input type="text" id="kode" name="kode" class="form-control font-mono"
                 maxlength="20" required
                 placeholder="Contoh: PR 01.01, KU 02, UM"
                 value="<?= htmlspecialchars($kategori['kode'] ?? '') ?>"
                 style="text-transform:uppercase; font-weight:700; font-size:15px; letter-spacing:1px; max-width:240px;">
          <span class="form-hint">Kode singkat huruf/angka (maks 20 karakter) yang disematkan pada nomor surat dinas.</span>
        </div>

        <div class="form-group">
          <label for="nama">Nama Lengkap Kategori / Klasifikasi <span class="required">*</span></label>
          <input type="text" id="nama" name="nama" class="form-control"
                 maxlength="100" required
                 placeholder="Contoh: Umum & Tata Usaha, Kepegawaian, Litmas Dewasa"
                 value="<?= htmlspecialchars($kategori['nama'] ?? '') ?>">
          <span class="form-hint">Nama deskriptif untuk mempermudah identifikasi oleh operator.</span>
        </div>

        <div class="form-group">
          <label for="deskripsi">Keterangan / Ruang Lingkup (Opsional)</label>
          <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"
                    placeholder="Contoh: Digunakan untuk surat permohonan, undangan umum, dan administrasi perkantoran rutin..."><?= htmlspecialchars($kategori['deskripsi'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary btn-lg">
            <?= Icon::get('check', '', 18) ?>
            <span><?= $isEdit ? 'Simpan Perubahan' : 'Tambahkan Kategori' ?></span>
          </button>
          <a href="<?= BASE_URL ?>/kategori" class="btn btn-secondary btn-lg">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
