<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_GET['id'])) {
    die("Imprimante introuvable");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM printers WHERE id = ?");
$stmt->execute([$id]);

$printer = $stmt->fetch();

if (!$printer) {
    die("Imprimante non trouvée");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($printer['name']) ?> - PrinterRental</title>
    <link rel="stylesheet" href="../assets/css/details.css">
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

    <main class="main-content">
        <div class="details-container">
            
            <!-- Image Section -->
            <div class="image-section">
                <div class="printer-image">
                    🖨️
                </div>
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <h1><?= htmlspecialchars($printer['name']) ?></h1>
                
                <div class="price-tag">
                    <span class="price"><?= number_format($printer['price_per_day'], 0, ',', ' ') ?> FCFA</span>
                    <span class="price-unit">/ jour</span>
                </div>

                <div class="status available">
                    <span class="dot"></span>
                    Disponible maintenant
                </div>

                <div class="details-grid">
                    <div class="detail-item">
                        <span class="label">Type</span>
                        <span class="value"><?= htmlspecialchars($printer['type']) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="label">Localisation</span>
                        <span class="value"><?= htmlspecialchars($printer['location']) ?></span>
                    </div>
                </div>

                <div class="description">
                    <h3>Description</h3>
                    <p><?= nl2br(htmlspecialchars($printer['description'])) ?></p>
                </div>

                <div class="actions">
                    <a href="book.php?id=<?= $printer['id'] ?>" class="btn-reserve">
                        Réserver cette imprimante
                    </a>
                    <a href="../index.php" class="btn-back">Retour aux imprimantes</a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>© <?= date("Y") ?> PrinterRental - Tous droits réservés</p>
    </footer>

</body>
</html>