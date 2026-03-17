<?php
// delete.php - Menghapus kartu Pokemon
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("SELECT foto FROM kartu_pokemon WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $kartu = $stmt->fetch();
    
    if ($kartu && $kartu['foto'] && file_exists("uploads/" . $kartu['foto'])) {
        unlink("uploads/" . $kartu['foto']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM kartu_pokemon WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: index.php");
exit();
?>