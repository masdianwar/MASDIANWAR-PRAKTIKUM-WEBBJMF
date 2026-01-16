<?php
/**
 * Main Dashboard Page
 */
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';

// Initialize models
require_once __DIR__ . '/../models/Siswa.php';
require_once __DIR__ . '/../models/Poin.php';
require_once __DIR__ . '/../models/Report.php';

$reportModel = new Report();
$siswaModel = new Siswa();
$poinModel = new Poin();

// Fetch ranking data
$rankingPrestasi = $reportModel->getRankingPrestasi(5);
$rankingPelanggaran = $reportModel->getRankingPelanggaran(5);

// Fetch summary stats
$summaryStats = $poinModel->getSummary(date('Y'));
$totalSiswa = $siswaModel->count(['status' => 'Aktif']);

// Demo statistics data (replace with database queries)
$stats = [
    'siswa' => ['total' => 1234, 'new' => 12, 'icon' => 'users', 'color' => 'primary', 'label' => 'Total Siswa'],
    'guru' => ['total' => 56, 'status' => 'Aktif', 'icon' => 'user-check', 'color' => 'success', 'label' => 'Total Guru'],
    'kelas' => ['total' => 24, 'status' => 'Full', 'icon' => 'school', 'color' => 'warning', 'label' => 'Total Kelas'],
    'mapel' => ['total' => 18, 'status' => 'Aktif', 'icon' => 'book-open', 'color' => 'info', 'label' => 'Mata Pelajaran']
];

// Real top students (replace demo)
$topSiswa = $rankingPrestasi;

// Real violations (replace demo)
$pelanggaran = $rankingPelanggaran; // Or use a recent log if preferred, but user specifically asked for ranking


// Demo schedule today
$jadwalHariIni = [
    ['waktu' => '07:00', 'kegiatan' => 'Upacara Bendera'],
    ['waktu' => '08:00', 'kegiatan' => 'Matematika - XII-A'],
    ['waktu' => '09:30', 'kegiatan' => 'Fisika - XII-B'],
    ['waktu' => '11:00', 'kegiatan' => 'Istirahat'],
    ['waktu' => '11:30', 'kegiatan' => 'Bahasa Inggris - XI-A'],
];
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Home</a>
        <span class="separator">/</span>
        <span>Dashboard</span>
    </div>
    <div class="page-title">
        <h1>👋 Selamat Datang, <?php echo e(currentUser()['name'] ?? 'Admin'); ?>!</h1>
        <span class="text-secondary"><?php echo formatDate(date('Y-m-d'), 'l, d F Y'); ?></span>
    </div>
</div>

<!-- Stats Cards -->
<div class="stat-cards">
    <?php foreach ($stats as $key => $stat): ?>
    <div class="stat-card">
        <div class="stat-icon <?php echo $stat['color']; ?>">
            <i data-lucide="<?php echo $stat['icon']; ?>" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo number_format($stat['total']); ?></div>
            <div class="stat-label"><?php echo e($stat['label']); ?></div>
            <span class="stat-trend positive">
                <?php if (isset($stat['new'])): ?>
                    <i data-lucide="trending-up" width="14" height="14"></i>
                    +<?php echo $stat['new']; ?> baru
                <?php else: ?>
                    <?php echo $stat['status']; ?>
                <?php endif; ?>
            </span>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Charts Row -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
    <!-- Attendance Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i data-lucide="bar-chart-2" width="18" height="18" style="margin-right: 8px;"></i>
                Statistik Kehadiran Minggu Ini
            </h3>
            <select class="form-control" style="width: 150px; padding: 6px 12px;">
                <option>Minggu Ini</option>
                <option>Bulan Ini</option>
                <option>Semester</option>
            </select>
        </div>
        <div class="card-body">
            <canvas id="attendanceChart" height="120"></canvas>
        </div>
    </div>
    
    <!-- Top Students -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i data-lucide="award" width="18" height="18" style="margin-right: 8px;"></i>
                Top Siswa Berprestasi
            </h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Rank</th>
                            <th style="width: 50px;">Foto</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th style="width: 100px; text-align: right;">Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topSiswa)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 20px;">Belum ada data prestasi</td></tr>
                        <?php else: ?>
                            <?php foreach ($topSiswa as $index => $siswa): ?>
                            <tr>
                                <td>
                                    <?php if ($index === 0): ?> 🥇 
                                    <?php elseif ($index === 1): ?> 🥈 
                                    <?php elseif ($index === 2): ?> 🥉 
                                    <?php else: ?> <?php echo $index + 1; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="user-avatar" style="width: 32px; height: 32px; font-size: 11px;">
                                        <?php echo strtoupper(substr($siswa['nama'], 0, 2)); ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; line-height: 1.2;"><?php echo e($siswa['nama']); ?></div>
                                    <div class="text-muted" style="font-size: 11px;">NIS: <?php echo e($siswa['nis']); ?></div>
                                </td>
                                <td><?php echo e($siswa['kelas_nama']); ?></td>
                                <td style="text-align: right;">
                                    <span class="badge badge-success"><?php echo $siswa['total_poin']; ?> PT</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 24px;">
    <!-- Recent Violations -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i data-lucide="alert-triangle" width="18" height="18" style="margin-right: 8px; color: var(--danger);"></i>
                Ranking Pelanggaran (Poin Negatif)
            </h3>
            <a href="<?php echo url('pages/poin/'); ?>" class="btn btn-sm btn-secondary">Detail</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 50px;">Foto</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th style="width: 100px; text-align: right;">Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rankingPelanggaran)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 20px;">Belum ada data pelanggaran</td></tr>
                        <?php else: ?>
                            <?php foreach ($rankingPelanggaran as $index => $item): ?>
                            <tr>
                                <td class="text-muted"><?php echo $index + 1; ?></td>
                                <td>
                                    <div class="user-avatar" style="width: 32px; height: 32px; font-size: 11px;">
                                        <?php echo strtoupper(substr($item['nama'], 0, 2)); ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; line-height: 1.2;"><?php echo e($item['nama']); ?></div>
                                    <div class="text-muted" style="font-size: 11px;">NIS: <?php echo e($item['nis']); ?></div>
                                </td>
                                <td><?php echo e($item['kelas_nama']); ?></td>
                                <td style="text-align: right;">
                                    <span class="badge badge-danger"><?php echo $item['total_poin']; ?> PT</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Today's Schedule -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i data-lucide="calendar" width="18" height="18" style="margin-right: 8px; color: var(--primary);"></i>
                Jadwal Hari Ini
            </h3>
            <a href="<?php echo url('pages/jadwal/'); ?>" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <?php foreach ($jadwalHariIni as $jadwal): ?>
                <div style="display: flex; align-items: center; gap: 16px; padding: 12px; background: var(--bg-main); border-radius: 8px;">
                    <div style="min-width: 60px; font-weight: 600; color: var(--primary);">
                        <?php echo e($jadwal['waktu']); ?>
                    </div>
                    <div style="width: 3px; height: 40px; background: linear-gradient(180deg, var(--primary), var(--secondary)); border-radius: 99px;"></div>
                    <div>
                        <strong><?php echo e($jadwal['kegiatan']); ?></strong>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Initialization -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Attendance Chart
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            datasets: [
                {
                    label: 'Hadir',
                    data: [1180, 1200, 1195, 1210, 1150, 980],
                    backgroundColor: 'rgba(34, 197, 94, 0.8)',
                    borderRadius: 6,
                },
                {
                    label: 'Sakit/Izin',
                    data: [32, 20, 25, 15, 45, 30],
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderRadius: 6,
                },
                {
                    label: 'Alpha',
                    data: [22, 14, 14, 9, 39, 24],
                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        boxWidth: 12,
                        padding: 20,
                        usePointStyle: true,
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
