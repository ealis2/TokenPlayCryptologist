<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Cryptologist TokenPlay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://js.hcaptcha.com/1/api.js" async defer></script>
    <style>
        :root {
            --bg-dark: #0a0e17;
            --bg-card: #111827;
            --accent: #10b981;
            --accent-glow: rgba(16, 185, 129, 0.4);
            --text: #f1f5f9;
            --text-secondary: #94a3b8;
            --border: #1e293b;
            --gradient-1: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(ellipse at 20% 0%, rgba(16, 185, 129, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 100%, rgba(247, 147, 26, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .register-container {
            width: 100%;
            max-width: 420px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 32px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-1);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #000;
            box-shadow: 0 0 30px var(--accent-glow);
        }

        .logo span {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text);
        }

        h1 {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: var(--text-secondary);
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            background: var(--bg-dark);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .btn {
            width: 100%;
            padding: 16px;
            background: var(--gradient-1);
            color: #000;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 20px var(--accent-glow);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px var(--accent-glow);
        }

        .captcha-container {
            display: flex;
            justify-content: center;
            margin: 24px 0;
        }

        .checkbox-label {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .checkbox-label input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-top: 2px;
            accent-color: var(--accent);
        }

        .checkbox-label a {
            color: var(--accent);
            text-decoration: none;
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            color: var(--text-secondary);
        }

        .login-link a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 16px;
        }

        .back-home a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-home a:hover {
            color: var(--accent);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            color: #ef4444;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid var(--accent);
            color: var(--accent);
        }

        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: var(--border);
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: all 0.3s;
        }

        .password-strength-bar.weak {
            width: 33%;
            background: #ef4444;
        }

        .password-strength-bar.medium {
            width: 66%;
            background: #f59e0b;
        }

        .password-strength-bar.strong {
            width: 100%;
            background: var(--accent);
        }
    </style>
</head>

<body>
    <?php require_once 'config/config.php'; ?>

    <div class="register-container">
        <a href="/" class="logo">
            <div class="logo-icon"><i class="fas fa-coins"></i></div>
            <span>Cryptologist</span>
        </a>

        <h1>Inscription</h1>
        <p class="subtitle">Créez votre compte gratuitement</p>

        <div id="alertContainer"></div>

        <form id="registerForm">
            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" class="form-control" placeholder="MonPseudo" required minlength="3">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="votre@email.com" required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••"
                    required minlength="8">
                <div class="password-strength">
                    <div class="password-strength-bar" id="strengthBar"></div>
                </div>
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password_confirm" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label>Code de parrainage (optionnel)</label>
                <input type="text" name="referral_code" class="form-control" placeholder="XXXX1234">
            </div>

            <div class="checkbox-label">
                <input type="checkbox" name="terms" required>
                <span>J'accepte les <a href="terms.php" target="_blank">Conditions d'utilisation</a> et la <a
                        href="privacy.php" target="_blank">Politique de confidentialité</a></span>
            </div>

            <div class="captcha-container">
                <div class="h-captcha"
                    data-sitekey="<?php echo defined('HCAPTCHA_SITE_KEY') ? HCAPTCHA_SITE_KEY : ''; ?>"
                    data-theme="dark"></div>
            </div>

            <button type="submit" class="btn">
                <i class="fas fa-user-plus"></i> Créer mon Compte
            </button>
        </form>

        <div class="login-link">
            Vous avez déjà un compte ? <a href="login.php">Se connecter</a>
        </div>

        <div class="back-home">
            <a href="/"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
        </div>
    </div>

    <script>
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function () {
            const password = this.value;
            const strengthBar = document.getElementById('strengthBar');

            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[^a-zA-Z\d]/.test(password)) strength++;

            strengthBar.className = 'password-strength-bar';
            if (strength >= 3) strengthBar.classList.add('strong');
            else if (strength >= 2) strengthBar.classList.add('medium');
            else if (strength >= 1) strengthBar.classList.add('weak');
        });

        document.getElementById('registerForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            if (formData.get('password') !== formData.get('password_confirm')) {
                showAlert('Les mots de passe ne correspondent pas', 'error');
                return;
            }

            const data = {
                username: formData.get('username'),
                email: formData.get('email'),
                password: formData.get('password'),
                referral_code: formData.get('referral_code') || null,
                'h-captcha-response': document.querySelector('[name="h-captcha-response"]')?.value
            };

            try {
                const response = await fetch('/api/auth/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    showAlert('Inscription réussie ! Redirection...', 'success');
                    setTimeout(() => window.location.href = '/faucet.php', 1500);
                } else {
                    showAlert(result.error || 'Erreur d\'inscription', 'error');
                    hcaptcha.reset();
                }
            } catch (error) {
                showAlert('Erreur de connexion au serveur', 'error');
            }
        });

        function showAlert(message, type) {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.textContent = message;
            document.getElementById('alertContainer').innerHTML = '';
            document.getElementById('alertContainer').appendChild(alert);
        }
    </script>
</body>

</html>