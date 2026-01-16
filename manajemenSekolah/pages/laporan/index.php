<?php
/**
 * Laporan Index
 */
$pageTitle = 'Laporan & Statistik';
require_once __DIR__ . '/../../includes/header.php';

$reportCategories = [
    'Prestasi' => [
        ['id' => 'ranking_prestasi', 'label' => 'Ranking Siswa Berprestasi', 'icon' => 'award', 'desc' => 'Daftar siswa dengan poin prestasi tertinggi'],
        ['id' => 'top_akademik', 'label' => 'Top Prestasi Akademik', 'icon' => 'book', 'desc' => 'Fokus pada peringkat kelas & nilai rapor'],
        ['id' => 'top_lomba', 'label' => 'Top Prestasi Lomba', 'icon' => 'trophy', 'desc' => 'Daftar pemenang lomba antar sekolah'],
        ['id' => 'prestasi_elite', 'label' => 'Prestasi Nasional & Internasional', 'icon' => 'globe', 'desc' => 'Daftar prestasi tingkat tinggi'],
        ['id' => 'rekap_prestasi', 'label' => 'Statistik Prestasi per Kategori', 'icon' => 'pie-chart', 'desc' => 'Analisis sebaran jenis prestasi']
    ],
    'Kedisiplinan & Pelanggaran' => [
        ['id' => 'ranking_pelanggaran', 'label' => 'Ranking Pelanggaran Siswa', 'icon' => 'alert-circle', 'desc' => 'Siswa dengan akumulasi pelanggaran terbanyak'],
        ['id' => 'pelanggaran_berat', 'label' => 'Laporan Guru BK: Pelanggaran Berat', 'icon' => 'shield-alert', 'desc' => 'Detail kasus pelanggaran kategori berat'],
        ['id' => 'siswa_terancam', 'label' => 'Siswa Terancam Sanksi', 'icon' => 'user-minus', 'desc' => 'Poin pelanggaran melebihi batas (-100)'],
        ['id' => 'sering_terlambat', 'label' => 'Siswa Sering Terlambat', 'icon' => 'clock', 'desc' => 'Frekuensi keterlambatan > 3 kali'],
        ['id' => 'rekap_pelanggaran', 'label' => 'Statistik Pelanggaran per Kategori', 'icon' => 'bar-chart', 'desc' => 'Analisis sebaran tingkat pelanggaran']
    ],
    'Absensi & Kehadiran' => [
        ['id' => 'siswa_rajin', 'label' => 'Siswa Kehadiran 100%', 'icon' => 'check-circle', 'desc' => 'Daftar siswa rajin tanpa Alpha'],
        ['id' => 'rekap_absensi', 'label' => 'Rekapitulasi Absensi Bulanan', 'icon' => 'calendar', 'desc' => 'Total hadir dan alpa per siswa'],
        ['id' => 'tanpa_pelanggaran', 'label' => 'Siswa Tanpa Catatan Pelanggaran', 'icon' => 'smile', 'desc' => 'Daftar siswa dengan kedisiplinan murni']
    ],
    'Organisasi & Partisipasi' => [
        ['id' => 'leadership', 'label' => 'Laporan OSIS & Kepemimpinan', 'icon' => 'users', 'desc' => 'Kontribusi siswa dalam organisasi'],
        ['id' => 'ekskul', 'label' => 'Laporan Keaktifan Ekstrakurikuler', 'icon' => 'music', 'desc' => 'Partisipasi dalam kegiatan ekskul']
    ],
    'Statistik Global' => [
        ['id' => 'rekap_kelas', 'label' => 'Rekap Poin Per Kelas', 'icon' => 'layout', 'desc' => 'Rata-rata prestasi dan pelanggaran per kelas'],
        ['id' => 'tren_bulanan', 'label' => 'Tren Poin Bulanan', 'icon' => 'trending-up', 'desc' => 'Grafik pertumbuhan poin sepanjang tahun'],
        ['id' => 'gender_poin', 'label' => 'Statistik Poin Berdasarkan Gender', 'icon' => 'user-plus', 'desc' => 'Perbandingan perilaku berdasarkan jenis kelamin'],
        ['id' => 'rekap_tahunan', 'label' => 'Rekapitulasi Tahunan Sekolah', 'icon' => 'database', 'desc' => 'Global summary data poin tahunan'],
        ['id' => 'global_log', 'label' => 'Log Aktivitas Poin Global', 'icon' => 'list', 'desc' => 'Semua catatan poin dalam periode tertentu']
    ]
];
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
    </div>
    <div class="page-title">
        <h1>📊 Laporan & Statistik Terpadu</h1>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px;">
    <?php foreach ($reportCategories as $catName => $reports): ?>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?php echo $catName; ?></h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="report-list">
                <?php foreach ($reports as $report): ?>
                <a href="<?php echo url('pages/laporan/view.php?type=' . $report['id']); ?>" class="report-item">
                    <div class="report-icon">
                        <i data-lucide="<?php echo $report['icon']; ?>" width="20" height="20"></i>
                    </div>
                    <div class="report-info">
                        <div class="report-label"><?php echo $report['label']; ?></div>
                        <div class="report-desc"><?php echo $report['desc']; ?></div>
                    </div>
                    <div class="report-arrow">
                        <i data-lucide="chevron-right" width="16" height="16"></i>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<style>
.report-list {
    display: flex;
    flex-direction: column;
}
.report-item {
    display: flex;
    align-items: center;
    padding: 16px 20px;
    text-decoration: none;
    color: inherit;
    transition: background 0.2s;
    border-bottom: 1px solid var(--border);
}
.report-item:last-child {
    border-bottom: none;
}
.report-item:hover {
    background: var(--bg-main);
}
.report-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: var(--primary-light);
    color: var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 16px;
}
.report-info {
    flex: 1;
}
.report-label {
    font-weight: 600;
    margin-bottom: 2px;
}
.report-desc {
    font-size: 13px;
    color: var(--text-secondary);
}
.report-arrow {
    color: var(--text-muted);
    opacity: 0;
    transition: all 0.2s;
}
.report-item:hover .report-arrow {
    opacity: 1;
    transform: translateX(5px);
}
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
