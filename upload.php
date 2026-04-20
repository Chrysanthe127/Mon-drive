<?php
require "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔐 Vérification connexion
if(!isset($_SESSION['user_id'])){
    exit("❌ Vous devez être connecté");
}

// 📁 Vérifier fichier
if(!isset($_FILES['fichier']) || $_FILES['fichier']['error'] != 0){
    exit("❌ Aucun fichier valide");
}

$file = $_FILES['fichier'];

$nomOriginal = basename($file['name']);
$tmp = $file['tmp_name'];
$taille = $file['size'];

// 🔎 Extension
$ext = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));

// 🎯 TYPES COMPLETS
$videos = ['mp4','avi','mov','mkv'];
$images = ['jpg','jpeg','png','gif','webp'];
$docs   = ['pdf','doc','docx','ppt','pptx','xls','xlsx','csv'];
$archives = ['zip','rar','7z'];
$sqls   = ['sql'];
$audios = ['mp3','wav','ogg'];

// ❌ validation type
$allowed = array_merge($videos,$images,$docs,$archives,$sqls,$audios);

if(!in_array($ext,$allowed)){
    exit("❌ Type de fichier non autorisé");
}

// 📦 limite globale (100MB)
if($taille > 100 * 1024 * 1024){
    exit("❌ Fichier trop lourd (max 100MB)");
}

// 📁 dossier principal
$baseDir = "uploads/";

$folder = $baseDir;

if(in_array($ext,$videos)){
    $folder .= "videos/";
}
elseif(in_array($ext,$images)){
    $folder .= "images/";
}
elseif(in_array($ext,$docs)){
    $folder .= "documents/";
}
elseif(in_array($ext,$archives)){
    $folder .= "archives/";
}
elseif(in_array($ext,$sqls)){
    $folder .= "sql/";
}
elseif(in_array($ext,$audios)){
    $folder .= "audios/";
}

// 📁 créer dossier si n'existe pas
if(!is_dir($folder)){
    mkdir($folder, 0777, true);
}

// 🆔 nom sécurisé
$safeName = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $nomOriginal);
$newName = uniqid() . "_" . $safeName;

$path = $folder . $newName;

// 🚀 upload
if(move_uploaded_file($tmp, $path)){

    $stmt = $pdo->prepare("
        INSERT INTO fichiers(utilisateur_id, nom, chemin, type, taille)
        VALUES (?,?,?,?,?)
    ");

    $stmt->execute([
        $_SESSION['user_id'],
        $nomOriginal,
        $path,
        $ext,
        $taille
    ]);

    echo "✅ Upload réussi";

} else {
    echo "❌ Erreur serveur upload";
}