<?php
/**
 * Jadwal Controller
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Jadwal.php';

class JadwalController extends Controller {
    private $jadwalModel;
    
    public function __construct() {
        parent::__construct();
        $this->checkAuth();
        $this->jadwalModel = new Jadwal();
    }
    
    /**
     * Get all schedules
     */
    public function index() {
        $kelasId = $_GET['kelas_id'] ?? null;
        if ($kelasId) {
            $data = $this->jadwalModel->getByKelas($kelasId);
        } else {
            $data = $this->jadwalModel->all();
        }
        $this->success($data);
    }
    
    /**
     * Store a new schedule
     */
    public function store() {
        $data = $this->getJsonInput();
        
        // Validation
        if (empty($data['kelas_id']) || empty($data['mapel_id']) || empty($data['guru_id']) || empty($data['hari']) || empty($data['jam_mulai']) || empty($data['jam_selesai'])) {
            $this->error('Data tidak lengkap', 400);
        }
        
        // Check conflict
        if ($this->jadwalModel->hasConflict($data['kelas_id'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'])) {
            $this->error('Terdapat konflik jadwal pada waktu tersebut', 400);
        }
        
        $id = $this->jadwalModel->create($data);
        if ($id) {
            $this->success(['id' => $id], 'Jadwal berhasil ditambahkan', 201);
        } else {
            $this->error('Gagal menambahkan jadwal');
        }
    }
    
    /**
     * Update a schedule
     */
    public function update($id) {
        $data = $this->getJsonInput();
        
        if ($this->jadwalModel->update($id, $data)) {
            $this->success(null, 'Jadwal berhasil diperbarui');
        } else {
            $this->error('Gagal memperbarui jadwal');
        }
    }
    
    /**
     * Delete a schedule
     */
    public function destroy($id) {
        if ($this->jadwalModel->delete($id)) {
            $this->success(null, 'Jadwal berhasil dihapus');
        } else {
            $this->error('Gagal menghapus jadwal');
        }
    }
}
