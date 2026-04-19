<?php 
// includes/navbar.php
session_start(); 
?>

<nav class="navbar">
    <div class="nav-container">
        
        <!-- Logo + Nom -->
        <div class="logo-container">
            <div class="logo-icon">🖨️</div>
            <a href="../index.php" class="logo-text">PrinterRental</a>
        </div>

        <!-- Liens de navigation -->
        <div class="nav-links">
            <a href="../#printers" class="nav-link">Imprimantes</a>
            <a href="../#why" class="nav-link">Pourquoi nous</a>
            <a href="./dashboard.php" class="nav-link">Comment ça marche</a>
        </div>

        <!-- Actions -->
        <div class="nav-actions">
            <?php if(isset($_SESSION['user'])): ?>
                <a href="./dashboard.php" class="nav-link dashboard-link">Dashboard</a>
                <a href="./logout.php" class="btn btn-logout">Déconnexion</a>
            <?php else: ?>
                <a href="./login.php" class="nav-link login-link">Connexion</a>
                <a href="./register.php" class="btn btn-register">Inscription</a>
            <?php endif; ?>
        </div>

    </div>
</nav>

<style>
    .navbar {
        background-color: #ffffff;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 0;
        z-index: 1000;
        border-bottom: 1px solid #f1f1f1;
    }

    .nav-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
        height: 82px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .logo-container {
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        color: inherit;
    }

    .logo-icon {
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, #2563eb, #1e40af);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        color: white;
        box-shadow: 0 6px 15px rgba(37, 99, 235, 0.35);
    }

    .logo-text {
        font-size: 27px;
        font-weight: 700;
        letter-spacing: -0.6px;
        color: #1f2937;
    }

    .nav-links {
        display: none;
        align-items: center;
        gap: 35px;
        font-size: 15.5px;
        font-weight: 500;
        color: #4b5563;
    }

    .nav-link {
        text-decoration: none;
        color: inherit;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-link:hover {
        color: #2563eb;
    }

    .nav-link:after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -4px;
        left: 0;
        background-color: #2563eb;
        transition: width 0.3s ease;
    }

    .nav-link:hover:after {
        width: 100%;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .btn {
        padding: 11px 24px;
        border-radius: 9999px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-register {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: white;
    }

    .btn-register:hover {
        background: linear-gradient(135deg, #1e40af, #2563eb);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
    }

    .btn-logout {
        background: #ef4444;
        color: white;
    }

    .btn-logout:hover {
        background: #dc2626;
        transform: translateY(-2px);
    }

    .login-link,
    .dashboard-link {
        color: #4b5563;
        font-weight: 500;
        padding: 8px 16px;
    }

    .login-link:hover,
    .dashboard-link:hover {
        color: #2563eb;
    }

    @media (min-width: 768px) {
        .nav-links {
            display: flex;
        }
    }

    @media (max-width: 767px) {
        .nav-container {
            padding: 0 18px;
            height: 72px;
        }
        .logo-text { font-size: 23px; }
        .logo-icon { width: 46px; height: 46px; font-size: 26px; }
    }
</style>