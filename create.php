<?php
header('Content-Type: application/json');
include 'koneksi.php';

if (!isset($_POST['nis']) || !isset($_POST['nama']) || !isset($_POST['tp_lahir']) || !isset($_POST['tg_lahir']) || !isset($_POST['kelamin']) || !isset($_POST['agama']) || !isset($_POST['alamat'])) {
    echo json_encode([
        'success' => false, 
        'error' => 'Invalid input'
    ]);
    exit;
}

$nis      = $_POST['nis'];
$nama     = $_POST['nama'];
$tp_lahir = $_POST['tp_lahir'];
$tg_lahir = $_POST['tg_lahir'];
$kelamin  = $_POST['kelamin'];
$agama    = $_POST['agama'];
$alamat   = $_POST['alamat'];

try {
    $stmt = $pdo->prepare("INSERT INTO siswa (nis, nama, tp_lahir, tg_lahir, kelamin, agama, alamat) VALUES (:nis, :nama, :tp_lahir, :tg_lahir, :kelamin, :agama, :alamat)");
    $stmt->bindParam(':nis', $nis);
    $stmt->bindParam(':nama', $nama);
    $stmt->bindParam(':tp_lahir', $tp_lahir);
    $stmt->bindParam(':tg_lahir', $tg_lahir);
    $stmt->bindParam(':kelamin', $kelamin);
    $stmt->bindParam(':agama', $agama);
    $stmt->bindParam(':alamat', $alamat);
    $stmt->execute();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Siswa created successfully', 
        'id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>