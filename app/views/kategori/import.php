<div class="page-header">
  <div class="page-header-title">
    <div class="page-header-icon" style="background:#f5f3ff; color:#7c3aed;">
      <?= Icon::get('upload', '', 24) ?>
    </div>
    <div>
      <h1 class="page-title">Import Massal Kategori Surat</h1>
      <p class="page-subtitle">Tambahkan puluhan hingga ratusan kode klasifikasi sekaligus melalui copy-paste tabel atau upload file CSV</p>
    </div>
  </div>
  <div class="page-header-actions">
    <a href="<?= BASE_URL ?>/kategori" class="btn btn-secondary">
      <?= Icon::get('arrow-left', '', 14) ?>
      <span>Kembali ke Kategori</span>
    </a>
  </div>
</div>

<div style="max-width: 900px; margin: 0 auto;">

  <!-- Tab Selector -->
  <div style="display:flex; gap:10px; margin-bottom: 20px;">
    <button type="button" class="btn btn-primary" id="tabBtnPaste" onclick="switchImportTab('paste')">
      <?= Icon::get('copy', '', 15) ?>
      <span>Salin-Tempel (Copy-Paste dari Excel / Tabel)</span>
    </button>
    <button type="button" class="btn btn-secondary" id="tabBtnCsv" onclick="switchImportTab('csv')">
      <?= Icon::get('file-text', '', 15) ?>
      <span>Upload File CSV / Excel</span>
    </button>
  </div>

  <!-- Form Import -->
  <form action="<?= BASE_URL ?>/kategori/processImport" method="POST" enctype="multipart/form-data" id="importForm">
    <input type="hidden" name="import_method" id="importMethod" value="paste">

    <!-- TAB 1: PASTE DATA -->
    <div id="tabContentPaste" class="card">
      <div class="card-header" style="justify-content: space-between;">
        <div class="card-title-group">
          <?= Icon::get('copy', 'text-primary', 18) ?>
          <h2 class="card-title">Metode 1: Salin-Tempel dari Excel / Tabel Word</h2>
        </div>
        <span class="badge badge-primary">Paling Cepat</span>
      </div>
      <div class="card-body">
        
        <div style="background:#f8fafc; border:1px solid var(--border); border-radius:var(--radius-md); padding:14px 16px; margin-bottom:18px; font-size:13.5px; line-height:1.6; color:var(--text-main);">
          <strong>💡 Cara Mudah:</strong>
          <ol style="margin: 6px 0 0 18px; padding: 0;">
            <li>Buka dokumen Excel, Word, atau teks yang berisi daftar klasifikasi Anda.</li>
            <li>Blok baris tabel yang ingin dimasukkan lalu salin (<strong>Ctrl + C</strong>).</li>
            <li>Tempelkan (<strong>Ctrl + V</strong>) ke dalam kotak teks di bawah ini.</li>
          </ol>
          <div style="margin-top: 8px; font-size:12.5px; color:var(--text-muted);">
            Sistem secara otomatis mendeteksi pemisah Tab dari Excel atau pemisah tanda garis tegak (<code>|</code>). Kolom yang dibaca adalah: <strong>Kolom 1: Kode</strong>, <strong>Kolom 2: Nama Klasifikasi</strong>, <strong>Kolom 3: Deskripsi / Ruang Lingkup (Opsional)</strong>.
          </div>
        </div>

        <div class="form-group">
          <label for="paste_data" style="display:flex; justify-content:space-between; align-items:center;">
            <span>Tempelkan Baris Data di Sini <span class="required">*</span></span>
            <span id="pasteCounter" class="badge badge-neutral" style="font-weight:600;">0 baris terdeteksi</span>
          </label>
          <textarea name="paste_data" id="paste_data" class="form-control font-mono" rows="10"
                    placeholder="Contoh format:
PR 05.03 | Rapat Kerja Unit Utama	| Penyusunan bahan rapat kerja unit utama
PR 05.04 | Rapat Kerja Tingkat Kantor Wilayah |Penyusunan bahan rapat kantor wilayah
KU 01.01 | Pedoman Pelaksanaan Anggaran | Langkah pelaksanaan anggaran tahunan"
                    style="font-size: 13px; line-height: 1.5; white-space: pre;"></textarea>
        </div>

        <!-- Live Preview Box -->
        <div id="livePreviewContainer" style="display: none; margin-top: 18px;">
          <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
            <strong style="font-size:13.5px; color:var(--text-main);">Pratinjau Hasil Pembacaan Data:</strong>
            <span id="previewCountBadge" class="badge badge-success">0 Data Siap Diimpor</span>
          </div>
          <div style="max-height: 240px; overflow-y: auto; border:1px solid var(--border); border-radius:var(--radius-md);">
            <table class="table" style="font-size: 12.5px; margin: 0;">
              <thead>
                <tr style="background:#f8fafc; position:sticky; top:0; z-index:1;">
                  <th width="40">No</th>
                  <th width="120">Kode</th>
                  <th>Nama Klasifikasi</th>
                  <th>Deskripsi</th>
                </tr>
              </thead>
              <tbody id="previewTableBody">
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>

    <!-- TAB 2: CSV UPLOAD -->
    <div id="tabContentCsv" class="card" style="display: none;">
      <div class="card-header" style="justify-content: space-between;">
        <div class="card-title-group">
          <?= Icon::get('file-text', 'text-primary', 18) ?>
          <h2 class="card-title">Metode 2: Upload File CSV / Spreadsheet</h2>
        </div>
        <a href="<?= BASE_URL ?>/kategori/templateCsv" class="btn btn-sm btn-secondary" title="Unduh format file .csv">
          <?= Icon::get('download', '', 14) ?>
          <span>Unduh Template CSV</span>
        </a>
      </div>
      <div class="card-body">
        
        <div style="background:#f8fafc; border:1px solid var(--border); border-radius:var(--radius-md); padding:14px 16px; margin-bottom:18px; font-size:13.5px; line-height:1.6; color:var(--text-main);">
          <strong>📄 Petunjuk Penggunaan CSV:</strong>
          <p style="margin: 4px 0 0 0;">
            Gunakan template yang disediakan atau pastikan baris pertama (header) berisikan kolom: <code>kode, nama, deskripsi</code>. Simpan berkas Excel Anda dengan tipe format <strong>CSV (Comma delimited) (*.csv)</strong>.
          </p>
        </div>

        <div class="form-group">
          <label for="csv_file">Pilih Berkas CSV <span class="required">*</span></label>
          <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv,text/csv">
          <span class="form-hint">Maksimal ukuran file: 5MB (.csv).</span>
        </div>

      </div>
    </div>

    <!-- Submit Action -->
    <div class="form-actions" style="margin-top: 20px;">
      <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
        <?= Icon::get('check', '', 18) ?>
        <span>Proses & Simpan Semua Kategori</span>
      </button>
      <a href="<?= BASE_URL ?>/kategori" class="btn btn-secondary btn-lg">Batal</a>
    </div>

  </form>

</div>

<script>
function switchImportTab(type) {
  const isPaste = type === 'paste';
  document.getElementById('importMethod').value = type;
  document.getElementById('tabContentPaste').style.display = isPaste ? 'block' : 'none';
  document.getElementById('tabContentCsv').style.display = isPaste ? 'none' : 'block';

  document.getElementById('tabBtnPaste').className = isPaste ? 'btn btn-primary' : 'btn btn-secondary';
  document.getElementById('tabBtnCsv').className = isPaste ? 'btn btn-secondary' : 'btn btn-primary';
}

(function () {
  const pasteEl = document.getElementById('paste_data');
  const counterEl = document.getElementById('pasteCounter');
  const previewBox = document.getElementById('livePreviewContainer');
  const previewTbody = document.getElementById('previewTableBody');
  const previewBadge = document.getElementById('previewCountBadge');

  function parsePaste(text) {
    if (!text.trim()) return [];
    const lines = text.split('\n');
    const rows = [];

    lines.forEach(line => {
      line = line.trim();
      if (!line) return;

      let parts = [];
      if (line.includes('\t')) {
        parts = line.split('\t');
      } else if (line.includes('|')) {
        parts = line.split('|').map(p => p.trim()).filter(p => p !== '');
      } else if (line.includes(';')) {
        parts = line.split(';');
      } else {
        parts = line.split(',');
      }

      parts = parts.map(p => p.trim());
      if (parts.length >= 2) {
        const kode = parts[0] || '';
        const nama = parts[1] || '';
        const desk = parts[2] || '';

        // Ignore header if pasted
        if (kode.toLowerCase().includes('kode') && nama.toLowerCase().includes('nama')) {
          return;
        }

        if (kode && nama) {
          rows.push({ kode, nama, desk });
        }
      }
    });

    return rows;
  }

  function updateLivePreview() {
    const rows = parsePaste(pasteEl.value);
    counterEl.textContent = rows.length + ' baris valid';

    if (rows.length === 0) {
      previewBox.style.display = 'none';
      return;
    }

    previewBox.style.display = 'block';
    previewBadge.textContent = rows.length + ' Kategori Siap Disimpan';

    let html = '';
    // Show maximum first 50 rows in preview for snappy performance
    const previewRows = rows.slice(0, 50);
    previewRows.forEach((r, idx) => {
      html += `<tr>
        <td style="color:var(--text-muted);">${idx + 1}</td>
        <td><span class="code-badge font-mono" style="font-weight:700; color:#4338ca;">${escapeHtml(r.kode)}</span></td>
        <td><strong>${escapeHtml(r.nama)}</strong></td>
        <td style="color:var(--text-muted);">${escapeHtml(r.desk || '-')}</td>
      </tr>`;
    });

    if (rows.length > 50) {
      html += `<tr><td colspan="4" style="text-align:center; color:var(--text-muted); font-style:italic;">... dan ${rows.length - 50} baris lainnya</td></tr>`;
    }

    previewTbody.innerHTML = html;
  }

  function escapeHtml(str) {
    if (!str) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  pasteEl.addEventListener('input', updateLivePreview);
  pasteEl.addEventListener('paste', () => setTimeout(updateLivePreview, 50));
})();
</script>
