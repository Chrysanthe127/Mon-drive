<?php
require "config.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM fichiers WHERE id=?");
$stmt->execute([$id]);
$file = $stmt->fetch();

if($file){
    if($_SESSION['role']=='admin' || $file['utilisateur_id']==$_SESSION['user_id']){

        unlink($file['chemin']);

        $del = $pdo->prepare("DELETE FROM fichiers WHERE id=?");
        $del->execute([$id]);
    }
}

header("Location: index.php");