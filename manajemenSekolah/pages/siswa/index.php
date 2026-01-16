<?php
/**
 * Manajemen Siswa - List Page with Full CRUD
 */
$pageTitle = 'Manajemen Siswa';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Siswa.php';
require_once __DIR__ . '/../../models/Kelas.php';

// Initialize models
$siswaModel = new Siswa();
$kelasModel = new Kelas();

// Fetch data from database
$siswaList = $siswaModel->allWithKelas();
$kelasList = $kelasModel->getList();

// Convert to JSON for JavaScript
$siswaJson = json_encode($siswaList);
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Data Master</span>
        <span class="separator">/</span>
        <span>Siswa</span>
    </div>
    <div class="page-title">
        <h1>👨‍🎓 Manajemen Siswa</h1>
        <button class="btn btn-primary" onclick="resetFormToAddMode('modalSiswaForm', 'Tambah Siswa Baru')">
            <i data-lucide="plus" width="18" height="18"></i>
            <span>Tambah Siswa</span>
        </button>
    </div>
</div>

<!-- Filters Card -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px;">
        <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center;">
            <!-- Search -->
            <div class="search-box" style="flex: 1; min-width: 250px;">
                <i data-lucide="search" width="18" height="18" class="search-icon"></i>
                <input type="text" id="searchSiswa" placeholder="Cari NIS atau nama siswa..." class="form-control" style="padding-left: 40px;">
            </div>
            
            <!-- Filter Kelas -->
            <select class="form-control form-select" id="filterKelas" style="width: 150px;">
                <option value="">Semua Kelas</option>
                <?php foreach ($kelasList as $kelas): ?>
                    <option value="<?php echo e($kelas['nama']); ?>"><?php echo e($kelas['nama']); ?></option>
                <?php endforeach; ?>
            </select>
            
            <!-- Filter Status -->
            <select class="form-control form-select" id="filterStatus" style="width: 140px;">
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
            
            <!-- Export Dropdown -->
            <div class="export-dropdown">
                <button class="btn btn-secondary" onclick="toggleExportMenu(this)">
                    <i data-lucide="download" width="18" height="18"></i>
                    <span>Export</span>
                    <i data-lucide="chevron-down" width="16" height="16"></i>
                </button>
                <div class="export-menu">
                    <div class="export-menu-item" onclick="exportToCSV('tableSiswa', 'data_siswa')">
                        <i data-lucide="file-spreadsheet" width="18" height="18" style="color: var(--success);"></i>
                        Export ke Excel/CSV
                    </div>
                    <div class="export-menu-item" onclick="exportToPDF('tableSiswa', 'Data Siswa')">
                        <i data-lucide="file-text" width="18" height="18" style="color: var(--danger);"></i>
                        Export ke PDF
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-container">
            <table class="table" id="tableSiswa">
                <thead>
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th style="width: 60px;">Foto</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>JK</th>
                        <th>Status</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($siswaList as $siswa): ?>
                    <tr data-id="<?php echo $siswa['id']; ?>">
                        <td>
                            <input type="checkbox" class="form-check-input row-checkbox" value="<?php echo $siswa['id']; ?>">
                        </td>
                        <td>
                            <div class="user-avatar" style="width: 36px; height: 36px; font-size: 12px;">
                                <?php echo strtoupper(substr($siswa['nama'], 0, 2)); ?>
                            </div>
                        </td>
                        <td><code><?php echo e($siswa['nis']); ?></code></td>
                        <td><strong><?php echo e($siswa['nama']); ?></strong></td>
                        <td><?php echo e($siswa['kelas_nama'] ?? '-'); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $siswa['jenis_kelamin'] === 'L' ? 'info' : 'primary'; ?>">
                                <?php echo $siswa['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo $siswa['status'] === 'Aktif' ? 'success' : 'danger'; ?>">
                                <?php echo e($siswa['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 4px;">
                                <button class="btn btn-sm btn-icon btn-secondary" title="Lihat Detail" 
                                        onclick="viewSiswa(<?php echo $siswa['id']; ?>)">
                                    <i data-lucide="eye" width="16" height="16"></i>
                                </button>
                                <button class="btn btn-sm btn-icon btn-secondary" title="Edit"
                                        onclick="editSiswa(<?php echo $siswa['id']; ?>)">
                                    <i data-lucide="edit" width="16" height="16"></i>
                                </button>
                                <button class="btn btn-sm btn-icon btn-secondary" title="Hapus" style="color: var(--danger);"
                                        onclick="deleteSiswa(<?php echo $siswa['id']; ?>, '<?php echo e($siswa['nama']); ?>')">
                                    <i data-lucide="trash-2" width="16" height="16"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center;">
        <span class="text-muted text-sm">Menampilkan 1-<?php echo count($siswaList); ?> dari <?php echo count($siswaList); ?> siswa</span>
        <div class="pagination">
            <button class="pagination-btn" disabled>&laquo;</button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">2</button>
            <button class="pagination-btn">3</button>
            <button class="pagination-btn">&raquo;</button>
        </div>
    </div>
</div>

<!-- Modal Form Siswa (Add/Edit) -->
<div class="modal-overlay" id="modalSiswaForm">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title">
                <i data-lucide="user-plus" width="20" height="20" style="margin-right: 8px;"></i>
                Tambah Siswa Baru
            </h3>
            <button class="modal-close" onclick="closeModal('modalSiswaForm')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form action="" method="POST" id="formSiswa" onsubmit="return handleSiswaSubmit(event)">
            <input type="hidden" name="id" value="">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 120px 1fr; gap: 24px;">
                    <!-- Photo Upload -->
                    <div style="text-align: center;">
                        <div class="user-avatar" id="previewAvatar" style="width: 100px; height: 100px; font-size: 32px; margin: 0 auto 12px;">
                            <i data-lucide="user" width="40" height="40"></i>
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary">
                            <i data-lucide="upload" width="14" height="14"></i>
                            Upload
                        </button>
                    </div>
                    
                    <!-- Form Fields -->
                    <div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label class="form-label">NIS <span class="required">*</span></label>
                                <input type="text" class="form-control" name="nis" required placeholder="12345xxx">
                            </div>
                            <div class="form-group">
                                <label class="form-label">NISN</label>
                                <input type="text" class="form-control" name="nisn" placeholder="00xxxxxxxx">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" class="form-control" name="nama" required placeholder="Nama lengkap siswa">
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label class="form-label">Jenis Kelamin <span class="required">*</span></label>
                                <select class="form-control form-select" name="jenis_kelamin" required>
                                    <option value="">Pilih...</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kelas <span class="required">*</span></label>
                                <select class="form-control form-select" name="kelas_id" required>
                                    <option value="">Pilih Kelas...</option>
                                    <?php foreach ($kelasList as $kelas): ?>
                                        <option value="<?php echo $kelas['id']; ?>"><?php echo e($kelas['nama']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" placeholder="Kota">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tgl_lahir">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="2" placeholder="Alamat lengkap"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-control form-select" name="status">
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalSiswaForm')">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save" width="18" height="18"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Load modals.js -->
<script src="<?php echo asset('js/modals.js'); ?>"></script>

<script>
// Store siswa data for client-side operations
const siswaData = <?php echo $siswaJson; ?>;
const API_BASE = '<?php echo url('api'); ?>';

// Find siswa by ID
function findSiswaById(id) {
    return siswaData.find(s => s.id == id);
}

// View Siswa Detail
function viewSiswa(id) {
    const siswa = findSiswaById(id);
    if (!siswa) return;
    
    // Format data for display
    const displayData = {
        'NIS': siswa.nis,
        'NISN': siswa.nisn || '-',
        'Nama Lengkap': siswa.nama,
        'Jenis Kelamin': siswa.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
        'Kelas': siswa.kelas_nama || '-',
        'Tempat Lahir': siswa.tempat_lahir || '-',
        'Tanggal Lahir': siswa.tanggal_lahir ? new Date(siswa.tanggal_lahir).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) : '-',
        'Alamat': siswa.alamat || '-',
        'Status': siswa.status
    };
    
    openViewModal(displayData, 'Detail Siswa - ' + siswa.nama, {
        foto: siswa.foto || null,
        initials: siswa.nama.substring(0, 2).toUpperCase(),
        color: siswa.jenis_kelamin === 'P' ? 'linear-gradient(135deg, #EC4899, #DB2777)' : 'linear-gradient(135deg, #3B82F6, #2563EB)'
    });
}

// Edit Siswa
function editSiswa(id) {
    const siswa = findSiswaById(id);
    if (!siswa) return;
    
    openEditModal('modalSiswaForm', siswa, 'Edit Data Siswa');
}

// Delete Siswa
function deleteSiswa(id, nama) {
    openDeleteModal(nama, function() {
        // Make API call to delete
        fetch(`${API_BASE}/siswa/${id}`, {
            method: 'DELETE',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const row = document.querySelector(`tr[data-id="${id}"]`);
                if (row) {
                    row.style.animation = 'fadeOut 0.3s ease';
                    setTimeout(() => row.remove(), 300);
                }
                // Remove from local data
                const index = siswaData.findIndex(s => s.id == id);
                if (index > -1) siswaData.splice(index, 1);
                showToast(data.message, 'success');
            } else {
                showToast(data.message || 'Gagal menghapus data', 'error');
            }
        })
        .catch(() => showToast('Terjadi kesalahan', 'error'));
    });
}

// Handle form submit
function handleSiswaSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const id = formData.get('id');
    
    // Convert to JSON
    const data = Object.fromEntries(formData.entries());
    
    const url = id ? `${API_BASE}/siswa/${id}` : `${API_BASE}/siswa`;
    const method = id ? 'PUT' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast(result.message, 'success');
            closeModal('modalSiswaForm');
            // Reload page to show updated data
            setTimeout(() => location.reload(), 500);
        } else {
            showToast(result.message || 'Gagal menyimpan data', 'error');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
    
    return false;
}

// Select all checkbox
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.row-checkbox').forEach(cb => {
        cb.checked = this.checked;
    });
});

// Search filter
document.getElementById('searchSiswa')?.addEventListener('input', debounce(function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('#tableSiswa tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
}, 300));

// Filter by kelas
document.getElementById('filterKelas')?.addEventListener('change', function() {
    filterTable();
});

// Filter by status
document.getElementById('filterStatus')?.addEventListener('change', function() {
    filterTable();
});

function filterTable() {
    const kelas = document.getElementById('filterKelas').value.toLowerCase();
    const status = document.getElementById('filterStatus').value.toLowerCase();
    
    document.querySelectorAll('#tableSiswa tbody tr').forEach(row => {
        const rowKelas = row.cells[4]?.textContent.toLowerCase().trim();
        const rowStatus = row.cells[6]?.textContent.toLowerCase().trim();
        
        const matchKelas = !kelas || rowKelas === kelas;
        const matchStatus = !status || rowStatus === status;
        
        row.style.display = (matchKelas && matchStatus) ? '' : 'none';
    });
}

// Add fade out animation
const styleSheet = document.createElement('style');
styleSheet.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; transform: translateX(0); }
        to { opacity: 0; transform: translateX(-20px); }
    }
`;
document.head.appendChild(styleSheet);
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
