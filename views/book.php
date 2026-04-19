<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_GET['id'])) {
    die("Erreur : Imprimante introuvable");
}

$printer_id = $_GET['id'];

if (!isset($_SESSION['user'])) {
    $_SESSION['redirect_after_login'] = "book.php?id=" . $printer_id;
    header("Location: register.php");
    exit;
}

// Récupérer les infos de l'imprimante
$stmt = $pdo->prepare("SELECT * FROM printers WHERE id = ?");
$stmt->execute([$printer_id]);
$printer = $stmt->fetch();

if (!$printer) {
    die("Imprimante non trouvée");
}

// Récupérer les messages de session
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver - <?= htmlspecialchars($printer['name']) ?> - PrinterRental</title>
    <link rel="stylesheet" href="../assets/css/booking.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="../index.php" class="logo">🖨️ PrinterRental</a>
            <div class="nav-links">
                <a href="../index.php">Accueil</a>
                <a href="../index.php#printers">Imprimantes</a>
            </div>
        </div>
    </nav>

    <main class="booking-page">
        <div class="booking-container">
            
            <!-- Résumé imprimante -->
            <div class="printer-summary">
                <div class="printer-icon">🖨️</div>
                <h1><?= htmlspecialchars($printer['name']) ?></h1>
                <p class="printer-type"><?= htmlspecialchars($printer['type']) ?> • <?= htmlspecialchars($printer['location']) ?></p>
                <div class="price">
                    <?= number_format($printer['price_per_day'], 0, ',', ' ') ?> FCFA <span>/ jour</span>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="booking-form">
                <h2>Choisissez vos dates</h2>

                <?php if ($success): ?>
                    <div class="alert success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="../controllers/bookingController.php" method="POST">
                    <input type="hidden" name="printer_id" value="<?= $printer_id ?>">

                    <div class="form-group">
                        <label>Date de début</label>
                        <input type="date" name="start_date" required>
                    </div>

                    <div class="form-group">
                        <label>Date de fin</label>
                        <input type="date" name="end_date" required>
                    </div>

                    <button type="submit" name="book" class="btn-reserve">
                        Confirmer la réservation
                    </button>
                </form>

                <div class="info-note">
                    <p><strong>Important :</strong> La réservation sera mise en « attente » puis confirmée par l’administrateur.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>© <?= date("Y") ?> PrinterRental - Tous droits réservés</p>
    </footer>

</body>
</html>