<?php
/**
 * Controller: KategoriController
 */
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/KategoriSurat.php';

class KategoriController extends Controller
{
    private KategoriSurat $model;

    public function __construct()
    {
        $this->model = new KategoriSurat();
    }

    public function index(): void
    {
        $this->view('kategori.index', [
            'title'     => 'Kategori Surat',
            'kategoris' => $this->model->getAll(),
        ]);
    }

    public function create(): void
    {
        $this->view('kategori.form', [
            'title'    => 'Tambah Kategori',
            'kategori' => null,
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('kategori');
        }

        $kode = trim($_POST['kode'] ?? '');
        $nama = trim($_POST['nama'] ?? '');

        if (empty($kode) || empty($nama)) {
            $this->flash('danger', 'Kode dan nama kategori klasifikasi surat wajib diisi.');
            $this->redirect('kategori/create');
        }

        try {
            $this->model->create($_POST);
            $this->flash('success', 'Kategori berhasil ditambahkan.');
            $this->redirect('kategori');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000 || ($e->errorInfo[1] ?? 0) === 1062 || str_contains($e->getMessage(), '1062')) {
                $this->flash('danger', "Kode klasifikasi <strong>" . htmlspecialchars($kode) . "</strong> sudah terdaftar dalam sistem. Silakan gunakan kode lain.");
            } else {
                $this->flash('danger', 'Gagal menambahkan kategori: ' . htmlspecialchars($e->getMessage()));
            }
            $this->redirect('kategori/create');
        }
    }

    public function edit(int $id = 0): void
    {
        if ($id <= 0) {
            $this->flash('danger', 'Data kategori tidak ditemukan.');
            $this->redirect('kategori');
        }
        $kategori = $this->model->getById($id);
        if (!$kategori) {
            $this->flash('danger', 'Data kategori tidak ditemukan.');
            $this->redirect('kategori');
        }
        $this->view('kategori.form', [
            'title'    => 'Edit Kategori',
            'kategori' => $kategori,
        ]);
    }

    public function update(int $id = 0): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('kategori');
        }

        if ($id <= 0) {
            $this->flash('danger', 'Data kategori tidak ditemukan.');
            $this->redirect('kategori');
        }

        $kategori = $this->model->getById($id);
        if (!$kategori) {
            $this->flash('danger', 'Data kategori tidak ditemukan.');
            $this->redirect('kategori');
        }

        $kode = trim($_POST['kode'] ?? '');
        $nama = trim($_POST['nama'] ?? '');

        if (empty($kode) || empty($nama)) {
            $this->flash('danger', 'Kode dan nama kategori klasifikasi surat wajib diisi.');
            $this->redirect('kategori/edit/' . $id);
        }

        try {
            $this->model->update($id, $_POST);
            $this->flash('success', 'Kategori berhasil diperbarui.');
            $this->redirect('kategori');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000 || ($e->errorInfo[1] ?? 0) === 1062 || str_contains($e->getMessage(), '1062')) {
                $this->flash('danger', "Kode klasifikasi <strong>" . htmlspecialchars($kode) . "</strong> sudah digunakan oleh kategori lain.");
            } else {
                $this->flash('danger', 'Gagal memperbarui kategori: ' . htmlspecialchars($e->getMessage()));
            }
            $this->redirect('kategori/edit/' . $id);
        }
    }

    public function delete(int $id = 0): void
    {
        $this->requireAdmin('kategori');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->flash('danger', 'Metode request tidak diizinkan. Penghapusan data harus melalui POST.');
            $this->redirect('kategori');
        }
        if ($id <= 0) {
            $this->flash('danger', 'Data kategori tidak ditemukan.');
            $this->redirect('kategori');
        }
        try {
            $this->model->delete($id);
            $this->flash('success', 'Kategori berhasil dihapus.');
        } catch (PDOException $e) {
            $this->flash('danger', 'Kategori tidak dapat dihapus karena masih digunakan.');
        }
        $this->redirect('kategori');
    }

    public function import(): void
    {
        $this->view('kategori.import', [
            'title' => 'Import Massal Kategori Surat',
        ]);
    }

    public function processImport(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('kategori');
        }

        $rows = [];
        $method = $_POST['import_method'] ?? 'paste';

        if ($method === 'csv' && !empty($_FILES['csv_file']['tmp_name'])) {
            $file = $_FILES['csv_file']['tmp_name'];
            if (($handle = fopen($file, 'r')) !== false) {
                // Read first row to check delimiter and header
                $sample = fgets($handle);
                rewind($handle);
                $delimiter = (strpos($sample, ';') !== false && strpos($sample, ',') === false) ? ';' : ',';

                $isFirst = true;
                while (($data = fgetcsv($handle, 2000, $delimiter)) !== false) {
                    if (empty($data) || (count($data) === 1 && $data[0] === null)) continue;
                    
                    // Skip header row if it contains 'kode'
                    if ($isFirst && isset($data[0]) && stripos(trim($data[0]), 'kode') !== false) {
                        $isFirst = false;
                        continue;
                    }
                    $isFirst = false;

                    $kode = trim($data[0] ?? '');
                    $nama = trim($data[1] ?? '');
                    $desk = trim($data[2] ?? '');

                    if (!empty($kode) && !empty($nama)) {
                        $rows[] = ['kode' => $kode, 'nama' => $nama, 'deskripsi' => $desk];
                    }
                }
                fclose($handle);
            }
        } else {
            // Paste method
            $rawText = trim($_POST['paste_data'] ?? '');
            if (!empty($rawText)) {
                $lines = explode("\n", $rawText);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '') continue;

                    // Detect delimiter
                    if (strpos($line, "\t") !== false) {
                        $parts = explode("\t", $line);
                    } elseif (strpos($line, '|') !== false) {
                        $parts = explode('|', $line);
                        // Clean empty elements from edge pipes
                        $parts = array_values(array_filter(array_map('trim', $parts), fn($p) => $p !== ''));
                    } elseif (strpos($line, ';') !== false) {
                        $parts = explode(';', $line);
                    } else {
                        $parts = explode(',', $line);
                    }

                    $parts = array_map('trim', $parts);
                    if (count($parts) >= 2) {
                        $kode = $parts[0] ?? '';
                        $nama = $parts[1] ?? '';
                        $desk = $parts[2] ?? '';

                        // Skip header line if copied with column names
                        if (stripos($kode, 'kode') !== false && stripos($nama, 'nama') !== false) {
                            continue;
                        }

                        if (!empty($kode) && !empty($nama)) {
                            $rows[] = ['kode' => $kode, 'nama' => $nama, 'deskripsi' => $desk];
                        }
                    }
                }
            }
        }

        if (empty($rows)) {
            $this->flash('warning', 'Tidak ada data kategori yang valid untuk diimpor. Pastikan format kolom berisi minimal Kode dan Nama.');
            $this->redirect('kategori/import');
            return;
        }

        try {
            $result = $this->model->bulkUpsert($rows);
            $msg = "Import massal selesai! <strong>{$result['inserted']}</strong> kategori baru berhasil ditambahkan";
            if ($result['updated'] > 0) {
                $msg .= ", <strong>{$result['updated']}</strong> kategori diperbarui";
            }
            $msg .= '.';
            $this->flash('success', $msg);
            $this->redirect('kategori');
        } catch (Exception $e) {
            $this->flash('danger', 'Gagal memproses import data: ' . $e->getMessage());
            $this->redirect('kategori/import');
        }
    }

    public function templateCsv(): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="template_kategori_surat.csv"');

        $out = fopen('php://output', 'w');
        // Add UTF-8 BOM so Excel opens it with proper encoding
        fputs($out, "\xEF\xBB\xBF");
        fputcsv($out, ['kode', 'nama', 'deskripsi']);
        fputcsv($out, ['PR 01.01', 'Rencana Pembangunan Jangka Panjang', 'Rekaman kegiatan atau peristiwa terkait rencana pembangunan']);
        fputcsv($out, ['KU 01.01', 'Pedoman Administrasi Pelaksanaan Anggaran', 'Pelaksanaan anggaran tahunan']);
        fputcsv($out, ['OT 01.01', 'Organisasi dan Tata Kerja Kementerian', 'Struktur organisasi dan tata laksana dinas']);
        fclose($out);
        exit;
    }
}
