<?php
/**
 * Controller: HomeController – Dashboard utama
 */
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/SuratMasuk.php';
require_once APP_PATH . '/models/SuratKeluar.php';
require_once APP_PATH . '/models/KategoriSurat.php';

class HomeController extends Controller
{
    public function index(): void
    {
        $modelMasuk  = new SuratMasuk();
        $modelKeluar = new SuratKeluar();
        $modelKat    = new KategoriSurat();

        $bulan = (int)date('n');
        $tahun = (int)date('Y');

        $kategoris   = $modelKat->getAll();

        $this->view('home.index', [
            'title'          => 'Dashboard',
            'totalMasuk'     => $modelMasuk->countByMonth($bulan, $tahun),
            'totalKeluar'    => $modelKeluar->countByMonth($bulan, $tahun),
            'totalKategori'  => count($kategoris),
            'kategoris'      => $kategoris,
            'recentMasuk'    => array_slice($modelMasuk->getAll(), 0, 5),
            'recentKeluar'   => array_slice($modelKeluar->getAll(), 0, 5),
            'bulan'          => $bulan,
            'tahun'          => $tahun,
            // Data chart interaktif
            'chartMasuk'     => array_values($modelMasuk->getMonthlyStats($tahun)),
            'chartKeluar'    => array_values($modelKeluar->getMonthlyStats($tahun)),
            'chartTopKat'    => $modelKeluar->getTopKategori($tahun, 6),
        ]);
    }
}
