<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../views/login.php");
    exit;
}

// ======================
// GESTION DES ACTIONS (Approve / Cancel)
// ======================
if (isset($_GET['action']) && isset($_GET['id'])) {

    $action = $_GET['action'];
    $booking_id = (int)$_GET['id'];
    $user_role = $_SESSION['user']['role'];

    // Vérification de sécurité : seul l'admin peut valider/annuler
    if ($user_role !== 'admin') {
        $_SESSION['error'] = "Vous n'avez pas les droits pour effectuer cette action.";
        header("Location: ../views/dashboard.php");
        exit;
    }

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'approved' WHERE id = ?");
        $stmt->execute([$booking_id]);
        $_SESSION['success'] = "La réservation a été validée avec succès.";
    } 
    elseif ($action === 'cancel') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$booking_id]);
        $_SESSION['success'] = "La réservation a été annulée.";
    } 
    else {
        $_SESSION['error'] = "Action invalide.";
    }

    header("Location: ../views/dashboard.php");
    exit;
}

// ======================
// GESTION DE LA CRÉATION DE RÉSERVATION (POST)
// ======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book'])) {

    $user_id    = $_SESSION['user']['id'];
    $printer_id = $_POST['printer_id'];
    $start_date = $_POST['start_date'];
    $end_date   = $_POST['end_date'];

    if ($start_date > $end_date) {
        $_SESSION['error'] = "La date de fin ne peut pas être avant la date de début.";
        header("Location: ../views/book.php?id=" . $printer_id);
        exit;
    }

    // Vérifier si l'imprimante existe
    $stmt = $pdo->prepare("SELECT id FROM printers WHERE id = ?");
    $stmt->execute([$printer_id]);
    if (!$stmt->fetch()) {
        $_SESSION['error'] = "Imprimante introuvable.";
        header("Location: ../views/book.php?id=" . $printer_id);
        exit;
    }

    // Vérifier les conflits de dates
    $stmt = $pdo->prepare("
        SELECT id FROM bookings 
        WHERE printer_id = ? 
        AND status != 'cancelled'
        AND (
            (start_date <= ? AND end_date >= ?) 
            OR (start_date <= ? AND end_date >= ?)
        )
    ");
    $stmt->execute([$printer_id, $end_date, $start_date, $start_date, $end_date]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "Cette imprimante est déjà réservée sur ces dates.";
        header("Location: ../views/book.php?id=" . $printer_id);
        exit;
    }

    // Tout est bon → Créer la réservation
    $stmt = $pdo->prepare("
        INSERT INTO bookings (user_id, printer_id, start_date, end_date, status) 
        VALUES (?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([$user_id, $printer_id, $start_date, $end_date]);

    $_SESSION['success'] = "Votre réservation a été envoyée avec succès ! Elle est en attente de validation.";
    header("Location: ../views/dashboard.php");
    exit;
}

// Si on arrive ici sans action
header("Location: ../views/dashboard.php");
exit;