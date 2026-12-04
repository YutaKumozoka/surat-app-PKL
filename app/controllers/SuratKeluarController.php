<?php
/**
 * Controller: SuratKeluarController
 */
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/SuratKeluar.php';
require_once APP_PATH . '/models/KategoriSurat.php';
require_once APP_PATH . '/models/NomorSurat.php';

class SuratKeluarController extends Controller
{
    private SuratKeluar   $model;
    private KategoriSurat $modelKat;
    private NomorSurat    $modelNomor;

    public function __construct()
    {
        $this->model      = new SuratKeluar();
        $this->modelKat   = new KategoriSurat();
        $this->modelNomor = new NomorSurat();
    }

    public function index(): void
    {
        $filter = [
            'kategori_id' => $_GET['kategori_id'] ?? '',
            'bulan'       => $_GET['bulan'] ?? '',
            'tahun'       => $_GET['tahun'] ?? '',
            'q'           => $_GET['q'] ?? '',
            'sort'        => $_GET['sort'] ?? 'kode',
        ];
        $this->view('surat.keluar_index', [
            'title'     => 'Buku Surat Keluar',
            'surats'    => $this->model->getAll($filter),
            'kategoris' => $this->modelKat->getAll(),
            'filter'    => $filter,
        ]);
    }

    public function create(): void
    {
        $kategoris    = $this->modelKat->getAll();
        $bulan        = (int)date('n');
        $tahun        = (int)date('Y');
        $previewNomor = '';
        if (!empty($kategoris)) {
            $previewNomor = $this->modelNomor->preview('keluar', $kategoris[0]['id'], $bulan, $tahun);
        }
        $this->view('surat.keluar_form', [
            'title'        => 'Buat Surat Keluar',
            'kategoris'    => $kategoris,
            'previewNomor' => $previewNomor,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('suratkeluar');
        }

        $kategoriId = (int)($_POST['kategori_id'] ?? 0);
        if ($kategoriId <= 0) {
            $this->flash('danger', 'Kategori / kode klasifikasi surat wajib dipilih.');
            $this->redirect('suratkeluar/create');
        }

        $kategori = $this->modelKat->getById($kategoriId);
        if (!$kategori) {
            $this->flash('danger', 'Kategori klasifikasi surat yang dipilih tidak ditemukan.');
            $this->redirect('suratkeluar/create');
        }

        $tgl   = !empty($_POST['tanggal_surat']) ? $_POST['tanggal_surat'] : date('Y-m-d');
        $bulan = (int)date('n', strtotime($tgl));
        $tahun = (int)date('Y', strtotime($tgl));

        $perihal = trim($_POST['perihal'] ?? '');
        if (empty($perihal)) {
            $perihal = $kategori['nama'] ?? 'Surat Dinas';
        }
        if (mb_strlen($perihal) > 255) {
            $perihal = mb_substr($perihal, 0, 255);
        }

        $isiRingkas = trim($_POST['isi_ringkas'] ?? '');
        if (empty($isiRingkas)) {
            $isiRingkas = $perihal;
        }

        try {
            $nomorSurat = $this->modelNomor->generate('keluar', $kategoriId, $bulan, $tahun);
            $nomorUrut  = (int)explode('/', $nomorSurat)[0];

            $this->model->create([
                'nomor_urut'   => $nomorUrut,
                'nomor_surat'  => $nomorSurat,
                'kategori_id'  => $kategoriId,
                'nama_pengguna'=> trim($_POST['nama_pengguna'] ?? ''),
                'tanggal_surat'=> $tgl,
                'penerima'     => trim($_POST['penerima'] ?? ''),
                'perihal'      => $perihal,
                'isi_ringkas'  => $isiRingkas,
                'lampiran'     => trim($_POST['lampiran'] ?? ''),
                'keterangan'   => trim($_POST['keterangan'] ?? ''),
                'bulan'        => $bulan,
                'tahun'        => $tahun,
            ]);

            $this->flash('success', "Surat keluar berhasil dibuat dengan nomor: <strong>{$nomorSurat}</strong>");
            $this->redirect('suratkeluar');
        } catch (Throwable $e) {
            $this->flash('danger', 'Gagal menerbitkan surat keluar: ' . htmlspecialchars($e->getMessage()));
            $this->redirect('suratkeluar/create');
        }
    }

    public function detail(int $id = 0): void
    {
        if ($id <= 0) {
            $this->flash('danger', 'Data surat keluar tidak ditemukan.');
            $this->redirect('suratkeluar');
        }
        $surat = $this->model->getById($id);
        if (!$surat) {
            $this->flash('danger', 'Data surat keluar tidak ditemukan.');
            $this->redirect('suratkeluar');
        }
        $this->view('surat.keluar_detail', [
            'title' => 'Detail Surat Keluar',
            'surat' => $surat,
        ]);
    }

    public function cetak(int $id = 0): void
    {
        if ($id <= 0) {
            $this->flash('danger', 'Data surat keluar tidak ditemukan.');
            $this->redirect('suratkeluar');
        }
        $surat = $this->model->getById($id);
        if (!$surat) {
            $this->flash('danger', 'Data surat keluar tidak ditemukan.');
            $this->redirect('suratkeluar');
        }
        $this->viewRaw('surat.keluar_cetak', [
            'title' => 'Cetak Surat - ' . $surat['nomor_surat'],
            'surat' => $surat,
        ]);
    }

    public function docx(int $id = 0): void
    {
        if ($id <= 0) {
            $this->flash('danger', 'Data surat keluar tidak ditemukan.');
            $this->redirect('suratkeluar');
        }
        $surat = $this->model->getById($id);
        if (!$surat) {
            $this->flash('danger', 'Data surat keluar tidak ditemukan.');
            $this->redirect('suratkeluar');
        }

        require_once APP_PATH . '/core/DocxGenerator.php';
        $tempFile = DocxGenerator::generate($surat);

        $nomorBersih = preg_replace('/[^a-zA-Z0-9_-]/', '_', $surat['nomor_surat']);
        $filename    = "Surat_Keluar_{$nomorBersih}.docx";

        header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document");
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header("Content-Length: " . filesize($tempFile));
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Pragma: public");

        readfile($tempFile);
        @unlink($tempFile);
        exit;
    }

    public function word(int $id = 0): void
    {
        $this->docx($id);
    }

    public function delete(int $id = 0): void
    {
        $this->requireAdmin('suratkeluar');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->flash('danger', 'Metode request tidak diizinkan. Penghapusan data harus melalui POST.');
            $this->redirect('suratkeluar');
        }
        if ($id <= 0) {
            $this->flash('danger', 'Data surat keluar tidak ditemukan.');
            $this->redirect('suratkeluar');
        }
        $surat = $this->model->getById($id);
        if ($surat) {
            $this->model->delete($id);
            $this->modelNomor->syncCounter('keluar', (int)$surat['kategori_id'], (int)$surat['bulan'], (int)$surat['tahun']);
            $this->flash('success', "Surat keluar <strong>{$surat['nomor_surat']}</strong> berhasil dihapus. Urutan nomor telah disesuaikan kembali.");
        } else {
            $this->flash('danger', 'Data surat keluar tidak ditemukan.');
        }
        $this->redirect('suratkeluar');
    }

    /** AJAX: preview nomor berdasarkan kategori & tanggal */
    public function previewNomor(): void
    {
        header('Content-Type: application/json');
        $kategoriId = (int)($_GET['kategori_id'] ?? 0);
        $tgl        = $_GET['tanggal'] ?? date('Y-m-d');
        $bulan      = (int)date('n', strtotime($tgl));
        $tahun      = (int)date('Y', strtotime($tgl));
        $nomor = $this->modelNomor->preview('keluar', $kategoriId, $bulan, $tahun);
        $urut  = sprintf('%03d', (int)explode('/', $nomor)[0]);
        echo json_encode(['nomor' => $nomor, 'urut' => $urut]);
        exit;
    }
}
