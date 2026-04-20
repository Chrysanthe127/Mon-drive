<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Connexion PDO, etc.

$pdo = new PDO("mysql:host=localhost;dbname=mon_drive;charset=utf8","root","");

?>