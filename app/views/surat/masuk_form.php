<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon">
      <?= Icon::get('inbox', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title">Catat Surat Masuk</h1>
      <p class="page-subtitle">Pencatatan naskah surat dinas yang diterima dari instansi atau pihak luar ke dalam buku agenda</p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/suratmasuk" class="btn btn-secondary">
      <?= Icon::get('arrow-left', '', 14) ?>
      <span>Kembali ke Daftar</span>
    </a>
  </div>
</div>

<div style="max-width: 820px; margin: 0 auto;">

  <div class="card">
    <div class="card-body">
      <form action="<?= BASE_URL ?>/suratmasuk/store" method="POST" id="formMasuk">

        <!-- Bagian 1: Waktu Penerimaan -->
        <div class="form-section">
          <div class="form-section-title">
            <?= Icon::get('calendar', 'text-primary', 16) ?>
            <span>1. Waktu Penerimaan Surat</span>
          </div>

          <div class="form-row">
            <div class="form-group col-6">
              <label for="tanggal_terima">Tanggal Diterima di Bapas <span class="required">*</span></label>
              <input type="date" id="tanggal_terima" name="tanggal_terima"
                     class="form-control" required value="<?= date('Y-m-d') ?>">
              <span class="form-hint">Tanggal fisik surat masuk diterima petugas di Bapas.</span>
            </div>
            <div class="form-group col-6">
              <label for="tanggal_surat">Tanggal Surat Asli (Pengirim) <span class="required">*</span></label>
              <input type="date" id="tanggal_surat" name="tanggal_surat" 
              class="form-control" required>
              <span class="form-hint">Tanggal yang tertera pada naskah surat pengirim.</span>
            </div>
          </div>
        </div>

        <!-- Bagian 2: Petugas Penerima -->
        <div class="form-section">
          <div class="form-section-title">
            <?= Icon::get('user-check', 'text-primary', 16) ?>
            <span>2. Petugas Penerima Surat</span>
          </div>

          <div class="form-group">
            <label for="penerima">Nama Petugas Penerima <span class="required">*</span></label>
            <input type="text" id="penerima" name="penerima"
                   class="form-control" required
                   value="<?= htmlspecialchars($_SESSION['user']['nama_lengkap'] ?? 'User A') ?>"
                   placeholder="Contoh: User A / Admin Sisurat">
            <span class="form-hint">💡 Otomatis terisi nama pengguna yang sedang aktif (dapat diubah jika diperlukan).</span>
          </div>
        </div>

        <!-- Bagian 3: Data Pengirim & Naskah -->
        <div class="form-section">
          <div class="form-section-title">
            <?= Icon::get('file-text', 'text-primary', 16) ?>
            <span>3. Data Pengirim & Hal Surat</span>
          </div>

          <div class="form-group">
            <label for="pengirim">Instansi / Asal Surat <span class="required">*</span></label>
            <input type="text" id="pengirim" name="pengirim"
                   class="form-control" required placeholder="Contoh: Rutan Cirebon / Lapas Kelas I Cirebon / Sekda Kuningan">
          </div>

          <div class="form-row">
            <div class="form-group col-6">
              <label for="nomor_surat_asal">Nomor Surat Asli (Pengirim)</label>
              <input type="text" id="nomor_surat_asal" name="nomor_surat_asal"
                     class="form-control" placeholder="Contoh: WP.11.PAS.28.PK.05.03-1244">
              <span class="form-hint">Nomor resmi yang tertera pada surat dari instansi asal.</span>
            </div>
            <div class="form-group col-6">
              <label for="lampiran">Jumlah Lampiran Berkas</label>
              <input type="text" id="lampiran" name="lampiran"
                     class="form-control" placeholder="Contoh: 1 Berkas / 2 Lembar / -">
            </div>
          </div>

          <div class="form-group">
            <label for="perihal">Hal / Isi Ringkas Surat <span class="required">*</span></label>
            <input type="text" id="perihal" name="perihal"
                   class="form-control" required maxlength="255" placeholder="Contoh: Penghadapan napi PB an Wudsiin als atung Bin Tamtui">
            <span class="form-hint">Maksimal 255 karakter.</span>
          </div>
        </div>

        <!-- Bagian 4: Disposisi & Catatan -->
        <div class="form-section">
          <div class="form-section-title">
            <?= Icon::get('bookmark', 'text-primary', 16) ?>
            <span>4. Disposisi / Keterangan</span>
          </div>

          <div class="form-group">
            <label for="keterangan">Keterangan / Tujuan Disposisi</label>
            <textarea id="keterangan" name="keterangan" class="form-control" rows="3"
                      placeholder="Contoh: BKD, TU/Umum, atau arahan disposisi pimpinan lainnya..."></textarea>
            <span class="form-hint">Keterangan ini dicantumkan pada buku agenda dan lembar disposisi cetak.</span>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
          <button type="submit" class="btn btn-primary btn-lg">
            <?= Icon::get('check', '', 18) ?>
            <span>Simpan Surat Masuk</span>
          </button>
          <a href="<?= BASE_URL ?>/suratmasuk" class="btn btn-secondary btn-lg">Batal</a>
        </div>
      </form>
    </div>
  </div>

</div>
