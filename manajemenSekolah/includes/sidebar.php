<?php
/**
 * Sidebar Component
 * Re-structured with Achievements, Reports, and Categories
 */
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir = basename(dirname($_SERVER['PHP_SELF']));

$menuItems = [
    [
        'id' => 'dashboard',
        'label' => 'Dashboard',
        'icon' => 'layout-dashboard',
        'url' => url('pages/dashboard.php'),
        'active' => $currentPage === 'dashboard'
    ],
    [
        'id' => 'poin_system',
        'label' => 'Poin & Prestasi',
        'icon' => 'award',
        'active' => in_array($currentDir, ['poin']),
        'submenu' => [
            [
                'label' => 'Input Poin & Prestasi',
                'url' => url('pages/poin/'),
                'active' => $currentDir === 'poin'
            ],
            [
                'label' => 'Top Siswa Berprestasi',
                'url' => url('pages/laporan/view.php?type=ranking_prestasi'),
                'active' => false
            ],
            [
                'label' => 'Catatan Pelanggaran',
                'url' => url('pages/laporan/view.php?type=ranking_pelanggaran'),
                'active' => false
            ]
        ]
    ],
    [
        'id' => 'laporan',
        'label' => 'Laporan & Statistik',
        'icon' => 'file-text',
        'active' => in_array($currentDir, ['laporan']),
        'submenu' => [
            [
                'label' => 'Pusat Laporan (20+)',
                'url' => url('pages/laporan/'),
                'active' => $currentDir === 'laporan'
            ]
        ]
    ],
    [
        'id' => 'akademik',
        'label' => 'Akademik',
        'icon' => 'book-open',
        'active' => in_array($currentDir, ['jadwal', 'absensi']),
        'submenu' => [
            [
                'label' => 'Absensi Siswa',
                'url' => url('pages/absensi/'),
                'active' => $currentDir === 'absensi'
            ],
            [
                'label' => 'Jadwal Pelajaran',
                'url' => url('pages/jadwal/'),
                'active' => $currentDir === 'jadwal'
            ]
        ]
    ],
    [
        'id' => 'master',
        'label' => 'Data Master',
        'icon' => 'database',
        'active' => in_array($currentDir, ['siswa', 'guru', 'kelas', 'mapel']),
        'submenu' => [
            [
                'label' => 'Manajemen Siswa',
                'url' => url('pages/siswa/'),
                'active' => $currentDir === 'siswa'
            ],
            [
                'label' => 'Manajemen Guru',
                'url' => url('pages/guru/'),
                'active' => $currentDir === 'guru'
            ],
            [
                'label' => 'Manajemen Kelas',
                'url' => url('pages/kelas/'),
                'active' => $currentDir === 'kelas'
            ],
            [
                'label' => 'Mata Pelajaran',
                'url' => url('pages/mapel/'),
                'active' => $currentDir === 'mapel'
            ]
        ]
    ]
];
?>

<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i data-lucide="school" width="22" height="22"></i>
        </div>
        <div class="sidebar-brand">
            <h1>SI-SMK</h1>
            <span><?php echo e(SCHOOL_NAME); ?></span>
        </div>
        <button id="sidebar-toggle" class="sidebar-toggle">
            <i data-lucide="menu" width="20" height="20"></i>
        </button>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">
            <div class="avatar-placeholder">
                <i data-lucide="user" width="24" height="24"></i>
            </div>
        </div>
        <div class="user-info">
            <div class="user-name"><?php echo e($userName ?? 'Admin'); ?></div>
            <div class="user-role"><?php echo e(ucfirst($userRole ?? 'Admin')); ?></div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?php foreach ($menuItems as $item): ?>
            <?php if (isset($item['submenu'])): ?>
                <div class="nav-item has-submenu <?php echo $item['active'] ? 'open' : ''; ?>">
                    <a href="#" class="nav-link <?php echo $item['active'] ? 'active' : ''; ?>" onclick="return false;">
                        <span class="icon"><i data-lucide="<?php echo $item['icon']; ?>" width="20" height="20"></i></span>
                        <span class="label"><?php echo e($item['label']); ?></span>
                        <span class="arrow"><i data-lucide="chevron-right" width="14" height="14"></i></span>
                    </a>
                    <div class="nav-submenu">
                        <?php foreach ($item['submenu'] as $sub): ?>
                            <a href="<?php echo $sub['url']; ?>" class="nav-link <?php echo $sub['active'] ? 'active' : ''; ?>">
                                <span class="label"><?php echo e($sub['label']); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="nav-item">
                    <a href="<?php echo $item['url']; ?>" class="nav-link <?php echo $item['active'] ? 'active' : ''; ?>">
                        <span class="icon"><i data-lucide="<?php echo $item['icon']; ?>" width="20" height="20"></i></span>
                        <span class="label"><?php echo e($item['label']); ?></span>
                    </a>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="<?php echo url('pages/auth/logout.php'); ?>" class="logout-link">
            <i data-lucide="log-out" width="18" height="18"></i>
            <span>Keluar Sistem</span>
        </a>
    </div>
</aside>
