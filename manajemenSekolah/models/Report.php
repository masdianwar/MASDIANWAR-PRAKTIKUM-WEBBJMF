<?php
require_once __DIR__ . '/Model.php';

class Report extends Model {
    
    // 1. Ranking Siswa Berdasarkan Poin Prestasi
    public function getRankingPrestasi($limit = 10) {
        $limit = (int)$limit;
        $sql = "SELECT s.id, s.nama, s.nis, k.nama as kelas_nama, 
                       SUM(p.poin) as total_poin
                FROM siswa s
                JOIN kelas k ON s.kelas_id = k.id
                JOIN poin p ON s.id = p.siswa_id
                WHERE p.tipe = 'Prestasi'
                GROUP BY s.id
                ORDER BY total_poin DESC
                LIMIT {$limit}";
        return $this->db->fetchAll($sql);
    }

    // 2. Ranking Siswa Berdasarkan Poin Pelanggaran
    public function getRankingPelanggaran($limit = 10) {
        $limit = (int)$limit;
        $sql = "SELECT s.id, s.nama, s.nis, k.nama as kelas_nama, 
                       SUM(p.poin) as total_poin
                FROM siswa s
                JOIN kelas k ON s.kelas_id = k.id
                JOIN poin p ON s.id = p.siswa_id
                WHERE p.tipe = 'Pelanggaran'
                GROUP BY s.id
                ORDER BY total_poin ASC
                LIMIT {$limit}";
        return $this->db->fetchAll($sql);
    }

    // 3. Rekap Poin Per Kelas
    public function getRekapPoinPerKelas() {
        $sql = "SELECT k.nama as kelas_nama, 
                       SUM(CASE WHEN p.tipe = 'Prestasi' THEN p.poin ELSE 0 END) as total_prestasi,
                       SUM(CASE WHEN p.tipe = 'Pelanggaran' THEN p.poin ELSE 0 END) as total_pelanggaran,
                       SUM(p.poin) as total_akhir
                FROM kelas k
                LEFT JOIN siswa s ON k.id = s.kelas_id
                LEFT JOIN poin p ON s.id = p.siswa_id
                GROUP BY k.id
                ORDER BY k.nama ASC";
        return $this->db->fetchAll($sql);
    }

    // 4. Laporan Statistik Pelanggaran per Kategori
    public function getStatistikPelanggaran() {
        $sql = "SELECT kategori, COUNT(*) as jumlah, SUM(poin) as total_poin
                FROM poin
                WHERE tipe = 'Pelanggaran'
                GROUP BY kategori";
        return $this->db->fetchAll($sql);
    }

    // 5. Laporan Prestasi per Kategori
    public function getStatistikPrestasi() {
        $sql = "SELECT kategori, COUNT(*) as jumlah, SUM(poin) as total_poin
                FROM poin
                WHERE tipe = 'Prestasi'
                GROUP BY kategori";
        return $this->db->fetchAll($sql);
    }

    // 6. Laporan Bulanan (Tren Poin)
    public function getTrenPoinBulanan($year) {
        $sql = "SELECT MONTH(tanggal) as bulan, 
                       SUM(CASE WHEN tipe = 'Prestasi' THEN poin ELSE 0 END) as prestasi,
                       SUM(CASE WHEN tipe = 'Pelanggaran' THEN poin ELSE 0 END) as pelanggaran
                FROM poin
                WHERE YEAR(tanggal) = :year
                GROUP BY MONTH(tanggal)
                ORDER BY bulan ASC";
        return $this->db->fetchAll($sql, ['year' => $year]);
    }

    // 7. Daftar Siswa Kehadiran 100% (Alpha = 0)
    public function getSiswaRajin($month, $year) {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama
                FROM siswa s
                JOIN kelas k ON s.kelas_id = k.id
                WHERE s.id NOT IN (
                    SELECT DISTINCT siswa_id FROM absensi 
                    WHERE status = 'A' AND MONTH(tanggal) = :month AND YEAR(tanggal) = :year
                )";
        return $this->db->fetchAll($sql, ['month' => $month, 'year' => $year]);
    }

    // 8. Siswa Tanpa Catatan Pelanggaran
    public function getSiswaTanpaPelanggaran() {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama
                FROM siswa s
                JOIN kelas k ON s.kelas_id = k.id
                WHERE s.id NOT IN (SELECT DISTINCT siswa_id FROM poin WHERE tipe = 'Pelanggaran')";
        return $this->db->fetchAll($sql);
    }

    // 9. Laporan Guru BK: Detail Pelanggaran Berat
    public function getPelanggaranBerat() {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama, p.jenis, p.poin, p.tanggal
                FROM poin p
                JOIN siswa s ON p.siswa_id = s.id
                JOIN kelas k ON s.kelas_id = k.id
                WHERE p.tipe = 'Pelanggaran' AND p.kategori = 'Berat'
                ORDER BY p.tanggal DESC";
        return $this->db->fetchAll($sql);
    }

    // 10. Laporan Detail Prestasi Tingkat Nasional/Internasional
    public function getPrestasiElite() {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama, p.jenis, p.poin, p.tanggal, p.kategori
                FROM poin p
                JOIN siswa s ON p.siswa_id = s.id
                JOIN kelas k ON s.kelas_id = k.id
                WHERE p.tipe = 'Prestasi' AND p.kategori IN ('Nasional', 'Internasional')
                ORDER BY p.tanggal DESC";
        return $this->db->fetchAll($sql);
    }

    // Additional generic query for individual student report
    public function getRincianPoinSiswa($siswaId) {
        $sql = "SELECT * FROM poin WHERE siswa_id = :siswa_id ORDER BY tanggal DESC";
        return $this->db->fetchAll($sql, ['siswa_id' => $siswaId]);
    }

    // 11. Top Prestasi Akademik
    public function getTopAkademik() {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama, p.jenis, p.poin
                FROM poin p
                JOIN siswa s ON p.siswa_id = s.id
                JOIN kelas k ON s.kelas_id = k.id
                WHERE p.kategori = 'Akademik'
                ORDER BY p.poin DESC LIMIT 10";
        return $this->db->fetchAll($sql);
    }

    // 12. Top Prestasi Lomba
    public function getTopLomba() {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama, p.jenis, p.poin
                FROM poin p
                JOIN siswa s ON p.siswa_id = s.id
                JOIN kelas k ON s.kelas_id = k.id
                WHERE p.kategori = 'Lomba'
                ORDER BY p.poin DESC LIMIT 10";
        return $this->db->fetchAll($sql);
    }

    // 13. Laporan Gender Distribution on Points
    public function getPoinByGender() {
        $sql = "SELECT s.jenis_kelamin, 
                       AVG(CASE WHEN p.tipe = 'Prestasi' THEN p.poin ELSE 0 END) as avg_prestasi,
                       AVG(CASE WHEN p.tipe = 'Pelanggaran' THEN p.poin ELSE 0 END) as avg_pelanggaran
                FROM siswa s
                JOIN poin p ON s.id = p.siswa_id
                GROUP BY s.jenis_kelamin";
        return $this->db->fetchAll($sql);
    }

    // 14. Rekapitulasi Tahunan Global
    public function getRekapTahunan($year) {
        $sql = "SELECT tipe, COUNT(*) as jumlah, SUM(poin) as total_poin
                FROM poin
                WHERE YEAR(tanggal) = :year
                GROUP BY tipe";
        return $this->db->fetchAll($sql, ['year' => $year]);
    }

    // 15. Siswa Terancam Sanksi (Pelanggaran < -100)
    public function getSiswaTerancamSanksi() {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama, SUM(p.poin) as total_poin
                FROM siswa s
                JOIN kelas k ON s.kelas_id = k.id
                JOIN poin p ON s.id = p.siswa_id
                WHERE p.tipe = 'Pelanggaran'
                GROUP BY s.id
                HAVING total_poin <= -100
                ORDER BY total_poin ASC";
        return $this->db->fetchAll($sql);
    }

    // 16. Laporan Partisipasi OSIS & Leadership
    public function getLeadershipReport() {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama, p.jenis, p.poin
                FROM poin p
                JOIN siswa s ON p.siswa_id = s.id
                JOIN kelas k ON s.kelas_id = k.id
                WHERE p.kategori = 'Kepemimpinan'
                ORDER BY p.tanggal DESC";
        return $this->db->fetchAll($sql);
    }

    // 17. Laporan Ekstrakurikuler
    public function getEkskulReport() {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama, p.jenis, p.poin
                FROM poin p
                JOIN siswa s ON p.siswa_id = s.id
                JOIN kelas k ON s.kelas_id = k.id
                WHERE p.jenis LIKE '%ekskul%' OR p.jenis LIKE '%ekstrakurikuler%'
                ORDER BY p.tanggal DESC";
        return $this->db->fetchAll($sql);
    }

    // 18. Laporan Kedisiplinan: Siswa Terlambat Sering (Count > 3)
    public function getSiswaSeringTerlambat() {
        $sql = "SELECT s.nama, s.nis, k.nama as kelas_nama, COUNT(*) as frekuensi
                FROM poin p
                JOIN siswa s ON p.siswa_id = s.id
                JOIN kelas k ON s.kelas_id = k.id
                WHERE p.jenis LIKE '%terlambat%'
                GROUP BY s.id
                HAVING frekuensi > 3
                ORDER BY frekuensi DESC";
        return $this->db->fetchAll($sql);
    }

    // 19. Rekap Absensi Bulanan (Hadir vs Alpa)
    public function getRekapAbsensiBulanan($month, $year) {
        $sql = "SELECT s.nama, 
                       SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) as hadir,
                       SUM(CASE WHEN a.status = 'A' THEN 1 ELSE 0 END) as alpa
                FROM siswa s
                JOIN absensi a ON s.id = a.siswa_id
                WHERE MONTH(a.tanggal) = :month AND YEAR(a.tanggal) = :year
                GROUP BY s.id";
        return $this->db->fetchAll($sql, ['month' => $month, 'year' => $year]);
    }

    // 20. Semua Record Laporan Gabungan per Periode
    public function getGlobalPointLog($startDate, $endDate) {
        $sql = "SELECT p.*, s.nama as siswa_nama, k.nama as kelas_nama
                FROM poin p
                JOIN siswa s ON p.siswa_id = s.id
                JOIN kelas k ON s.kelas_id = k.id
                WHERE p.tanggal BETWEEN :start AND :end
                ORDER BY p.tanggal DESC";
        return $this->db->fetchAll($sql, ['start' => $startDate, 'end' => $endDate]);
    }
}
