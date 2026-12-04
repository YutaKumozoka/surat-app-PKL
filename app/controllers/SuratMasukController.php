<?php
/**
 * Controller: SuratMasukController
 */
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/SuratMasuk.php';
require_once APP_PATH . '/models/KategoriSurat.php';
require_once APP_PATH . '/models/NomorSurat.php';

class SuratMasukController extends Controller
{
    private SuratMasuk   $model;
    private NomorSurat    $modelNomor;

    public function __construct()
    {
        $this->model      = new SuratMasuk();
        $this->modelNomor = new NomorSurat();
    }

    public function index(): void
    {
        $filter = [
            'bulan' => $_GET['bulan'] ?? '',
            'tahun' => $_GET['tahun'] ?? '',
            'q'     => $_GET['q'] ?? '',
        ];
        $this->view('surat.masuk_index', [
            'title'  => 'Buku Surat Masuk',
            'surats' => $this->model->getAll($filter),
            'filter' => $filter,
        ]);
    }

    public function create(): void
    {
        $this->view('surat.masuk_form', [
            'title' => 'Catat Surat Masuk',
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('suratmasuk');
        }
        $tgl   = $_POST['tanggal_terima'] ?? date('Y-m-d');
        $bulan = (int)date('n', strtotime($tgl));
        $tahun = (int)date('Y', strtotime($tgl));

        // Default penerima sesuai pengguna yang sedang login
        $defaultPenerima = $_SESSION['user']['nama_lengkap'] ?? 'User A';
        $penerima = trim($_POST['penerima'] ?? '') !== '' ? trim($_POST['penerima']) : $defaultPenerima;

        $perihal = trim($_POST['perihal'] ?? '');
        if (mb_strlen($perihal) > 255) {
            $perihal = mb_substr($perihal, 0, 255);
        }

        try {
            $nomorSurat = $this->modelNomor->generate('masuk', 0, $bulan, $tahun);
            $nomorUrut  = (int)explode('/', $nomorSurat)[0];

            $this->model->create([
                'nomor_urut'       => $nomorUrut,
                'nomor_surat'      => $nomorSurat,
                'kategori_id'      => null,
                'tanggal_terima'   => $tgl,
                'tanggal_surat'    => $_POST['tanggal_surat'] ?? '',
                'nomor_surat_asal' => $_POST['nomor_surat_asal'] ?? '',
                'pengirim'         => $_POST['pengirim'] ?? '',
                'penerima'         => $penerima,
                'perihal'          => $perihal,
                'lampiran'         => $_POST['lampiran'] ?? '',
                'keterangan'       => $_POST['keterangan'] ?? '',
                'bulan'            => $bulan,
                'tahun'            => $tahun,
            ]);

            $pengirimSafe = htmlspecialchars($_POST['pengirim'] ?? 'instansi luar');
            $this->flash('success', "Surat masuk dari <strong>{$pengirimSafe}</strong> berhasil dicatat ke dalam buku agenda.");
            $this->redirect('suratmasuk');
        } catch (Throwable $e) {
            $this->flash('danger', 'Gagal mencatat surat masuk: ' . htmlspecialchars($e->getMessage()));
            $this->redirect('suratmasuk/create');
        }
    }

    public function detail(int $id = 0): void
    {
        if ($id <= 0) {
            $this->flash('danger', 'Data surat masuk tidak ditemukan.');
            $this->redirect('suratmasuk');
        }
        $surat = $this->model->getById($id);
        if (!$surat) {
            $this->flash('danger', 'Data surat masuk tidak ditemukan.');
            $this->redirect('suratmasuk');
        }
        $this->view('surat.masuk_detail', [
            'title' => 'Detail Surat Masuk',
            'surat' => $surat,
        ]);
    }

    public function cetak(int $id = 0): void
    {
        if ($id <= 0) {
            $this->flash('danger', 'Data surat masuk tidak ditemukan.');
            $this->redirect('suratmasuk');
        }
        $surat = $this->model->getById($id);
        if (!$surat) {
            $this->flash('danger', 'Data surat masuk tidak ditemukan.');
            $this->redirect('suratmasuk');
        }
        $this->viewRaw('surat.masuk_cetak', [
            'title' => 'Cetak Lembar Disposisi - ' . $surat['nomor_surat'],
            'surat' => $surat,
        ]);
    }

    public function delete(int $id = 0): void
    {
        $this->requireAdmin('suratmasuk');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->flash('danger', 'Metode request tidak diizinkan. Penghapusan data harus melalui POST.');
            $this->redirect('suratmasuk');
        }
        if ($id <= 0) {
            $this->flash('danger', 'Data surat masuk tidak ditemukan.');
            $this->redirect('suratmasuk');
        }
        $surat = $this->model->getById($id);
        if ($surat) {
            $this->model->delete($id);
            $this->modelNomor->syncCounter('masuk', 0, (int)$surat['bulan'], (int)$surat['tahun']);
            $this->flash('success', "Surat masuk <strong>{$surat['nomor_surat']}</strong> berhasil dihapus. Urutan nomor telah disesuaikan kembali.");
        } else {
            $this->flash('danger', 'Data surat masuk tidak ditemukan.');
        }
        $this->redirect('suratmasuk');
    }

    /** AJAX: preview nomor berdasarkan tanggal terima */
    public function previewNomor(): void
    {
        header('Content-Type: application/json');
        $tgl   = $_GET['tanggal'] ?? date('Y-m-d');
        $bulan = (int)date('n', strtotime($tgl));
        $tahun = (int)date('Y', strtotime($tgl));
        $nomor = $this->modelNomor->preview('masuk', 0, $bulan, $tahun);
        echo json_encode(['nomor' => $nomor]);
        exit;
    }
}
