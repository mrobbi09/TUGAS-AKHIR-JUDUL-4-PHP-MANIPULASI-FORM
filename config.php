<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_host = 'localhost';
$db_name = 'db_kontak_web'; 
$db_user = 'root';          
$db_pass = '';              

try {
    
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    
    die("ERROR: Tidak dapat terhubung ke database. " . $e->getMessage());
}
?>