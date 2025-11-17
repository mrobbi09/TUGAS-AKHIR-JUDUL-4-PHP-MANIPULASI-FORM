<?php
require_once 'config.php'; 
require_once 'auth_check.php'; 

if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    $id = trim($_GET['id']);
    
    $sql = "DELETE FROM kontak WHERE id = :id";
    
    if ($stmt = $pdo->prepare($sql)) {
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            header('location: index.php');
            exit;
        } else {
            echo "Oops! Terjadi kesalahan. Gagal menghapus data.";
        }
    }
    unset($stmt);
    unset($pdo);
} else {
    header('location: index.php');
    exit;
}
?>