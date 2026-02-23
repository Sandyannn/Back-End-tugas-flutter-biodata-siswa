<?php
header('Content-Type: application/json');
include 'koneksi.php';

$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode([
        'success' => false, 
        'error' => 'ID mana yang mau dihapus?'
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM siswa WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    echo json_encode([
        'success' => true, 
        'message' => 'Data berhasil dihapus'
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false, 
        'error' => $e->getMessage()
    ]);
}
?>