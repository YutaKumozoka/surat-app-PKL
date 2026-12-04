<?php
/**
 * Model: SuratMasuk
 */
require_once APP_PATH . '/core/Model.php';

class SuratMasuk extends Model
{
    public function getAll(array $filter = []): array
    {
        $sql    = 'SELECT sm.*, ks.nama AS nama_kategori, ks.kode AS kode_kategori
                     FROM surat_masuk sm
                     LEFT JOIN kategori_surat ks ON ks.id = sm.kategori_id
                    WHERE 1=1';
        $params = [];

        if (!empty($filter['bulan'])) {
            $sql .= ' AND sm.bulan = ?';
            $params[] = $filter['bulan'];
        }
        if (!empty($filter['tahun'])) {
            $sql .= ' AND sm.tahun = ?';
            $params[] = $filter['tahun'];
        }
        if (!empty($filter['q'])) {
            $sql .= ' AND (sm.perihal LIKE ? OR sm.pengirim LIKE ? OR sm.nomor_surat LIKE ? OR sm.nomor_surat_asal LIKE ? OR sm.penerima LIKE ? OR sm.keterangan LIKE ?)';
            $like = '%' . $filter['q'] . '%';
            $params = array_merge($params, [$like, $like, $like, $like, $like, $like]);
        }

        $sql .= ' ORDER BY sm.tanggal_terima DESC, sm.nomor_urut DESC';
        return $this->query($sql, $params)->fetchAll();
    }

    public function getById(int $id): array|false
    {
        return $this->query(
            'SELECT sm.*, ks.nama AS nama_kategori, ks.kode AS kode_kategori
               FROM surat_masuk sm
               LEFT JOIN kategori_surat ks ON ks.id = sm.kategori_id
              WHERE sm.id = ?',
            [$id]
        )->fetch();
    }

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO surat_masuk
                (nomor_urut, nomor_surat, kategori_id, tanggal_terima, tanggal_surat,
                 nomor_surat_asal, pengirim, penerima, perihal, lampiran, keterangan, bulan, tahun)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['nomor_urut'],   $data['nomor_surat'],  $data['kategori_id'] ?? null,
                $data['tanggal_terima'], $data['tanggal_surat'] ?: null,
                $data['nomor_surat_asal'] ?: null,
                $data['pengirim'],     $data['penerima'] ?: null,
                $data['perihal'],
                $data['lampiran']    ?: null,
                $data['keterangan']  ?: null,
                $data['bulan'],        $data['tahun'],
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $this->query('DELETE FROM surat_masuk WHERE id = ?', [$id]);
        return true;
    }

    public function countByMonth(int $bulan, int $tahun): int
    {
        return (int)$this->query(
            'SELECT COUNT(*) FROM surat_masuk WHERE bulan = ? AND tahun = ?',
            [$bulan, $tahun]
        )->fetchColumn();
    }

    /**
     * Mengembalikan jumlah surat masuk per bulan (1–12) untuk tahun tertentu.
     * @return array<int,int>  key = nomor bulan (1-12), value = jumlah
     */
    public function getMonthlyStats(int $tahun): array
    {
        $rows   = $this->query(
            'SELECT bulan, COUNT(*) AS total FROM surat_masuk WHERE tahun = ? GROUP BY bulan',
            [$tahun]
        )->fetchAll();
        $result = array_fill(1, 12, 0);
        foreach ($rows as $r) {
            $result[(int)$r['bulan']] = (int)$r['total'];
        }
        return $result;
    }
}
