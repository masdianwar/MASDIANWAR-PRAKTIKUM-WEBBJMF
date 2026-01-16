<?php
/**
 * Jadwal Kelas
 */
$pageTitle = 'Jadwal Kelas';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Jadwal.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/MataPelajaran.php';
require_once __DIR__ . '/../../models/Guru.php';

$jadwalModel = new Jadwal();
$kelasModel = new Kelas();
$mapelModel = new MataPelajaran();
$guruModel = new Guru();

$hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$kelasList = $kelasModel->all();
$selectedKelasId = $_GET['kelas_id'] ?? ($kelasList[0]['id'] ?? null);

// Fetch real schedule
$jadwalData = [];
if ($selectedKelasId) {
    $jadwalData = $jadwalModel->getByKelasGrouped($selectedKelasId);
}

$selectedKelas = null;
foreach ($kelasList as $k) {
    if ($k['id'] == $selectedKelasId) {
        $selectedKelas = $k;
        break;
    }
}

$mapelColors = [
    'Matematika' => '#6366F1',
    'Fisika' => '#22C55E',
    'Kimia' => '#F59E0B',
    'Biologi' => '#EC4899',
    'Bahasa Indonesia' => '#3B82F6',
    'Bahasa Inggris' => '#8B5CF6',
    'TIK' => '#14B8A6',
    'PPKn' => '#64748B',
    'Default' => '#94A3B8',
];

// Fetch all for modal
$allMapel = $mapelModel->all();
$allGuru = $guruModel->getAktif();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Penjadwalan</span>
        <span class="separator">/</span>
        <span>Jadwal Kelas</span>
    </div>
    <div class="page-title">
        <h1>📅 Jadwal Kelas</h1>
        <div class="no-print" style="display: flex; gap: 8px;">
            <button class="btn btn-secondary" onclick="window.print()">
                <i data-lucide="printer" width="18" height="18"></i>
                Cetak
            </button>
            <button class="btn btn-primary" onclick="openModal('modalTambahJadwal')">
                <i data-lucide="plus" width="18" height="18"></i>
                <span>Tambah Jadwal</span>
            </button>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card no-print" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px;">
        <div style="display: flex; gap: 16px; align-items: center;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="margin-bottom: 4px;">Pilih Kelas</label>
                <select class="form-control form-select" id="selectKelas" style="width: 200px;" onchange="location.href='?kelas_id='+this.value">
                    <?php foreach ($kelasList as $kelas): ?>
                        <option value="<?php echo $kelas['id']; ?>" <?php echo $kelas['id'] == $selectedKelasId ? 'selected' : ''; ?>>
                            <?php echo e($kelas['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="flex: 1;"></div>
            
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <?php foreach (array_slice($mapelColors, 0, 7) as $mapel => $color): ?>
                <div style="display: flex; align-items: center; gap: 4px; font-size: 12px;">
                    <span style="width: 12px; height: 12px; border-radius: 3px; background: <?php echo $color; ?>;"></span>
                    <?php echo $mapel; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Schedule Grid -->
<div class="card">
    <div class="card-header no-print">
        <h3 class="card-title">
            <i data-lucide="calendar" width="18" height="18" style="margin-right: 8px;"></i>
            Kelas <?php echo e($selectedKelas['nama'] ?? '-'); ?> - Semester Ganjil 2025/2026
        </h3>
    </div>
    
    <!-- Print Branding (Hidden on Web) -->
    <div class="print-only" style="text-align: center; margin-bottom: 30px;">
        <h2>JADWAL PELAJARAN</h2>
        <h3><?php echo e(SCHOOL_NAME); ?></h3>
        <p>Kelas: <?php echo e($selectedKelas['nama'] ?? '-'); ?> | Tahun Ajaran: 2025/2026</p>
        <hr>
    </div>

    <div class="card-body" style="padding: 0; overflow-x: auto;">
        <table class="table schedule-table">
            <thead>
                <tr>
                    <th style="width: 120px; text-align: center;">Jam</th>
                    <?php foreach ($hariList as $hari): ?>
                        <th style="text-align: center;"><?php echo $hari; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Grouping by time for rows
                $timeSlots = [];
                foreach ($jadwalData as $day => $items) {
                    foreach ($items as $item) {
                        $time = substr($item['jam_mulai'], 0, 5) . ' - ' . substr($item['jam_selesai'], 0, 5);
                        $timeSlots[$time] = true;
                    }
                }
                ksort($timeSlots);
                $timeSlots = array_keys($timeSlots);
                
                if (empty($timeSlots)) {
                    echo '<tr><td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">Belum ada jadwal yang diatur untuk kelas ini.</td></tr>';
                } else {
                    foreach ($timeSlots as $time):
                    ?>
                    <tr>
                        <td style="text-align: center; font-size: 12px; color: var(--text-muted); font-weight: 600;">
                            <?php echo $time; ?>
                        </td>
                        <?php foreach ($hariList as $hari): 
                            $slot = null;
                            if (isset($jadwalData[$hari])) {
                                foreach ($jadwalData[$hari] as $item) {
                                    $itemTime = substr($item['jam_mulai'], 0, 5) . ' - ' . substr($item['jam_selesai'], 0, 5);
                                    if ($itemTime === $time) {
                                        $slot = $item;
                                        break;
                                    }
                                }
                            }
                            $color = $mapelColors[$slot['mapel_nama'] ?? ''] ?? $mapelColors['Default'];
                        ?>
                        <td style="padding: 8px; vertical-align: top;">
                            <?php if ($slot): ?>
                            <div class="schedule-card" style="padding: 12px; border-radius: 8px; background: <?php echo $color . '15'; ?>; border-left: 4px solid <?php echo $color; ?>; min-height: 80px;">
                                <div style="font-weight: 700; font-size: 13px; color: var(--text-primary); margin-bottom: 6px;">
                                    <?php echo e($slot['mapel_nama']); ?>
                                </div>
                                <div style="font-size: 11px; color: var(--text-secondary); display: flex; align-items: center; gap: 4px;">
                                    <i data-lucide="user" width="12" height="12"></i>
                                    <?php echo e($slot['guru_nama']); ?>
                                </div>
                                <div style="font-size: 10px; color: var(--text-muted); margin-top: 4px; display: flex; align-items: center; gap: 4px;">
                                    <i data-lucide="map-pin" width="11" height="11"></i>
                                    <?php echo e($slot['ruangan']); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; 
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Jadwal -->
<div class="modal-overlay" id="modalTambahJadwal">
    <div class="modal" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Jadwal Baru</h3>
            <button class="modal-close" onclick="closeModal('modalTambahJadwal')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form id="formTambahJadwal">
            <input type="hidden" name="kelas_id" value="<?php echo $selectedKelasId; ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Mata Pelajaran <span class="required">*</span></label>
                    <select class="form-control form-select" name="mapel_id" required>
                        <option value="">-- Pilih Mapel --</option>
                        <?php foreach ($allMapel as $m): ?>
                            <option value="<?php echo $m['id']; ?>"><?php echo e($m['nama']); ?> (<?php echo e($m['kode']); ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Guru Pengampu <span class="required">*</span></label>
                    <select class="form-control form-select" name="guru_id" required>
                        <option value="">-- Pilih Guru --</option>
                        <?php foreach ($allGuru as $g): ?>
                            <option value="<?php echo $g['id']; ?>"><?php echo e($g['nama']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Hari <span class="required">*</span></label>
                        <select class="form-control form-select" name="hari" required>
                            <?php foreach ($hariList as $h): ?>
                                <option value="<?php echo $h; ?>"><?php echo $h; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ruangan</label>
                        <input type="text" class="form-control" name="ruangan" placeholder="R. 201">
                    </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Jam Mulai <span class="required">*</span></label>
                        <input type="time" class="form-control" name="jam_mulai" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jam Selesai <span class="required">*</span></label>
                        <input type="time" class="form-control" name="jam_selesai" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahJadwal')">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSubmitJadwal">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<style>
@media print {
    .sidebar, .navbar, .no-print, .page-header {
        display: none !important;
    }
    .main-wrapper, .main-content, .card {
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
        box-shadow: none !important;
        border: none !important;
    }
    .print-only {
        display: block !important;
    }
    .schedule-table {
        width: 100% !important;
    }
    .schedule-card {
        background: transparent !important;
        border: 1px solid #ccc !important;
        border-left: 5px solid #000 !important;
    }
}
.print-only {
    display: none;
}
.schedule-table th {
    background: var(--bg-main);
    color: var(--text-primary);
    font-weight: 600;
}
</style>

<script>
document.getElementById('formTambahJadwal').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSubmitJadwal');
    const originalText = btn.innerHTML;
    
    try {
        btn.disabled = true;
        btn.innerHTML = '<i data-lucide="loader-2" class="spin" width="18" height="18"></i> Menyimpan...';
        lucide.createIcons();
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        data.tahun_ajaran = '2025/2026'; // Default

        const response = await fetchData('<?php echo url("api/index.php/jadwal"); ?>', {
            method: 'POST',
            body: JSON.stringify(data)
        });
        
        if (response.success) {
            showToast('Jadwal berhasil ditambahkan', 'success');
            closeModal('modalTambahJadwal');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(response.message || 'Gagal menyimpan jadwal', 'error');
        }
    } catch (error) {
        showToast('Terjadi kesalahan sistem', 'error');
        console.error(error);
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
        lucide.createIcons();
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
