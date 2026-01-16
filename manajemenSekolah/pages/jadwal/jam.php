<?php
/**
 * Pengaturan Jam Pelajaran
 */
$pageTitle = 'Pengaturan Jam';
require_once __DIR__ . '/../../includes/header.php';

// Demo data jam pelajaran
$jamPelajaran = [
    ['id' => 1, 'sesi' => 'Jam 1', 'mulai' => '07:00', 'selesai' => '07:45', 'tipe' => 'normal'],
    ['id' => 2, 'sesi' => 'Jam 2', 'mulai' => '07:45', 'selesai' => '08:30', 'tipe' => 'normal'],
    ['id' => 3, 'sesi' => 'Jam 3', 'mulai' => '08:30', 'selesai' => '09:15', 'tipe' => 'normal'],
    ['id' => 4, 'sesi' => 'Istirahat 1', 'mulai' => '09:15', 'selesai' => '09:30', 'tipe' => 'istirahat'],
    ['id' => 5, 'sesi' => 'Jam 4', 'mulai' => '09:30', 'selesai' => '10:15', 'tipe' => 'normal'],
    ['id' => 6, 'sesi' => 'Jam 5', 'mulai' => '10:15', 'selesai' => '11:00', 'tipe' => 'normal'],
    ['id' => 7, 'sesi' => 'Jam 6', 'mulai' => '11:00', 'selesai' => '11:45', 'tipe' => 'normal'],
    ['id' => 8, 'sesi' => 'Istirahat 2', 'mulai' => '11:45', 'selesai' => '12:30', 'tipe' => 'istirahat'],
    ['id' => 9, 'sesi' => 'Jam 7', 'mulai' => '12:30', 'selesai' => '13:15', 'tipe' => 'normal'],
    ['id' => 10, 'sesi' => 'Jam 8', 'mulai' => '13:15', 'selesai' => '14:00', 'tipe' => 'normal'],
];
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Penjadwalan</span>
        <span class="separator">/</span>
        <span>Pengaturan Jam</span>
    </div>
    <div class="page-title">
        <h1>⏰ Pengaturan Jam Pelajaran</h1>
        <button class="btn btn-primary" onclick="openModal('modalTambahJam')">
            <i data-lucide="plus" width="18" height="18"></i>
            <span>Tambah Sesi</span>
        </button>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 400px; gap: 20px;">
    <!-- Timeline Visual -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i data-lucide="clock" width="18" height="18" style="margin-right: 8px;"></i>
                Jadwal Sesi Harian
            </h3>
        </div>
        <div class="card-body">
            <div style="position: relative; padding-left: 100px;">
                <?php foreach ($jamPelajaran as $index => $jam): 
                    $isIstirahat = $jam['tipe'] === 'istirahat';
                ?>
                <div style="display: flex; align-items: stretch; margin-bottom: 12px;">
                    <!-- Time Label -->
                    <div style="position: absolute; left: 0; width: 80px; text-align: right; padding-right: 20px;">
                        <div style="font-weight: 600; font-size: 14px;"><?php echo $jam['mulai']; ?></div>
                        <div style="font-size: 11px; color: var(--text-muted);"><?php echo $jam['selesai']; ?></div>
                    </div>
                    
                    <!-- Timeline Dot -->
                    <div style="position: relative; display: flex; flex-direction: column; align-items: center; margin-right: 16px;">
                        <div style="width: 12px; height: 12px; border-radius: 50%; background: var(--<?php echo $isIstirahat ? 'warning' : 'primary'; ?>); z-index: 1;"></div>
                        <?php if ($index < count($jamPelajaran) - 1): ?>
                        <div style="flex: 1; width: 2px; background: var(--border); min-height: 40px;"></div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Session Card -->
                    <div style="flex: 1; padding: 12px 16px; background: <?php echo $isIstirahat ? 'var(--warning-light)' : 'var(--bg-main)'; ?>; border-radius: 8px; border-left: 3px solid var(--<?php echo $isIstirahat ? 'warning' : 'primary'; ?>);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong><?php echo e($jam['sesi']); ?></strong>
                                <span class="badge badge-<?php echo $isIstirahat ? 'warning' : 'primary'; ?>" style="margin-left: 8px;">
                                    <?php echo $isIstirahat ? '☕ Istirahat' : '📖 Belajar'; ?>
                                </span>
                            </div>
                            <span class="text-muted text-sm">45 menit</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Edit Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Cepat</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Sesi</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jamPelajaran as $jam): ?>
                    <tr>
                        <td>
                            <strong class="text-sm"><?php echo e($jam['sesi']); ?></strong>
                        </td>
                        <td>
                            <input type="time" class="form-control" value="<?php echo $jam['mulai']; ?>" style="padding: 4px 8px; width: 90px;">
                        </td>
                        <td>
                            <input type="time" class="form-control" value="<?php echo $jam['selesai']; ?>" style="padding: 4px 8px; width: 90px;">
                        </td>
                        <td>
                            <button class="btn btn-sm btn-icon btn-secondary" style="color: var(--danger);" title="Hapus">
                                <i data-lucide="trash-2" width="14" height="14"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary" style="width: 100%;">
                <i data-lucide="save" width="18" height="18"></i>
                Simpan Perubahan
            </button>
        </div>
    </div>
</div>

<!-- Modal Tambah Jam -->
<div class="modal-overlay" id="modalTambahJam">
    <div class="modal" style="max-width: 400px;">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Sesi Baru</h3>
            <button class="modal-close" onclick="closeModal('modalTambahJam')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form action="" method="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Sesi <span class="required">*</span></label>
                    <input type="text" class="form-control" name="sesi" required placeholder="Jam 9">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Waktu Mulai</label>
                        <input type="time" class="form-control" name="mulai" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Waktu Selesai</label>
                        <input type="time" class="form-control" name="selesai" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Tipe Sesi</label>
                    <select class="form-control form-select" name="tipe">
                        <option value="normal">Normal (Belajar)</option>
                        <option value="istirahat">Istirahat</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahJam')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
