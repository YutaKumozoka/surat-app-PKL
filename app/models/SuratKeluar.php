<?php
/**
 * Model: SuratKeluar
 */
require_once APP_PATH . '/core/Model.php';

class SuratKeluar extends Model
{
    public function getAll(array $filter = []): array
    {
        $sql    = 'SELECT sk.*, ks.nama AS nama_kategori, ks.kode AS kode_kategori
                     FROM surat_keluar sk
                     JOIN kategori_surat ks ON ks.id = sk.kategori_id
                    WHERE 1=1';
        $params = [];

        if (!empty($filter['kategori_id'])) {
            $sql .= ' AND sk.kategori_id = ?';
            $params[] = $filter['kategori_id'];
        }
        if (!empty($filter['bulan'])) {
            $sql .= ' AND sk.bulan = ?';
            $params[] = $filter['bulan'];
        }
        if (!empty($filter['tahun'])) {
            $sql .= ' AND sk.tahun = ?';
            $params[] = $filter['tahun'];
        }
        if (!empty($filter['q'])) {
            $sql .= ' AND (sk.nama_pengguna LIKE ? OR sk.perihal LIKE ? OR sk.isi_ringkas LIKE ? OR sk.penerima LIKE ? OR sk.nomor_surat LIKE ? OR sk.keterangan LIKE ? OR ks.kode LIKE ?)';
            $like = '%' . $filter['q'] . '%';
            $params = array_merge($params, [$like, $like, $like, $like, $like, $like, $like]);
        }

        $sort = $filter['sort'] ?? 'kode';
        if ($sort === 'tanggal') {
            $sql .= ' ORDER BY sk.tanggal_surat DESC, sk.nomor_urut DESC';
        } else {
            // Default urut per Kode Klasifikasi (A-Z) dan Nomor Urut (001, 002, dst)
            $sql .= ' ORDER BY ks.kode ASC, sk.nomor_urut ASC, sk.tanggal_surat ASC';
        }
        return $this->query($sql, $params)->fetchAll();
    }

    public function getById(int $id): array|false
    {
        return $this->query(
            'SELECT sk.*, ks.nama AS nama_kategori, ks.kode AS kode_kategori
               FROM surat_keluar sk
               JOIN kategori_surat ks ON ks.id = sk.kategori_id
              WHERE sk.id = ?',
            [$id]
        )->fetch();
    }

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO surat_keluar
                (nomor_urut, nomor_surat, kategori_id, nama_pengguna, tanggal_surat,
                 penerima, perihal, isi_ringkas, lampiran, keterangan, bulan, tahun)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['nomor_urut'],
                $data['nomor_surat'],
                $data['kategori_id'],
                !empty($data['nama_pengguna']) ? trim($data['nama_pengguna']) : null,
                $data['tanggal_surat'],
                !empty($data['penerima']) ? trim($data['penerima']) : null,
                trim($data['perihal']),
                !empty($data['isi_ringkas']) ? trim($data['isi_ringkas']) : null,
                !empty($data['lampiran']) ? trim($data['lampiran']) : null,
                !empty($data['keterangan']) ? trim($data['keterangan']) : null,
                $data['bulan'],
                $data['tahun'],
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $this->query('DELETE FROM surat_keluar WHERE id = ?', [$id]);
        return true;
    }

    public function countByMonth(int $bulan, int $tahun): int
    {
        return (int)$this->query(
            'SELECT COUNT(*) FROM surat_keluar WHERE bulan = ? AND tahun = ?',
            [$bulan, $tahun]
        )->fetchColumn();
    }

    /**
     * Mengembalikan jumlah surat keluar per bulan (1–12) untuk tahun tertentu.
     * @return array<int,int>  key = nomor bulan (1-12), value = jumlah
     */
    public function getMonthlyStats(int $tahun): array
    {
        $rows   = $this->query(
            'SELECT bulan, COUNT(*) AS total FROM surat_keluar WHERE tahun = ? GROUP BY bulan',
            [$tahun]
        )->fetchAll();
        $result = array_fill(1, 12, 0);
        foreach ($rows as $r) {
            $result[(int)$r['bulan']] = (int)$r['total'];
        }
        return $result;
    }

    /**
     * Mengembalikan top N kategori surat keluar berdasarkan frekuensi pada tahun tertentu.
     * @return array  [ ['kode'=>..., 'nama'=>..., 'total'=>...], ... ]
     */
    public function getTopKategori(int $tahun, int $limit = 6): array
    {
        return $this->query(
            'SELECT ks.kode, ks.nama, COUNT(*) AS total
               FROM surat_keluar sk
               JOIN kategori_surat ks ON ks.id = sk.kategori_id
              WHERE sk.tahun = ?
              GROUP BY sk.kategori_id
              ORDER BY total DESC
              LIMIT ?',
            [$tahun, $limit]
        )->fetchAll();
    }
}
