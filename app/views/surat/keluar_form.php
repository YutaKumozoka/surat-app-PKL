<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon" style="background:var(--success-light); color:var(--success);">
      <?= Icon::get('send', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title">Ambil Nomor Surat Keluar</h1>
      <p class="page-subtitle">Penerbitan nomor surat otomatis dan pencatatan staf yang menggunakan nomor</p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/suratkeluar" class="btn btn-secondary">
      <?= Icon::get('arrow-left', '', 14) ?>
      <span>Kembali ke Daftar</span>
    </a>
  </div>
</div>

<div style="max-width: 760px; margin: 0 auto;">

  <!-- Live Nomor Preview Box -->
  <div class="nomor-preview-box" style="border-color:#a7f3d0; background:linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);">
    <div class="preview-box-header">
      <div class="preview-badge-status" style="color:var(--success);">
        <span class="preview-badge-dot" style="background:var(--success);"></span>
        <span>Nomor Urut Surat yang Akan Diberikan</span>
      </div>
      <span style="font-size: 11.5px; color: var(--text-muted); font-weight: 500;">Reset otomatis tiap awal tahun (1 Januari)</span>
    </div>
    <div class="preview-code-wrap">
      <span id="previewNomor" class="preview-code-display" style="border-color:#a7f3d0; color:#065f46; font-size: 22px; font-weight: 800;"><?= htmlspecialchars(sprintf('%03d', (int)explode('/', $previewNomor)[0])) ?></span>
      <button type="button" class="btn btn-sm btn-secondary" onclick="copyToClipboard(document.getElementById('previewNomor').textContent, 'Nomor Urut Surat')" title="Salin Nomor Urut">
        <?= Icon::get('copy', '', 14) ?>
        <span>Salin</span>
      </button>
    </div>
    <p class="preview-box-desc" style="color:#047857;">
      ℹ️ Nomor urut dihitung otomatis per kode klasifikasi untuk periode tahun berjalan.
      <span style="display:block; margin-top:5px; font-size:12px; color:var(--text-muted);">
        Format lengkap naskah dinas: <code id="previewFull" style="font-weight:700; color:#065f46;"><?= htmlspecialchars($previewNomor) ?></code>
      </span>
    </p>
  </div>

  <div class="card">
    <div class="card-body">
      <form action="<?= BASE_URL ?>/suratkeluar/store" method="POST">

        <!-- 1. Waktu & Kategori -->
        <div class="form-section">
          <div class="form-section-title">
            <?= Icon::get('calendar', 'text-success', 16) ?>
            <span>1. Waktu & Klasifikasi Nomor</span>
          </div>

          <div class="form-row">
            <div class="form-group col-6">
              <label for="tanggal_surat">Tanggal Surat / Pengambilan <span class="required">*</span></label>
              <input type="date" id="tanggal_surat" name="tanggal_surat"
                     class="form-control" required value="<?= date('Y-m-d') ?>">
              <span class="form-hint">Tanggal resmi nomor surat dikeluarkan.</span>
            </div>
            <div class="form-group col-6">
              <label for="kategori_id">Kategori / Kode Klasifikasi <span class="required">*</span></label>
              <select id="kategori_id" name="kategori_id" class="form-control searchable-select" required>
                <?php foreach ($kategoris as $k): ?>
                  <option value="<?= $k['id'] ?>" data-kode="<?= htmlspecialchars($k['kode']) ?>" data-nama="<?= htmlspecialchars($k['nama']) ?>"><?= htmlspecialchars($k['kode'] . ' – ' . $k['nama']) ?></option>
                <?php endforeach; ?>
              </select>
              <span class="form-hint">Cari atau pilih kode klasifikasi surat (contoh: <code>UM.03.07</code> / <code>PK.06.01</code>).</span>
            </div>
          </div>
        </div>

        <!-- 2. Pengelola & Data Surat Keluar -->
        <div class="form-section">
          <div class="form-section-title">
            <?= Icon::get('user', 'text-success', 16) ?>
            <span>2. Pengelola & Data Naskah Surat Keluar</span>
          </div>

          <!-- PENGELOLA (User A, User B, User C) -->
          <div class="form-group">
            <label for="nama_pengguna">Pengelola (Pembuat Surat) <span class="required">*</span></label>
            <input type="text" id="nama_pengguna" name="nama_pengguna"
                   class="form-control" required 
                   value="<?= htmlspecialchars($_SESSION['user']['nama_lengkap'] ?? 'User A') ?>"
                   placeholder="Contoh: Petugas A / Petugas B / Petugas C">
            <span class="form-hint">💡 Otomatis terisi nama user yang sedang login (dapat disesuaikan jika membuatkan untuk staf lain).</span>
          </div>

          <!-- TUJUAN SURAT (Ditulis manual) -->
          <div class="form-group">
            <label for="penerima">Tujuan Surat <span class="required">*</span></label>
            <input type="text" id="penerima" name="penerima"
                   class="form-control" required placeholder="Contoh: Lapas Cirebon / Lapas Kuningan / Ybs / Sekda Kuningan">
            <span class="form-hint">Instansi, lembaga, atau pihak tujuan surat (ditulis manual).</span>
          </div>

          <!-- HAL SURAT (Ditulis manual saat ambil nomor) -->
          <div class="form-group">
            <label for="perihal">Hal Surat <span class="required">*</span></label>
            <input type="text" id="perihal" name="perihal"
                   class="form-control" required maxlength="255" placeholder="Contoh: Undangan Rapat / Permohonan Litmas / Penyusunan Program">
            <span class="form-hint">Hal pokok naskah dinas (dapat diketik manual bebas atau otomatis mengikuti nama kategori).</span>
          </div>

          <!-- ISI RINGKAS (Textarea yang dapat diperlebar/ditarik) -->
          <div class="form-group">
            <label for="isi_ringkas">Isi Ringkas Surat <span class="required">*</span></label>
            <textarea id="isi_ringkas" name="isi_ringkas" class="form-control" rows="4" required
                      style="resize: vertical; min-height: 90px;"
                      placeholder="Contoh: ST an Puri untuk Litmas CB an. Saeful Barkah Bin Nana Mulyana..."></textarea>
            <span class="form-hint">Pokok inti atau uraian ringkas naskah surat dinas (bidang teks dapat diperlebar/ditarik ke bawah).</span>
          </div>

          <!-- KETERANGAN / SEKSI (Ditukar menjadi input 1 baris) -->
          <div class="form-group">
            <label for="keterangan">Keterangan / Seksi</label>
            <input type="text" id="keterangan" name="keterangan" class="form-control"
                   placeholder="Contoh: BKD, TU/Umum, TU, dsb...">
            <span class="form-hint">Catatan seksi pengelola atau keterangan tambahan lainnya (opsional, hanya tercatat di sistem/buku agenda).</span>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
          <button type="submit" class="btn btn-success btn-lg">
            <?= Icon::get('check', '', 18) ?>
            <span>Simpan & Ambil Nomor</span>
          </button>
          <a href="<?= BASE_URL ?>/suratkeluar" class="btn btn-secondary btn-lg">Batal</a>
        </div>
      </form>
    </div>
  </div>

</div>

<script>
(function () {
  const base      = '<?= BASE_URL ?>';
  const katEl     = document.getElementById('kategori_id');
  const tglEl     = document.getElementById('tanggal_surat');
  const previewEl = document.getElementById('previewNomor');
  const perihalEl = document.getElementById('perihal');
  
  function fetchPreview() {
    const katId = katEl.value;
    const tgl   = tglEl.value;
    if (!katId || !tgl) return;
    previewEl.style.opacity = '0.5';
    fetch(`${base}/suratkeluar/previewNomor?kategori_id=${katId}&tanggal=${tgl}`)
      .then(r => r.json())
      .then(d => { 
        previewEl.textContent = d.urut || d.nomor; 
        const fullEl = document.getElementById('previewFull');
        if (fullEl && d.nomor) fullEl.textContent = d.nomor;
        previewEl.style.opacity = '1';
      })
      .catch(() => {
        previewEl.style.opacity = '1';
      });
  }

  katEl.addEventListener('change', function () {
    fetchPreview();
    updateHalFromCategory();
  });
  tglEl.addEventListener('change', fetchPreview);

  // Inisialisasi awal Hal jika masih kosong
  updateHalFromCategory();
})();
</script>
