<?php
session_start();
require "config.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$message = "";
$success = false;
$submittedEmail = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    $submittedEmail = htmlspecialchars($email);
    
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$user['id'], $token, $expires]);
        
        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'chrysanthenishimwe2@gmail.com';
            $mail->Password   = 'rafk qgdt kghn zwhr';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            $mail->setFrom('chrysanthenishimwe2@gmail.com', 'Mon Drive Pro');
            $mail->addAddress($email);
            
            $mail->isHTML(true);
            $mail->Subject = '🔐 Réinitialisation de votre mot de passe';
            
            $resetLink = "http://votre-site.com/reset_password.php?token=$token";
            $mail->Body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 10px;'>
                    <h2 style='color: #4f46e5;'>Réinitialisation de mot de passe</h2>
                    <p>Bonjour,</p>
                    <p>Vous avez demandé la réinitialisation de votre mot de passe. Cliquez sur le lien ci-dessous :</p>
                    <p><a href='$resetLink' style='display: inline-block; background-color: #4f46e5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Réinitialiser mon mot de passe</a></p>
                    <p>Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>
                    <a href='$resetLink'>$resetLink</a></p>
                    <p>Ce lien expire dans <strong>1 heure</strong>.</p>
                    <hr>
                    <p style='font-size: 12px; color: #888;'>Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.</p>
                </div>
            ";
            $mail->AltBody = "Bonjour,\n\nVous avez demandé la réinitialisation de votre mot de passe. Copiez ce lien : $resetLink\n\nCe lien expire dans 1 heure.";
            
            $mail->send();
            $message = "✅ Un lien de réinitialisation a été envoyé à votre adresse email (vérifiez vos spams).";
            $success = true;
        } catch (Exception $e) {
            $message = "❌ Erreur technique lors de l'envoi : {$mail->ErrorInfo}";
        }
    } else {
        $message = "❌ Aucun compte trouvé avec l'adresse email <strong>" . htmlspecialchars($email) . "</strong>.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Récupération de mot de passe | Mon Drive Pro</title>
    <!-- TailwindCSS + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card {
            backdrop-filter: blur(2px);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 40px -12px rgba(0,0,0,0.3);
        }
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            border-color: #4f46e5;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.4s ease-out;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

<div class="w-full max-w-md fade-in">
    <div class="bg-white rounded-2xl shadow-2xl card overflow-hidden">
        <!-- Entête avec dégradé -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-8 text-center">
            <div class="bg-white/20 inline-flex p-3 rounded-full mb-3">
                <i class="fas fa-key text-3xl text-white"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Mot de passe oublié ?</h1>
            <p class="text-indigo-100 text-sm mt-1">Nous allons vous aider à le réinitialiser</p>
        </div>

        <!-- Corps du formulaire -->
        <div class="p-6">
            <?php if ($message): ?>
                <div class="mb-5 p-3 rounded-lg flex items-start gap-3 <?= $success ? 'bg-green-50 border-l-4 border-green-500 text-green-800' : 'bg-red-50 border-l-4 border-red-500 text-red-800' ?>">
                    <i class="fas <?= $success ? 'fa-check-circle' : 'fa-exclamation-circle' ?> mt-0.5"></i>
                    <div class="text-sm"><?= $message ?></div>
                </div>
            <?php endif; ?>

            <?php if (!$success): ?>
                <form method="POST" class="space-y-5">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">
                            <i class="fas fa-envelope mr-2 text-indigo-500"></i>Adresse email
                        </label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="email" name="email" value="<?= $submittedEmail ?>" required
                                   class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition"
                                   placeholder="exemple@domaine.com">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Nous enverrons un lien sécurisé à cette adresse.</p>
                    </div>
                    
                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-3 rounded-xl transition transform hover:scale-[1.02] flex items-center justify-center gap-2 shadow-md">
                        <i class="fas fa-paper-plane"></i> Envoyer le lien de réinitialisation
                    </button>
                </form>
            <?php else: ?>
                <div class="text-center space-y-4">
                    <div class="bg-green-100 p-3 rounded-full w-16 h-16 flex items-center justify-center mx-auto">
                        <i class="fas fa-envelope-open-text text-green-600 text-3xl"></i>
                    </div>
                    <p class="text-gray-600">Vérifiez votre boîte de réception (et vos spams) et cliquez sur le lien reçu pour définir un nouveau mot de passe.</p>
                    <a href="login.php" class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium">
                        <i class="fas fa-arrow-left"></i> Retour à la page de connexion
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pied de page -->
        <div class="bg-gray-50 px-6 py-3 text-center border-t border-gray-200">
            <a href="login.php" class="text-sm text-gray-600 hover:text-indigo-600 transition">
                <i class="fas fa-lock mr-1"></i> Se souvenir de votre mot de passe ? Connectez-vous
            </a>
        </div>
    </div>
    <p class="text-center text-white/80 text-xs mt-6">
        <i class="fas fa-shield-alt"></i> Sécurisé par Mon Drive Pro
    </p>
</div>

</body>
</html>