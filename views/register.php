<?php 
// register.php
include "../includes/header.php"; 
include "../includes/navbar.php"; 
?>

<div class="register-page">
    <div class="register-container">
        
        <div class="register-card">
            <div class="register-header">
                <div class="logo-icon-big">🖨️</div>
                <h2>Créer un compte</h2>
                <p>Rejoignez PrinterRental dès aujourd'hui</p>
            </div>

            <form action="../controllers/authController.php" method="POST" class="register-form">
                
                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input type="text" id="name" name="name" placeholder="Votre nom complet" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="exemple@email.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="Créez un mot de passe" required>
                </div>

                <div class="form-group">
                    <label for="role">Je suis</label>
                    <select id="role" name="role" required>
                        <option value="client">Client</option>
                        <option value="fournisseur">Fournisseur</option>
                    </select>
                </div>

                <button type="submit" name="register" class="btn btn-register">
                    S'inscrire
                </button>

            </form>

            <div class="register-footer">
                <p>Vous avez déjà un compte ? 
                    <a href="./login.php">Se connecter</a>
                </p>
            </div>
        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>

<!-- ==================== CSS - Style Moderne ==================== -->
<style>
    .register-page {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: calc(100vh - 82px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .register-container {
        width: 100%;
        max-width: 440px;
    }

    .register-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        padding: 45px 35px;
        text-align: center;
    }

    .register-header .logo-icon-big {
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

    .register-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .register-header p {
        color: #6b7280;
        font-size: 15.5px;
        margin-bottom: 30px;
    }

    .register-form .form-group {
        margin-bottom: 22px;
        text-align: left;
    }

    .register-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #374151;
        font-size: 14.5px;
    }

    .register-form input,
    .register-form select {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .register-form input:focus,
    .register-form select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .register-form select {
        cursor: pointer;
    }

    .btn-register {
        width: 100%;
        padding: 15px;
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

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35);
    }

    .register-footer {
        margin-top: 25px;
        font-size: 14.5px;
        color: #6b7280;
    }

    .register-footer a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
    }

    .register-footer a:hover {
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .register-card {
            padding: 35px 25px;
        }
        .register-header h2 {
            font-size: 24px;
        }
    }
</style>