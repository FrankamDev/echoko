<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// total bookings
if ($user['role'] == 'admin') {
    $total = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $pending = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();
    $approved = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'approved'")->fetchColumn();
    $cancelled = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'cancelled'")->fetchColumn();
}

// client stats
if ($user['role'] == 'client') {
    $total = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
    $total->execute([$user['id']]);
    $total = $total->fetchColumn();

    $pending = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'pending'");
    $pending->execute([$user['id']]);
    $pending = $pending->fetchColumn();

    $approved = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'approved'");
    $approved->execute([$user['id']]);
    $approved = $approved->fetchColumn();

    $cancelled = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'cancelled'");
    $cancelled->execute([$user['id']]);
    $cancelled = $cancelled->fetchColumn();
}


if ($user['role'] == 'fournisseur') {

    $total = $pdo->prepare("
        SELECT COUNT(*) 
        FROM bookings 
        JOIN printers ON bookings.printer_id = printers.id 
        WHERE printers.user_id = ?
    ");
    $total->execute([$user['id']]);
    $total = $total->fetchColumn();

    $pending = $approved = $cancelled = 0;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PrinterRental</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="../index.php" class="logo">🖨️ PrinterRental</a>
            <div class="nav-links">
                <span>Bienvenue, <strong><?= htmlspecialchars($user['name']) ?></strong></span>
                <a href="../index.php">Accueil</a>
                <a href="logout.php" class="logout-btn">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        
        
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Tableau de bord</h3>
            </div>
            <ul class="sidebar-menu">
                <li class="active"><a href="#">Accueil</a></li>
                <li><a href="#">Mes réservations</a></li>
                <?php if ($user['role'] == 'admin'): ?>
                    <li><a href="#">Gestion imprimantes</a></li>
                    <li><a href="#">Tous les utilisateurs</a></li>
                <?php endif; ?>
                <?php if ($user['role'] == 'fournisseur'): ?>
                    <li><a href="#">Mes imprimantes</a></li>
                <?php endif; ?>
            </ul>
        </aside>

        <!-- Main Content -->
                <!-- Main Content -->
        <main class="main-content">

            <!-- Messages de succès / erreur -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert success">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert error">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Header -->
            <header class="dashboard-header">
                <h1>Bonjour <?= htmlspecialchars($user['name']) ?> 👋</h1>
                <p class="role-badge"><?= ucfirst($user['role']) ?></p>
            </header>

            <!-- Stats Cards (optionnel pour l'instant) -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Réservations totales</h4>
                    <div class="stat-number"><?= count($bookings ?? []) ?></div>
                </div>
            </div>

            <!-- Contenu selon le rôle -->
            <?php if ($user['role'] == 'admin'): ?>

                <section class="section">
                    <h2>Toutes les réservations</h2>

                    <?php
                    $stmt = $pdo->query("
                        SELECT bookings.*, users.name AS user_name, printers.name AS printer_name 
                        FROM bookings 
                        JOIN users ON bookings.user_id = users.id 
                        JOIN printers ON bookings.printer_id = printers.id 
                        ORDER BY bookings.id DESC
                    ");
                    $bookings = $stmt->fetchAll();
                    ?>

                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Imprimante</th>
                                    <th>Période</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($bookings)): ?>
                                    <tr><td colspan="5" style="text-align:center; padding:2rem;">Aucune réservation pour le moment.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($bookings as $b): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($b['user_name']) ?></td>
                                        <td><?= htmlspecialchars($b['printer_name']) ?></td>
                                        <td><?= htmlspecialchars($b['start_date']) ?> → <?= htmlspecialchars($b['end_date']) ?></td>
                                        <td>
                                            <span class="status <?= htmlspecialchars($b['status'] ?? 'pending') ?>">
                                                <?= ucfirst($b['status'] ?? 'pending') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($b['status'] == 'pending' || empty($b['status'])): ?>
                                                <a href="../controllers/bookingController.php?action=approve&id=<?= $b['id'] ?>" 
                                                   class="btn-small approve" 
                                                   onclick="return confirm('Valider cette réservation ?')">
                                                    Valider
                                                </a>
                                                <a href="../controllers/bookingController.php?action=cancel&id=<?= $b['id'] ?>" 
                                                   class="btn-small cancel" 
                                                   onclick="return confirm('Annuler cette réservation ?')">
                                                    Refuser
                                                </a>
                                            <?php else: ?>
                                                <span style="color:#64748b; font-size:0.9rem;">Déjà traité</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

            <?php elseif ($user['role'] == 'client'): ?>
                <!-- Ton code client reste le même que précédemment -->
                <section class="section">
                    <h2>Mes réservations</h2>
                    <?php
                    $stmt = $pdo->prepare("
                        SELECT bookings.*, printers.name AS printer_name 
                        FROM bookings 
                        JOIN printers ON bookings.printer_id = printers.id 
                        WHERE bookings.user_id = ? 
                        ORDER BY bookings.id DESC
                    ");
                    $stmt->execute([$user['id']]);
                    $bookings = $stmt->fetchAll();
                    ?>
                    <!-- ... (le reste du tableau client) ... -->
                </section>

            <?php endif; ?>

        </main>
    </div>

</body>
</html>