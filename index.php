<?php
require "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Récupération des fichiers avec informations supplémentaires (taille, date)
$stmt = $pdo->prepare("SELECT * FROM fichiers WHERE utilisateur_id = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user_id']]);
$files = $stmt->fetchAll();

// Fonction utilitaire pour formater la taille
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Mon Drive Pro | Gestion de fichiers</title>
    <!-- TailwindCSS + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Animations personnalisées */
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
        }
        .drop-zone-highlight {
            background-color: #e0e7ff;
            border-color: #4f46e5;
            transition: all 0.2s;
        }
        .progress-bar {
            transition: width 0.3s ease;
        }
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .file-card {
            animation: fadeSlideUp 0.3s ease-out forwards;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9edf2 100%);
        }
    </style>
</head>
<body class="font-sans antialiased">

    <!-- En-tête moderne avec dégradé -->
    <header class="bg-gradient-to-r from-indigo-700 to-purple-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="bg-white/20 p-2 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-cloud-upload-alt text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Mon Drive Pro</h1>
                    <p class="text-indigo-100 text-sm">Espace sécurisé de stockage</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="bg-white/20 px-4 py-2 rounded-full text-sm font-medium flex items-center gap-2">
                    <i class="fas fa-user-circle"></i>
                    <span><?= htmlspecialchars($_SESSION['nom'] ?? $_SESSION['user_id']) ?></span>
                    <span class="w-1 h-1 bg-white/60 rounded-full mx-1"></span>
                    <i class="fas fa-shield-alt"></i>
                    <span><?= $_SESSION['role'] === 'admin' ? 'Admin' : 'Utilisateur' ?></span>
                </div>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin.php" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full transition flex items-center gap-2">
                        <i class="fas fa-crown"></i> Admin
                    </a>
                <?php endif; ?>
                <a href="logout.php" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full transition flex items-center gap-2">
                    <i class="fas fa-sign-out-alt"></i> Quitter
                </a>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Carte d'upload -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-upload text-indigo-500"></i> Ajouter des fichiers
                </h2>
                <p class="text-gray-500 text-sm">Glissez vos fichiers ou cliquez pour sélectionner</p>
            </div>
            <div class="p-6">
                <div id="drop-zone" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center cursor-pointer transition-all duration-200 bg-gray-50 hover:bg-indigo-50 hover:border-indigo-400">
                    <div class="flex flex-col items-center gap-3">
                        <div class="bg-indigo-100 p-4 rounded-full">
                            <i class="fas fa-cloud-upload-alt text-3xl text-indigo-600"></i>
                        </div>
                        <div>
                            <p class="text-gray-700 font-medium">Glissez-déposez vos fichiers ici</p>
                            <p class="text-gray-400 text-sm">ou cliquez pour parcourir (max 100 Mo)</p>
                        </div>
                        <input type="file" id="fileInput" class="hidden">
                    </div>
                </div>
                <!-- Barre de progression -->
                <div id="progressContainer" class="mt-4 hidden">
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span><i class="fas fa-spinner fa-spin mr-1"></i> Téléversement en cours...</span>
                        <span id="progressPercent">0%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                        <div id="progressBar" class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2.5 rounded-full progress-bar" style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des fichiers -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center flex-wrap gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-folder-open text-indigo-500"></i> Mes fichiers
                    </h2>
                    <p class="text-gray-500 text-sm"><?= count($files) ?> fichier(s) stocké(s)</p>
                </div>
                <div class="text-sm text-gray-400">
                    <i class="fas fa-database mr-1"></i> Espace utilisé : 
                    <?php 
                        $totalSize = array_sum(array_column($files, 'taille'));
                        echo formatSize($totalSize);
                    ?>
                </div>
            </div>
            <div class="p-6">
                <?php if (count($files) === 0): ?>
                    <div class="text-center py-12">
                        <div class="bg-gray-100 inline-flex p-6 rounded-full mb-4">
                            <i class="fas fa-inbox text-4xl text-gray-400"></i>
                        </div>
                        <p class="text-gray-500 text-lg">Votre drive est vide</p>
                        <p class="text-gray-400 text-sm">Déposez vos premiers fichiers ci-dessus</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        <?php foreach ($files as $file): 
                            $ext = strtolower(pathinfo($file['nom'], PATHINFO_EXTENSION));
                            $size = isset($file['taille']) ? formatSize($file['taille']) : '--';
                            $date = isset($file['date_upload']) ? date('d/m/Y H:i', strtotime($file['date_upload'])) : '';
                            
                            // Choix de l'icône selon le type
                            $icon = 'fa-file';
                            $color = 'text-gray-500';
                            if (in_array($ext, ['mp4','avi','mov','mkv','webm'])) { $icon = 'fa-file-video'; $color = 'text-blue-500'; }
                            elseif (in_array($ext, ['jpg','png','jpeg','gif','webp','svg'])) { $icon = 'fa-file-image'; $color = 'text-green-500'; }
                            elseif (in_array($ext, ['pdf'])) { $icon = 'fa-file-pdf'; $color = 'text-red-500'; }
                            elseif (in_array($ext, ['doc','docx'])) { $icon = 'fa-file-word'; $color = 'text-indigo-500'; }
                            elseif (in_array($ext, ['xls','xlsx','csv'])) { $icon = 'fa-file-excel'; $color = 'text-emerald-500'; }
                            elseif (in_array($ext, ['ppt','pptx'])) { $icon = 'fa-file-powerpoint'; $color = 'text-orange-500'; }
                            elseif (in_array($ext, ['zip','rar','7z'])) { $icon = 'fa-file-archive'; $color = 'text-yellow-600'; }
                            elseif (in_array($ext, ['mp3','wav','ogg'])) { $icon = 'fa-file-audio'; $color = 'text-purple-500'; }
                            elseif (in_array($ext, ['sql'])) { $icon = 'fa-database'; $color = 'text-gray-600'; }
                            else { $icon = 'fa-file'; $color = 'text-gray-400'; }
                        ?>
                            <div class="file-card bg-gray-50 rounded-xl overflow-hidden border border-gray-200 card-hover">
                                <!-- Aperçu ou icône géant -->
                                <div class="h-36 flex items-center justify-center bg-gray-100">
                                    <?php if (in_array($ext, ['mp4','avi','mov','mkv'])): ?>
                                        <video class="w-full h-full object-cover" controls preload="metadata">
                                            <source src="<?= htmlspecialchars($file['chemin']) ?>">
                                        </video>
                                    <?php elseif (in_array($ext, ['jpg','png','jpeg','gif','webp'])): ?>
                                        <img src="<?= htmlspecialchars($file['chemin']) ?>" class="w-full h-full object-cover">
                                    <?php elseif (in_array($ext, ['pdf'])): ?>
                                        <iframe src="<?= htmlspecialchars($file['chemin']) ?>" class="w-full h-full"></iframe>
                                    <?php elseif (in_array($ext, ['mp3','wav'])): ?>
                                        <div class="text-center p-4">
                                            <i class="fas <?= $icon ?> text-6xl <?= $color ?>"></i>
                                            <audio controls class="w-full mt-2">
                                                <source src="<?= htmlspecialchars($file['chemin']) ?>">
                                            </audio>
                                        </div>
                                    <?php else: ?>
                                        <i class="fas <?= $icon ?> text-6xl <?= $color ?>"></i>
                                    <?php endif; ?>
                                </div>
                                <!-- Infos fichier -->
                                <div class="p-3">
                                    <p class="font-semibold text-gray-800 truncate" title="<?= htmlspecialchars($file['nom']) ?>">
                                        <?= htmlspecialchars($file['nom']) ?>
                                    </p>
                                    <div class="flex justify-between text-xs text-gray-500 mt-1">
                                        <span><i class="fas fa-weight-hanging mr-1"></i> <?= $size ?></span>
                                        <?php if ($date): ?>
                                            <span><i class="far fa-calendar-alt mr-1"></i> <?= $date ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex justify-between items-center mt-3 pt-2 border-t border-gray-200">
                                        <a href="<?= htmlspecialchars($file['chemin']) ?>" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm flex items-center gap-1">
                                            <i class="fas fa-eye"></i> Voir
                                        </a>
                                        <a href="download.php?file=<?= urlencode($file['chemin']) ?>" class="text-blue-600 hover:text-blue-800 text-sm flex items-center gap-1">
                                            <i class="fas fa-download"></i> Télécharger
                                        </a>
                                        <a href="delete.php?id=<?= $file['id'] ?>" onclick="return confirm('Supprimer définitivement ce fichier ?')" class="text-red-500 hover:text-red-700 text-sm flex items-center gap-1">
                                            <i class="fas fa-trash-alt"></i> Supprimer
                                        </a>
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
        <i class="fas fa-lock mr-1"></i> Espace sécurisé · © <?= date('Y') ?> Mon Drive Pro · Tous droits réservés
    </footer>

    <!-- Scripts upload -->
    <script>
        const dropZone = document.getElementById("drop-zone");
        const fileInput = document.getElementById("fileInput");
        const progressContainer = document.getElementById("progressContainer");
        const progressBar = document.getElementById("progressBar");
        const progressPercent = document.getElementById("progressPercent");

        // Clic sur zone
        dropZone.addEventListener("click", () => fileInput.click());

        // Drag & Drop visuel
        dropZone.addEventListener("dragover", (e) => {
            e.preventDefault();
            dropZone.classList.add("drop-zone-highlight");
        });
        dropZone.addEventListener("dragleave", () => {
            dropZone.classList.remove("drop-zone-highlight");
        });
        dropZone.addEventListener("drop", (e) => {
            e.preventDefault();
            dropZone.classList.remove("drop-zone-highlight");
            const file = e.dataTransfer.files[0];
            if (file) uploadFile(file);
        });

        // Changement input file
        fileInput.addEventListener("change", () => {
            if (fileInput.files.length) uploadFile(fileInput.files[0]);
        });

        function uploadFile(file) {
            // Limite 100 Mo
            if (file.size > 100 * 1024 * 1024) {
                alert("Fichier trop lourd (maximum 100 Mo)");
                return;
            }

            const formData = new FormData();
            formData.append("fichier", file);
            const xhr = new XMLHttpRequest();

            // Afficher progression
            progressContainer.classList.remove("hidden");
            progressBar.style.width = "0%";
            progressPercent.innerText = "0%";

            xhr.upload.addEventListener("progress", (e) => {
                if (e.lengthComputable) {
                    const percent = Math.round((e.loaded / e.total) * 100);
                    progressBar.style.width = percent + "%";
                    progressPercent.innerText = percent + "%";
                }
            });

            xhr.onload = () => {
                if (xhr.status === 200) {
                    window.location.reload();
                } else {
                    alert("Erreur lors de l'upload. Veuillez réessayer.");
                    progressContainer.classList.add("hidden");
                }
            };

            xhr.onerror = () => {
                alert("Erreur réseau. Vérifiez votre connexion.");
                progressContainer.classList.add("hidden");
            };

            xhr.open("POST", "upload.php", true);
            xhr.send(formData);
        }
    </script>
</body>
</html>