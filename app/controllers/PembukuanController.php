<?php
/**
 * Controller: PembukuanController
 * Mengelola buku agenda terpadu persuratan (Surat Masuk & Surat Keluar)
 */
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/Pembukuan.php';
require_once APP_PATH . '/models/KategoriSurat.php';

class PembukuanController extends Controller
{
    private Pembukuan $modelPembukuan;
    private KategoriSurat $modelKategori;

    public function __construct()
    {
        $this->modelPembukuan = new Pembukuan();
        $this->modelKategori  = new KategoriSurat();
    }

    public function index(): void
    {
        $filter = [
            'kategori_id' => !empty($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : '',
            'tipe'        => !empty($_GET['tipe']) ? trim($_GET['tipe']) : '',
            'bulan'       => !empty($_GET['bulan']) ? (int)$_GET['bulan'] : '',
            'tahun'       => !empty($_GET['tahun']) ? (int)$_GET['tahun'] : '',
            'q'           => !empty($_GET['q']) ? trim($_GET['q']) : '',
        ];

        $items      = $this->modelPembukuan->getAll($filter);
        $kategoris  = $this->modelKategori->getAll();
        $stats      = $this->modelPembukuan->getStats($items);

        // Kategori aktif yang sedang difilter (jika ada)
        $selectedKategori = null;
        if (!empty($filter['kategori_id'])) {
            $selectedKategori = $this->modelKategori->getById($filter['kategori_id']);
        }

        $this->view('pembukuan.index', [
            'title'            => 'Buku Agenda & Pembukuan',
            'items'            => $items,
            'kategoris'        => $kategoris,
            'filter'           => $filter,
            'stats'            => $stats,
            'selectedKategori' => $selectedKategori,
        ]);
    }

    public function cetak(): void
    {
        $filter = [
            'kategori_id' => !empty($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : '',
            'tipe'        => !empty($_GET['tipe']) ? trim($_GET['tipe']) : '',
            'bulan'       => !empty($_GET['bulan']) ? (int)$_GET['bulan'] : '',
            'tahun'       => !empty($_GET['tahun']) ? (int)$_GET['tahun'] : '',
            'q'           => !empty($_GET['q']) ? trim($_GET['q']) : '',
        ];

        $items      = $this->modelPembukuan->getAll($filter);
        $stats      = $this->modelPembukuan->getStats($items);

        $selectedKategori = null;
        if (!empty($filter['kategori_id'])) {
            $selectedKategori = $this->modelKategori->getById($filter['kategori_id']);
        }

        $this->viewRaw('pembukuan.cetak', [
            'title'            => 'Cetak Buku Agenda Persuratan',
            'items'            => $items,
            'filter'           => $filter,
            'stats'            => $stats,
            'selectedKategori' => $selectedKategori,
        ]);
    }
}
