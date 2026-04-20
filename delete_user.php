<?php
require "config.php";
session_start();

if($_SESSION['role']!='admin'){
    die("refus");
}

$id = $_GET['id'];

$pdo->prepare("DELETE FROM utilisateurs WHERE id=?")->execute([$id]);

header("Location: admin.php");