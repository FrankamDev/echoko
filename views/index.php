<?php
require_once "../config/db.php";
include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container">

<h2>Imprimantes disponibles</h2>

<?php
$stmt = $pdo->query("SELECT * FROM printers");
$printers = $stmt->fetchAll();

foreach ($printers as $p):
?>

<div class="card">
    <h3><?= $p['name'] ?></h3>
    <p><?= $p['description'] ?></p>
    <p><b><?= $p['price_per_day'] ?> FCFA / jour</b></p>

    <a class="btn" href="printer-details.php?id=<?= $p['id'] ?>">
        Voir détails
    </a>
</div>

<?php endforeach; ?>

</div>

<?php include "../includes/footer.php"; ?>