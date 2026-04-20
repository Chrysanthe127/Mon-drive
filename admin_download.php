<?php
require "config.php";
session_start();

// 🔐 sécurité admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    die("Accès refusé");
}

// 📁 id fichier
if(!isset($_GET['id'])){
    die("Fichier manquant");
}

$id = $_GET['id'];

// 🔎 récupérer fichier en base
$stmt = $pdo->prepare("SELECT * FROM fichiers WHERE id=?");
$stmt->execute([$id]);
$file = $stmt->fetch();

if(!$file){
    die("Fichier introuvable");
}

$path = $file['chemin'];

// 🔐 sécurité chemin
if(!file_exists($path)){
    die("Fichier non trouvé sur le serveur");
}

// 🚀 téléchargement forcé
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"".basename($file['nom'])."\"");
header("Content-Length: " . filesize($path));

readfile($path);
exit;