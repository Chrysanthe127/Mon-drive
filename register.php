<?php
require "config.php";

if(isset($_POST['nom'])){
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO utilisateurs(nom,email,mot_de_passe) VALUES (?,?,?)");
    $stmt->execute([$nom,$email,$password]);

    echo "Compte créé <a href='login.php'>Se connecter</a>";
}
?>

<form method="POST">
    <input type="text" name="nom" placeholder="Nom" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button>S'inscrire</button>
</form>