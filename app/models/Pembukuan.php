<?php
/**
 * Model: Pembukuan
 * Mengelola buku agenda terpadu (Surat Masuk & Surat Keluar)
 */
require_once APP_PATH . '/core/Model.php';

class Pembukuan extends Model
{
    public function getAll(array $filter = []): array
    {
        $baseSql = "
            SELECT 
                'masuk' AS tipe,
                sm.id,
                sm.nomor_urut,
                sm.nomor_surat,
                sm.kategori_id,
                COALESCE(ks.kode, '-') AS kode_kategori,
                COALESCE(ks.nama, 'Surat Masuk') AS nama_kategori,
                sm.tanggal_terima AS tanggal,
                sm.tanggal_surat AS tanggal_naskah,
                sm.pengirim AS pihak_terkait,
                COALESCE(sm.penerima, '-') AS nama_pengguna,
                sm.perihal,
                sm.lampiran,
                sm.keterangan,
                sm.bulan,
                sm.tahun,
                sm.created_at
            FROM surat_masuk sm
            LEFT JOIN kategori_surat ks ON ks.id = sm.kategori_id

            UNION ALL

            SELECT 
                'keluar' AS tipe,
                sk.id,
                sk.nomor_urut,
                sk.nomor_surat,
                sk.kategori_id,
                ks.kode AS kode_kategori,
                ks.nama AS nama_kategori,
                sk.tanggal_surat AS tanggal,
                sk.tanggal_surat AS tanggal_naskah,
                COALESCE(sk.penerima, '-') AS pihak_terkait,
                COALESCE(sk.nama_pengguna, '-') AS nama_pengguna,
                sk.perihal,
                sk.lampiran,
                sk.keterangan,
                sk.bulan,
                sk.tahun,
                sk.created_at
            FROM surat_keluar sk
            JOIN kategori_surat ks ON ks.id = sk.kategori_id
        ";

        $sql = "SELECT * FROM ({$baseSql}) AS agenda WHERE 1=1";
        $params = [];

        if (!empty($filter['tipe']) && in_array($filter['tipe'], ['masuk', 'keluar'])) {
            $sql .= " AND tipe = ?";
            $params[] = $filter['tipe'];
        }

        if (!empty($filter['kategori_id'])) {
            $sql .= " AND kategori_id = ?";
            $params[] = (int)$filter['kategori_id'];
        }

        if (!empty($filter['bulan'])) {
            $sql .= " AND bulan = ?";
            $params[] = (int)$filter['bulan'];
        }

        if (!empty($filter['tahun'])) {
            $sql .= " AND tahun = ?";
            $params[] = (int)$filter['tahun'];
        }

        if (!empty($filter['q'])) {
            $sql .= " AND (nomor_surat LIKE ? OR pihak_terkait LIKE ? OR perihal LIKE ? OR nama_pengguna LIKE ? OR kode_kategori LIKE ?)";
            $like = '%' . $filter['q'] . '%';
            $params = array_merge($params, [$like, $like, $like, $like, $like]);
        }

        $sql .= " ORDER BY tanggal DESC, id DESC";

        return $this->query($sql, $params)->fetchAll();
    }

    public function getStats(array $items): array
    {
        $masuk = 0;
        $keluar = 0;
        foreach ($items as $item) {
            if ($item['tipe'] === 'masuk') {
                $masuk++;
            } elseif ($item['tipe'] === 'keluar') {
                $keluar++;
            }
        }
        return [
            'total'  => count($items),
            'masuk'  => $masuk,
            'keluar' => $keluar,
        ];
    }
}
