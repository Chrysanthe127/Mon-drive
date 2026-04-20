<?php
session_start();
require "config.php";

$message = "";
$foundEmail = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nom'])) {
    $nom = trim($_POST['nom']);
    
    // Recherche par nom (ou autre champ comme téléphone)
    $stmt = $pdo->prepare("SELECT email FROM utilisateurs WHERE nom = ?");
    $stmt->execute([$nom]);
    $user = $stmt->fetch();
    
    if ($user) {
        $foundEmail = $user['email'];
        $message = "Votre email a été retrouvé.";
    } else {
        $message = "Aucun utilisateur trouvé avec ce nom.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Email oublié</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-96">
    <h2 class="text-2xl font-bold mb-6 text-center">Email oublié 📧</h2>
    
    <?php if ($message): ?>
        <div class="bg-blue-100 text-blue-700 p-2 mb-4 rounded">
            <?= $message ?>
            <?php if ($foundEmail): ?>
                <br><strong><?= htmlspecialchars($foundEmail) ?></strong>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <input type="text" name="nom" placeholder="Votre nom complet"
               class="border p-3 w-full mb-4 rounded focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        <button class="bg-blue-500 hover:bg-blue-600 text-white w-full p-3 rounded font-semibold">
            Récupérer mon email
        </button>
    </form>
    
    <p class="text-center mt-4">
        <a href="login.php" class="text-blue-500">Retour à la connexion</a>
    </p>
</div>

</body>
</html>