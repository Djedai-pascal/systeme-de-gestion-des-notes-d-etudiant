<?php
// Pour afficher les erreurs de connexion à la base de données 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
try {
    $pdo = new PDO("mysql:host=localhost;dbname=isim_version_pro;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>