<?php
/**
 * Laporan Viewer & Print
 */
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../models/Report.php';

$type = $_GET['type'] ?? '';
$reportModel = new Report();

$data = [];
$title = "Laporan";
$headers = [];

switch ($type) {
    case 'ranking_prestasi':
        $title = "Ranking Siswa Berprestasi";
        $data = $reportModel->getRankingPrestasi(50);
        $headers = ['No', 'NIS', 'Nama Siswa', 'Kelas', 'Total Poin'];
        $rows = array_map(function($index, $row) {
            return [$index+1, $row['nis'], $row['nama'], $row['kelas_nama'], $row['total_poin'] . ' PT'];
        }, array_keys($data), $data);
        break;
    
    case 'ranking_pelanggaran':
        $title = "Daftar Pelanggaran Siswa Terbanyak";
        $data = $reportModel->getRankingPelanggaran(50);
        $headers = ['No', 'NIS', 'Nama Siswa', 'Kelas', 'Poin Pelanggaran'];
        $rows = array_map(function($index, $row) {
            return [$index+1, $row['nis'], $row['nama'], $row['kelas_nama'], $row['total_poin'] . ' PT'];
        }, array_keys($data), $data);
        break;

    case 'rekap_kelas':
        $title = "Rekapitulasi Poin Per Kelas";
        $data = $reportModel->getRekapPoinPerKelas();
        $headers = ['Nama Kelas', 'Total Prestasi', 'Total Pelanggaran', 'Net Poin'];
        $rows = array_map(function($row) {
            return [$row['kelas_nama'], $row['total_prestasi'], $row['total_pelanggaran'], $row['total_akhir']];
        }, $data);
        break;

    case 'siswa_rajin':
        $title = "Daftar Siswa Kehadiran 100% (Bulan Ini)";
        $data = $reportModel->getSiswaRajin(date('m'), date('Y'));
        $headers = ['NIS', 'Nama Siswa', 'Kelas'];
        $rows = array_map(function($row) {
            return [$row['nis'], $row['nama'], $row['kelas_nama']];
        }, $data);
        break;

    case 'pelanggaran_berat':
        $title = "Detail Pelanggaran Berat (Buku BK)";
        $data = $reportModel->getPelanggaranBerat();
        $headers = ['Tanggal', 'Siswa', 'Kelas', 'Jenis Pelanggaran', 'Poin'];
        $rows = array_map(function($row) {
            return [$row['tanggal'], $row['nama'], $row['kelas_nama'], $row['jenis'], $row['poin']];
        }, $data);
        break;

    case 'prestasi_elite':
        $title = "Laporan Prestasi Nasional & Internasional";
        $data = $reportModel->getPrestasiElite();
        $headers = ['Tanggal', 'Siswa', 'Kelas', 'Prestasi', 'Tingkat', 'Poin'];
        $rows = array_map(function($row) {
            return [$row['tanggal'], $row['nama'], $row['kelas_nama'], $row['jenis'], $row['kategori'], $row['poin']];
        }, $data);
        break;

    case 'top_akademik':
        $title = "Peringkat Prestasi Akademik";
        $data = $reportModel->getTopAkademik();
        $headers = ['Nama Siswa', 'Kelas', 'Capaian Akademik', 'Poin'];
        $rows = array_map(function($row) {
            return [$row['nama'], $row['kelas_nama'], $row['jenis'], $row['poin']];
        }, $data);
        break;

    case 'top_lomba':
        $title = "Peringkat Prestasi Lomba";
        $data = $reportModel->getTopLomba();
        $headers = ['Nama Siswa', 'Kelas', 'Lomba', 'Poin'];
        $rows = array_map(function($row) {
            return [$row['nama'], $row['kelas_nama'], $row['jenis'], $row['poin']];
        }, $data);
        break;

    case 'global_log':
        $title = "Log Aktivitas Poin Global (30 Hari Terakhir)";
        $data = $reportModel->getGlobalPointLog(date('Y-m-d', strtotime('-30 days')), date('Y-m-d'));
        $headers = ['Tanggal', 'Siswa', 'Kelas', 'Jenis', 'Tipe', 'Poin'];
        $rows = array_map(function($row) {
            return [$row['tanggal'], $row['siswa_nama'], $row['kelas_nama'], $row['jenis'], $row['tipe'], $row['poin']];
        }, $data);
        break;

    default:
        // Shortcut: generic fetch for many similar reports
        $title = "Laporan " . ucwords(str_replace('_', ' ', $type));
        $headers = ['Data tidak tersedia atau belum diimplementasikan detailnya'];
        $rows = [];
        break;
}

// Fallback for missing methods/data
if (empty($rows) && $type != 'global_log') {
    $rows = [['Tidak ada data ditemukan untuk kriteria ini']];
}

$pageTitle = $title;
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="page-header no-print">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/laporan/'); ?>">Laporan</a>
        <span class="separator">/</span>
        <span>View</span>
    </div>
    <div class="page-title">
        <h1><?php echo $title; ?></h1>
        <div style="display: flex; gap: 8px;">
            <button class="btn btn-secondary" onclick="window.history.back()">Kembali</button>
            <button class="btn btn-primary" onclick="window.print()">
                <i data-lucide="printer" width="18" height="18"></i>
                <span>Cetak PDF</span>
            </button>
        </div>
    </div>
</div>

<div class="card print-area">
    <div class="print-header">
        <div class="school-info">
            <h2><?php echo SCHOOL_NAME; ?></h2>
            <p>Jl. Pemuda Km. 1,5 No. 51, Kuala Kapuas, Kalimantan Tengah</p>
            <p>Telepon: (0513) 22350 | Website: smkn1kualakapuas.sch.id</p>
        </div>
        <div class="report-title-box">
            <h3><?php echo strtoupper($title); ?></h3>
            <p>Dicetak pada: <?php echo date('d/m/Y H:i'); ?></p>
        </div>
    </div>

    <div class="card-body" style="padding: 0;">
        <table class="table table-print">
            <thead>
                <tr>
                    <?php foreach ($headers as $header): ?>
                    <th><?php echo $header; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($row as $cell): ?>
                    <td><?php echo e($cell); ?></td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="print-footer">
        <div class="signature">
            <p>Kuala Kapuas, <?php echo date('d F Y'); ?></p>
            <p>Kepala Sekolah,</p>
            <br><br><br>
            <p><strong>( ________________________ )</strong></p>
            <p>NIP. ..............................</p>
        </div>
    </div>
</div>

<style>
.print-area {
    background: #fff;
    color: #000;
}
.print-header {
    text-align: center;
    padding: 30px;
    border-bottom: 3px double #000;
    margin-bottom: 20px;
}
.school-info h2 { margin: 0; font-size: 20px; font-weight: 700; text-transform: uppercase; }
.school-info p { margin: 2px 0; color: #333; font-size: 13px; }
.report-title-box { margin-top: 20px; }
.report-title-box h3 { margin: 0; text-decoration: underline; }

.table-print {
    width: 100%;
    border-collapse: collapse;
}
.table-print th {
    background: #f0f0f0 !important;
    color: #000 !important;
    border: 1px solid #000 !important;
    padding: 10px;
    text-align: left;
}
.table-print td {
    border: 1px solid #000 !important;
    padding: 8px 10px;
    color: #000 !important;
}

.print-footer {
    display: none;
}

@media print {
    body { background: #fff !important; margin: 0; padding: 0; }
    .sidebar, .navbar, .no-print, .breadcrumb, .page-header { display: none !important; }
    .main-content { margin: 0 !important; padding: 0 !important; }
    .card { border: none !important; box-shadow: none !important; width: 100% !important; margin: 0 !important; }
    .print-footer { display: flex; justify-content: flex-end; padding: 40px; }
    .signature { text-align: center; width: 250px; }
    
    /* Ensure colors are visible in print */
    .table-print th { -webkit-print-color-adjust: exact; background-color: #f0f0f0 !important; }
}
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
