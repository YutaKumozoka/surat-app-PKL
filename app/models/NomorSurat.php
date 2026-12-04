<?php
/**
 * Model: NomorSurat
 *
 * Mengelola penomoran surat otomatis dengan sinkronisasi cerdas:
 * Jika nomor surat terakhir dihapus (misal ada kesalahan input),
 * counter urutan akan otomatis kembali (rewind) ke nomor tersebut.
 *
 * Format nomor:  [URUT]/[KODE_KATEGORI]/[TIPE]/[BULAN_ROMAWI]/[TAHUN]
 * Contoh:        001/UM/SM/XI/2026
 *                001/KP/SK/XI/2026
 */
require_once APP_PATH . '/core/Model.php';

class NomorSurat extends Model
{
    private static array $romawi = [
        1 => 'I', 2 => 'II',  3 => 'III', 4 => 'IV',
        5 => 'V', 6 => 'VI',  7 => 'VII', 8 => 'VIII',
        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    /**
     * Hitung nomor urut berikutnya berdasarkan data riil yang ada di database.
     * Menggunakan COALESCE(MAX(nomor_urut), 0) + 1 sehingga jika surat terakhir dihapus,
     * nomor berikutnya akan otomatis mengisi kembali nomor yang dihapus tersebut.
     *
     * Catatan: Penomoran direset otomatis 1 tahun sekali (setiap 1 Januari),
     * bukan per bulan, sesuai pola tata naskah dinas register Bapas.
     */
    public function generate(string $tipe, int $kategoriId, int $bulan, int $tahun): string
    {
        $this->db->beginTransaction();
        try {
            $table = ($tipe === 'masuk') ? 'surat_masuk' : 'surat_keluar';

            if ($tipe === 'masuk') {
                // Surat Masuk tanpa kategori, reset 1 tahun sekali
                $stmt = $this->db->prepare(
                    "SELECT COALESCE(MAX(nomor_urut), 0) AS max_urut
                       FROM {$table}
                      WHERE tahun = ?"
                );
                $stmt->execute([$tahun]);
                $maxExisting = (int)$stmt->fetchColumn();
                $newNomor = $maxExisting + 1;

                // Sinkronkan ke tabel counter nomor_urut dengan kategori_id = 0, bulan = 0
                $this->db->prepare(
                    'INSERT INTO nomor_urut (tipe, kategori_id, bulan, tahun, last_nomor)
                     VALUES (?, 0, 0, ?, ?)
                     ON DUPLICATE KEY UPDATE last_nomor = ?'
                )->execute([$tipe, $tahun, $newNomor, $newNomor]);

                $romawi = self::$romawi[$bulan] ?? (string)$bulan;
                $nomor  = sprintf('%03d/SM/%s/%d', $newNomor, $romawi, $tahun);
            } else {
                // Surat Keluar menggunakan kategori, reset 1 tahun sekali
                $stmt = $this->db->prepare(
                    "SELECT COALESCE(MAX(nomor_urut), 0) AS max_urut
                       FROM {$table}
                      WHERE kategori_id = ? AND tahun = ?"
                );
                $stmt->execute([$kategoriId, $tahun]);
                $maxExisting = (int)$stmt->fetchColumn();
                $newNomor = $maxExisting + 1;

                $this->db->prepare(
                    'INSERT INTO nomor_urut (tipe, kategori_id, bulan, tahun, last_nomor)
                     VALUES (?, ?, 0, ?, ?)
                     ON DUPLICATE KEY UPDATE last_nomor = ?'
                )->execute([$tipe, $kategoriId, $tahun, $newNomor, $newNomor]);

                // Ambil kode kategori
                $kat = $this->db->prepare('SELECT kode FROM kategori_surat WHERE id = ?');
                $kat->execute([$kategoriId]);
                $kode = $kat->fetchColumn();

                $romawi = self::$romawi[$bulan] ?? (string)$bulan;
                $nomor  = sprintf('%03d/%s/SK/%s/%d', $newNomor, $kode, $romawi, $tahun);
            }

            $this->db->commit();
            return $nomor;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Preview nomor berikutnya secara real-time berdasarkan data riil di tabel.
     */
    public function preview(string $tipe, int $kategoriId, int $bulan, int $tahun): string
    {
        $table = ($tipe === 'masuk') ? 'surat_masuk' : 'surat_keluar';

        if ($tipe === 'masuk') {
            $stmt = $this->db->prepare(
                "SELECT COALESCE(MAX(nomor_urut), 0) AS max_urut
                   FROM {$table}
                  WHERE tahun = ?"
            );
            $stmt->execute([$tahun]);
            $maxExisting = (int)$stmt->fetchColumn();
            $next = $maxExisting + 1;
            $romawi = self::$romawi[$bulan] ?? (string)$bulan;
            return sprintf('%03d/SM/%s/%d', $next, $romawi, $tahun);
        }

        $stmt = $this->db->prepare(
            "SELECT COALESCE(MAX(nomor_urut), 0) AS max_urut
               FROM {$table}
              WHERE kategori_id = ? AND tahun = ?"
        );
        $stmt->execute([$kategoriId, $tahun]);
        $maxExisting = (int)$stmt->fetchColumn();

        $next = $maxExisting + 1;

        $kat = $this->query('SELECT kode FROM kategori_surat WHERE id = ?', [$kategoriId])->fetchColumn();
        $romawi = self::$romawi[$bulan] ?? (string)$bulan;

        return sprintf('%03d/%s/SK/%s/%d', $next, $kat, $romawi, $tahun);
    }

    /**
     * Sinkronkan ulang tabel counter nomor_urut setelah penghapusan surat.
     */
    public function syncCounter(string $tipe, int $kategoriId, int $bulan, int $tahun): void
    {
        $table = ($tipe === 'masuk') ? 'surat_masuk' : 'surat_keluar';

        if ($tipe === 'masuk') {
            $stmt = $this->db->prepare(
                "SELECT COALESCE(MAX(nomor_urut), 0) AS max_urut
                   FROM {$table}
                  WHERE tahun = ?"
            );
            $stmt->execute([$tahun]);
            $maxExisting = (int)$stmt->fetchColumn();

            $this->db->prepare(
                'INSERT INTO nomor_urut (tipe, kategori_id, bulan, tahun, last_nomor)
                 VALUES (?, 0, 0, ?, ?)
                 ON DUPLICATE KEY UPDATE last_nomor = ?'
            )->execute([$tipe, $tahun, $maxExisting, $maxExisting]);
            return;
        }

        $stmt = $this->db->prepare(
            "SELECT COALESCE(MAX(nomor_urut), 0) AS max_urut
               FROM {$table}
              WHERE kategori_id = ? AND tahun = ?"
        );
        $stmt->execute([$kategoriId, $tahun]);
        $maxExisting = (int)$stmt->fetchColumn();

        $this->db->prepare(
            'INSERT INTO nomor_urut (tipe, kategori_id, bulan, tahun, last_nomor)
             VALUES (?, ?, 0, ?, ?)
             ON DUPLICATE KEY UPDATE last_nomor = ?'
        )->execute([$tipe, $kategoriId, $tahun, $maxExisting, $maxExisting]);
    }
}
