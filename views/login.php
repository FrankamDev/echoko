<?php 
// views/login.php
include "../includes/header.php"; 
include "../includes/navbar.php"; 
?>

<div class="login-page">
    <div class="login-container">
        
        <div class="login-card">
            <div class="login-header">
                <div class="logo-icon-big">🖨️</div>
                <h2>Connexion</h2>
                <p>Bienvenue sur PrinterRental</p>
            </div>

            <form action="../controllers/authController.php" method="POST" class="login-form">
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="exemple@email.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" name="login" class="btn btn-login">
                    Se connecter
                </button>

            </form>

            <div class="login-footer">
                <p>Pas encore de compte ? 
                    <a href="./register.php">Créer un compte</a>
                </p>
            </div>
        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>

<!-- ==================== CSS pour la page Login ==================== -->
<style>
    .login-page {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: calc(100vh - 82px); /* Ajusté selon la hauteur de ta navbar */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .login-container {
        width: 100%;
        max-width: 420px;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        padding: 45px 35px;
        text-align: center;
    }

    .login-header .logo-icon-big {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #2563eb, #1e40af);
        border-radius: 20px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        color: white;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }

    .login-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .login-header p {
        color: #6b7280;
        font-size: 15.5px;
        margin-bottom: 30px;
    }

    .login-form .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .login-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #374151;
        font-size: 14.5px;
    }

    .login-form input {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .login-form input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .btn-login {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16.5px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 10px;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35);
    }

    .login-footer {
        margin-top: 25px;
        font-size: 14.5px;
        color: #6b7280;
    }

    .login-footer a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
    }

    .login-footer a:hover {
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .login-card {
            padding: 35px 25px;
        }
        
        .login-header h2 {
            font-size: 24px;
        }
    }
</style>