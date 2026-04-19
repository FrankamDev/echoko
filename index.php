<?php
require_once "./config/db.php";
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrinterRental - Location d'imprimantes au Cameroun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/style.css"> <!-- Garde ton ancien CSS si tu veux l'utiliser en complément -->

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .hero-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), 
                              url('https://picsum.photos/id/1015/2000/1200'); /* Remplace par ta propre image */
            background-size: cover;
            background-position: center;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }
    </style>
</head>
<body class="bg-zinc-50 text-zinc-800">

<!-- NAVBAR -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 bg-blue-600 rounded-2xl flex items-center justify-center text-white text-3xl">
                🖨️
            </div>
            <a href="./index.php" class="text-2xl font-bold tracking-tight">PrinterRental</a>
        </div>

        <div class="hidden md:flex items-center gap-8 text-sm font-medium">
            <a href="#printers" class="hover:text-blue-600 transition">Imprimantes</a>
            <a href="#why" class="hover:text-blue-600 transition">Pourquoi nous</a>
            <a href="./views/dashboard.php" class="hover:text-blue-600 transition">Comment ça marche</a>
        </div>

        <div class="flex items-center gap-4">
            <?php if(isset($_SESSION['user'])): ?>
                <a href="./views/dashboard.php" class="text-sm font-medium hover:text-blue-600">Dashboard</a>
                <a href="./views/logout.php" class="bg-red-500 text-white px-5 py-2.5 rounded-2xl text-sm font-medium hover:bg-red-600 transition">Déconnexion</a>
            <?php else: ?>
                <a href="./views/login.php" class="text-sm font-medium hover:text-blue-600">Connexion</a>
                <a href="./views/register.php" class="bg-blue-600 text-white px-6 py-2.5 rounded-2xl text-sm font-medium hover:bg-blue-700 transition">Inscription</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-bg h-screen flex items-center text-white">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-5xl md:text-7xl font-bold leading-tight mb-6 tracking-tighter">
            Louez une imprimante<br>professionnelle en un clic
        </h1>
        <p class="text-xl md:text-2xl max-w-2xl mx-auto mb-10 text-zinc-200">
            Des imprimantes de qualité partout au Cameroun. Livraison rapide • Tarifs transparents • Support 24/7
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#printers" class="bg-white text-zinc-900 px-10 py-4 rounded-3xl font-semibold text-lg hover:bg-zinc-100 transition flex items-center justify-center gap-3">
                Voir les imprimantes disponibles <i class="fas fa-arrow-right"></i>
            </a>
            <a href="./views/dashboard.php" class="border border-white/70 hover:bg-white/10 px-10 py-4 rounded-3xl font-semibold text-lg transition">
                Comment louer ?
            </a>
        </div>

        <!-- Stats rapides -->
        <div class="mt-20 grid grid-cols-3 gap-8 max-w-md mx-auto text-center">
            <div>
                <div class="text-4xl font-bold">150+</div>
                <div class="text-sm text-zinc-300">Imprimantes disponibles</div>
            </div>
            <div>
                <div class="text-4xl font-bold">98%</div>
                <div class="text-sm text-zinc-300">Clients satisfaits</div>
            </div>
            <div>
                <div class="text-4xl font-bold">24/7</div>
                <div class="text-sm text-zinc-300">Support technique</div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION IMPRIMANTES -->
<section id="printers" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-end mb-12">
            <div>
                <span class="text-blue-600 font-medium">📦 Notre catalogue</span>
                <h2 class="text-4xl font-bold mt-2">Imprimantes disponibles</h2>
            </div>
            <a href="#" class="text-blue-600 hover:underline flex items-center gap-2">
                Voir toutes <i class="fas fa-chevron-right text-xs"></i>
            </a>
        </div>

        <?php
        $stmt = $pdo->query("SELECT * FROM printers ORDER BY id DESC");
        $printers = $stmt->fetchAll();

        if (count($printers) == 0) {
            echo "<p class='text-center text-zinc-500 py-12'>Aucune imprimante disponible pour le moment.</p>";
        }
        ?>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($printers as $printer): ?>
                <div class="bg-white border border-zinc-200 rounded-3xl overflow-hidden card-hover transition-all duration-300">
                    <!-- Image placeholder (tu peux ajouter une colonne image dans ta table plus tard) -->
                    <div class="h-56 bg-zinc-100 flex items-center justify-center text-8xl">
                        🖨️
                    </div>

                    <div class="p-7">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-semibold"><?= htmlspecialchars($printer['name']) ?></h3>
                            <span class="bg-green-100 text-green-700 text-xs font-medium px-3 py-1 rounded-2xl">
                                <?= htmlspecialchars($printer['type']) ?>
                            </span>
                        </div>

                        <p class="text-zinc-600 text-sm line-clamp-2 mb-5">
                            <?= htmlspecialchars($printer['description']) ?>
                        </p>

                        <div class="flex items-center gap-4 text-sm text-zinc-500 mb-6">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-map-marker-alt"></i>
                                <?= htmlspecialchars($printer['location']) ?>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-blue-600">
                                    <?= number_format($printer['price_per_day'], 0, ',', ' ') ?> FCFA
                                </span>
                                <span class="text-zinc-400 text-sm">/ jour</span>
                            </div>
                            <a href="./views/printer-details.php?id=<?= $printer['id'] ?>" 
                               class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-medium hover:bg-blue-700 transition">
                                Voir détails
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION POURQUOI NOUS -->
<section id="why" class="py-20 bg-zinc-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold">Pourquoi choisir PrinterRental ?</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-10">
            <div class="text-center">
                <div class="w-20 h-20 mx-auto bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-4xl mb-6">🚀</div>
                <h3 class="font-semibold text-xl mb-3">Réservation instantanée</h3>
                <p class="text-zinc-600">Réservez en moins de 2 minutes, sans paperasse.</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 mx-auto bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-4xl mb-6">📍</div>
                <h3 class="font-semibold text-xl mb-3">Partout au Cameroun</h3>
                <p class="text-zinc-600">Livraison et récupération à Douala, Yaoundé, Bafoussam...</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 mx-auto bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-4xl mb-6">🛠️</div>
                <h3 class="font-semibold text-xl mb-3">Maintenance incluse</h3>
                <p class="text-zinc-600">Imprimantes toujours en parfait état. Support technique inclus.</p>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-zinc-900 text-zinc-400 py-16">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-3 text-white mb-6">
                    <span class="text-4xl">🖨️</span>
                    <span class="text-2xl font-bold">PrinterRental</span>
                </div>
                <p class="text-sm">La solution simple et fiable pour louer des imprimantes professionnelles au Cameroun.</p>
            </div>
            <div>
                <h4 class="text-white font-medium mb-4">Navigation</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">Accueil</a></li>
                    <li><a href="#printers" class="hover:text-white">Imprimantes</a></li>
                    <li><a href="#" class="hover:text-white">Tarifs</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-medium mb-4">Entreprise</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">À propos</a></li>
                    <li><a href="#" class="hover:text-white">Blog</a></li>
                    <li><a href="#" class="hover:text-white">Nous contacter</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-medium mb-4">Contact</h4>
                <p class="text-sm">Douala, Cameroun</p>
                <p class="text-sm mt-1">+237 6XX XXX XXX</p>
                <p class="text-sm">contact@printerrental.cm</p>
            </div>
        </div>
        <div class="border-t border-zinc-800 mt-16 pt-8 text-center text-xs">
            © <?= date("Y") ?> PrinterRental - Tous droits réservés
        </div>
    </div>
</footer>

</body>
</html>