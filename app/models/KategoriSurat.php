<?php
/**
 * Model: KategoriSurat
 */
require_once APP_PATH . '/core/Model.php';

class KategoriSurat extends Model
{
    public function getAll(): array
    {
        return $this->query('SELECT * FROM kategori_surat ORDER BY kode ASC, nama ASC')->fetchAll();
    }

    public function getById(int $id): array|false
    {
        return $this->query('SELECT * FROM kategori_surat WHERE id = ?', [$id])->fetch();
    }

    public function create(array $data): bool
    {
        $this->query(
            'INSERT INTO kategori_surat (kode, nama, deskripsi) VALUES (?, ?, ?)',
            [strtoupper($data['kode']), $data['nama'], $data['deskripsi'] ?? null]
        );
        return true;
    }

    public function update(int $id, array $data): bool
    {
        $this->query(
            'UPDATE kategori_surat SET kode = ?, nama = ?, deskripsi = ? WHERE id = ?',
            [strtoupper($data['kode']), $data['nama'], $data['deskripsi'] ?? null, $id]
        );
        return true;
    }

    public function delete(int $id): bool
    {
        $this->query('DELETE FROM kategori_surat WHERE id = ?', [$id]);
        return true;
    }

    public function bulkUpsert(array $rows): array
    {
        $existing = $this->query('SELECT kode FROM kategori_surat')->fetchAll(PDO::FETCH_COLUMN);
        $existingMap = array_flip($existing);

        $inserted = 0;
        $updated = 0;

        $stmt = $this->db->prepare('INSERT INTO kategori_surat (kode, nama, deskripsi) 
                                    VALUES (?, ?, ?) 
                                    ON DUPLICATE KEY UPDATE nama = VALUES(nama), deskripsi = COALESCE(VALUES(deskripsi), deskripsi)');

        $this->db->beginTransaction();
        try {
            foreach ($rows as $r) {
                $kode = trim(strtoupper($r['kode'] ?? ''));
                $nama = trim($r['nama'] ?? '');
                $desk = !empty($r['deskripsi']) ? trim($r['deskripsi']) : null;

                if (empty($kode) || empty($nama)) continue;

                if (isset($existingMap[$kode])) {
                    $updated++;
                } else {
                    $inserted++;
                    $existingMap[$kode] = true;
                }

                $stmt->execute([$kode, $nama, $desk]);
            }
            $this->db->commit();
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }

        return [
            'inserted' => $inserted,
            'updated'  => $updated,
            'total'    => $inserted + $updated
        ];
    }
}
