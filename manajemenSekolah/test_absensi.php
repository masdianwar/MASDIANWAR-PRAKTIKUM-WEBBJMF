<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'models/Model.php';
require_once 'models/Absensi.php';

$db = Database::getInstance();
$absensiModel = new Absensi();

$kelas = $db->fetchOne("SELECT id FROM kelas WHERE nama = 'XII-A'");
if ($kelas) {
    echo "XII-A ID: " . $kelas['id'] . "\n";
    $siswa = $absensiModel->getSiswaAbsensi($kelas['id'], date('Y-m-d'));
    echo "Siswa Count: " . count($siswa) . "\n";
    print_r($siswa);
} else {
    echo "XII-A not found\n";
}
