<?php
header('Content-Type: application/json');
include 'koneksi.php';

try {
    $stmt = $pdo->query("SELECT * FROM siswa");
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($data);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>