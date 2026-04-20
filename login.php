<?php
require "config.php";

$message = "";

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nom'] = $user['nom'];

        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $message = "Email ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Connexion · Mon Drive Pro</title>
    <!-- Tailwind + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Animation de fondu et remontée */
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-card {
            animation: fadeSlideUp 0.5s ease-out;
        }
        /* Champ focus personnalisé */
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            border-color: #4f46e5;
        }
        /* Effet de survol du bouton */
        .btn-gradient {
            background: linear-gradient(95deg, #4f46e5, #7c3aed);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }
        /* Lien avec transition */
        .link-hover {
            transition: color 0.2s;
        }
        .link-hover:hover {
            color: #4f46e5;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md animate-card">
        <!-- Carte principale -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Bandeau décoratif supérieur -->
            <div class="h-2 bg-gradient-to-r from-indigo-500 to-purple-600"></div>

            <div class="p-8">
                <!-- Logo / icône -->
                <div class="flex justify-center mb-6">
                    <div class="bg-gradient-to-br from-indigo-100 to-purple-100 p-4 rounded-full shadow-inner">
                        <i class="fas fa-cloud-upload-alt text-4xl text-indigo-600"></i>
                    </div>
                </div>

                <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Connexion</h2>
                <p class="text-center text-gray-500 text-sm mb-6">Accédez à votre espace de stockage sécurisé</p>

                <?php if ($message): ?>
                    <div class="mb-5 p-3 rounded-lg bg-red-50 border-l-4 border-red-500 text-red-700 flex items-center gap-2 text-sm">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= htmlspecialchars($message) ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-envelope mr-2 text-indigo-500"></i>Adresse email
                        </label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="email" name="email" placeholder="exemple@domaine.com" required
                                   class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock mr-2 text-indigo-500"></i>Mot de passe
                        </label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="password" name="password" placeholder="••••••••" required
                                   class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition">
                        </div>
                    </div>

                    <button type="submit" class="btn-gradient w-full text-white font-semibold py-3 rounded-xl transition flex items-center justify-center gap-2 shadow-md">
                        <i class="fas fa-arrow-right"></i> Se connecter
                    </button>

                    <!-- Liens d'aide -->
                    <div class="flex justify-between text-sm mt-4">
                        <a href="forgot_password.php" class="text-gray-500 link-hover flex items-center gap-1">
                            <i class="fas fa-question-circle"></i> Mot de passe oublié ?
                        </a>
                        <a href="forgot_email.php" class="text-gray-500 link-hover flex items-center gap-1">
                            <i class="fas fa-envelope-open-text"></i> Email oublié ?
                        </a>
                    </div>

                    <div class="relative my-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="bg-white px-2 text-gray-400">Nouveau ici ?</span>
                        </div>
                    </div>

                    <a href="register.php" class="block text-center bg-gray-50 hover:bg-gray-100 text-gray-700 font-medium py-3 rounded-xl transition border border-gray-200">
                        <i class="fas fa-user-plus mr-2"></i> Créer un compte
                    </a>
                </form>
            </div>

            <div class="bg-gray-50 px-6 py-3 text-center text-xs text-gray-400 border-t border-gray-100">
                <i class="fas fa-shield-alt mr-1"></i> Espace sécurisé · Mon Drive Pro
            </div>
        </div>

        <!-- Petit texte informatif sous la carte -->
        <p class="text-center text-white/70 text-xs mt-6">
            <i class="fas fa-database"></i> Stockage cloud fiable et chiffré
        </p>
    </div>

</body>
</html>