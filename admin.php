<?php
require "config.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die("❌ Accès refusé");
}

// Statistiques
$totalUsers = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
$totalFiles = $pdo->query("SELECT COUNT(*) FROM fichiers")->fetchColumn();
$totalSize = $pdo->query("SELECT SUM(taille) FROM fichiers")->fetchColumn();
$totalSizeMB = round($totalSize / 1024 / 1024, 2);

// Récupération des utilisateurs
$users = $pdo->query("SELECT * FROM utilisateurs ORDER BY id DESC")->fetchAll();

// Récupération des fichiers avec email utilisateur
$files = $pdo->query("SELECT f.*, u.email 
                      FROM fichiers f 
                      JOIN utilisateurs u ON f.utilisateur_id = u.id
                      ORDER BY f.id DESC")->fetchAll();

// Fonction pour formater la taille
function formatSize($bytes) {
    if ($bytes === 0) return '0 B';
    $units = ['B', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes, 1024));
    return round($bytes / pow(1024, $i), 1) . ' ' . $units[$i];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | Mon Drive Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9edf2 100%);
        }
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
        }
        .stat-card {
            transition: all 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .table-row-hover:hover {
            background-color: #f9fafb;
        }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up {
            animation: fadeSlideUp 0.4s ease-out forwards;
        }
        .btn-danger {
            transition: all 0.2s;
        }
        .btn-danger:hover {
            background-color: #dc2626;
            color: white;
        }
    </style>
</head>
<body class="font-sans antialiased">

    <!-- En-tête avec dégradé -->
    <header class="bg-gradient-to-r from-indigo-700 to-purple-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="bg-white/20 p-2 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-chalkboard-user text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Administration</h1>
                    <p class="text-indigo-100 text-sm">Gestion complète de la plateforme</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="bg-white/20 px-4 py-2 rounded-full text-sm font-medium flex items-center gap-2">
                    <i class="fas fa-user-shield"></i>
                    <span><?= htmlspecialchars($_SESSION['nom'] ?? 'Admin') ?></span>
                </div>
                <a href="index.php" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full transition flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Retour au Drive
                </a>
                <a href="logout.php" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full transition flex items-center gap-2">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Cartes statistiques -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Carte utilisateurs -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden stat-card">
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Utilisateurs</p>
                        <p class="text-3xl font-bold text-gray-800"><?= $totalUsers ?></p>
                    </div>
                    <div class="bg-indigo-100 p-3 rounded-full">
                        <i class="fas fa-users text-indigo-600 text-xl"></i>
                    </div>
                </div>
                <div class="bg-indigo-50 px-6 py-2 text-xs text-indigo-600">
                    <i class="fas fa-chart-line mr-1"></i> Comptes actifs
                </div>
            </div>
            <!-- Carte fichiers -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden stat-card">
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Fichiers stockés</p>
                        <p class="text-3xl font-bold text-gray-800"><?= $totalFiles ?></p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="bg-blue-50 px-6 py-2 text-xs text-blue-600">
                    <i class="fas fa-database mr-1"></i> Documents, images, vidéos...
                </div>
            </div>
            <!-- Carte espace utilisé -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden stat-card">
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Espace utilisé</p>
                        <p class="text-3xl font-bold text-gray-800"><?= $totalSizeMB ?> MB</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-cloud-upload-alt text-purple-600 text-xl"></i>
                    </div>
                </div>
                <div class="bg-purple-50 px-6 py-2 text-xs text-purple-600">
                    <i class="fas fa-chart-pie mr-1"></i> Stockage global
                </div>
            </div>
        </div>

        <!-- Section utilisateurs -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8 fade-up">
            <div class="border-b border-gray-100 px-6 py-4 flex justify-between items-center flex-wrap gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-users text-indigo-500"></i> Utilisateurs inscrits
                    </h2>
                    <p class="text-gray-500 text-sm">Gérer les comptes et leurs accès</p>
                </div>
                <a href="register.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm transition flex items-center gap-2">
                    <i class="fas fa-user-plus"></i> Ajouter un utilisateur
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3 text-left">ID</th>
                            <th class="px-6 py-3 text-left">Nom</th>
                            <th class="px-6 py-3 text-left">Email</th>
                            <th class="px-6 py-3 text-left">Rôle</th>
                            <th class="px-6 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($users as $u): ?>
                        <tr class="table-row-hover transition">
                            <td class="px-6 py-3 font-mono text-xs"><?= $u['id'] ?></td>
                            <td class="px-6 py-3 font-medium text-gray-800"><?= htmlspecialchars($u['nom']) ?></td>
                            <td class="px-6 py-3 text-gray-600"><?= htmlspecialchars($u['email']) ?></td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-medium <?= $u['role'] == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-green-100 text-green-700' ?>">
                                    <?= $u['role'] == 'admin' ? 'Administrateur' : 'Utilisateur' ?>
                                </span>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                    <a href="delete_user.php?id=<?= $u['id'] ?>" onclick="return confirm('Supprimer définitivement cet utilisateur ?')" class="text-red-500 hover:text-red-700 transition btn-danger px-2 py-1 rounded text-xs inline-flex items-center gap-1">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">Vous-même</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section fichiers -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden fade-up">
            <div class="border-b border-gray-100 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-folder-open text-indigo-500"></i> Tous les fichiers (<?= $totalFiles ?>)
                </h2>
                <p class="text-gray-500 text-sm">Visualisation et gestion centralisée</p>
            </div>
            <div class="p-6">
                <?php if (count($files) === 0): ?>
                    <div class="text-center py-12">
                        <i class="fas fa-folder-open text-5xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">Aucun fichier uploadé pour le moment</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        <?php foreach ($files as $f):
                            $ext = strtolower(pathinfo($f['nom'], PATHINFO_EXTENSION));
                            $icon = 'fa-file';
                            $color = 'text-gray-500';
                            if (in_array($ext, ['mp4','avi','mov','mkv'])) { $icon = 'fa-file-video'; $color = 'text-blue-500'; }
                            elseif (in_array($ext, ['jpg','png','jpeg','gif','webp'])) { $icon = 'fa-file-image'; $color = 'text-green-500'; }
                            elseif (in_array($ext, ['pdf'])) { $icon = 'fa-file-pdf'; $color = 'text-red-500'; }
                            elseif (in_array($ext, ['doc','docx'])) { $icon = 'fa-file-word'; $color = 'text-indigo-500'; }
                            elseif (in_array($ext, ['xls','xlsx','csv'])) { $icon = 'fa-file-excel'; $color = 'text-emerald-500'; }
                            elseif (in_array($ext, ['zip','rar','7z'])) { $icon = 'fa-file-archive'; $color = 'text-yellow-600'; }
                            else { $icon = 'fa-file'; $color = 'text-gray-400'; }
                            $size = isset($f['taille']) ? formatSize($f['taille']) : '--';
                        ?>
                            <div class="border border-gray-200 rounded-xl p-4 bg-gray-50 hover:shadow-md transition card-hover">
                                <div class="flex items-start gap-3">
                                    <div class="text-3xl <?= $color ?>">
                                        <i class="fas <?= $icon ?>"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-800 truncate" title="<?= htmlspecialchars($f['nom']) ?>">
                                            <?= htmlspecialchars($f['nom']) ?>
                                        </p>
                                        <div class="flex flex-wrap gap-x-3 gap-y-1 text-xs text-gray-500 mt-1">
                                            <span><i class="fas fa-user mr-1"></i> <?= htmlspecialchars($f['email']) ?></span>
                                            <span><i class="fas fa-weight-hanging mr-1"></i> <?= $size ?></span>
                                        </div>
                                        <div class="flex justify-between items-center mt-3 pt-2 border-t border-gray-200">
                                            <a href="<?= htmlspecialchars($f['chemin']) ?>" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm flex items-center gap-1">
                                                <i class="fas fa-eye"></i> Voir
                                            </a>
                                            <a href="download.php?file=<?= urlencode($f['chemin']) ?>" class="text-blue-600 hover:text-blue-800 text-sm flex items-center gap-1">
                                                <i class="fas fa-download"></i> Télécharger
                                            </a>
                                            <a href="delete.php?id=<?= $f['id'] ?>" onclick="return confirm('Supprimer ce fichier ?')" class="text-red-500 hover:text-red-700 text-sm flex items-center gap-1">
                                                <i class="fas fa-trash-alt"></i> Supprimer
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Pied de page -->
    <footer class="text-center text-gray-500 text-xs py-6 mt-8 border-t border-gray-200">
        <i class="fas fa-shield-alt mr-1"></i> Administration sécurisée · Mon Drive Pro · © <?= date('Y') ?>
    </footer>

</body>
</html>