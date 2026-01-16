<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
$db = Database::getInstance();

$tables = ['jadwal', 'mata_pelajaran', 'guru', 'kelas'];
foreach ($tables as $table) {
    try {
        $count = $db->fetchOne("SELECT COUNT(*) as total FROM $table");
        echo "$table: " . ($count['total'] ?? 0) . " records\n";
    } catch (Exception $e) {
        echo "$table: Error - " . $e->getMessage() . "\n";
    }
}
