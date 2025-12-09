<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions d'Utilisation - Cryptologist TokenPlay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php require_once 'config/config.php'; ?>

    <nav class="navbar">
        <div class="container">
            <div class="navbar-content">
                <a href="/" class="logo">
                    <div class="logo-icon"><i class="fas fa-coins"></i></div>
                    <span>Cryptologist</span>
                </a>

                <div class="nav-links">
                    <a href="/" class="nav-link"><i class="fas fa-home"></i> Accueil</a>
                    <a href="faucet.php" class="nav-link" style="color: #34d399; font-weight: 700;"><i
                            class="fas fa-faucet"></i> Faucet</a>
                    <a href="games.php" class="nav-link" style="color: #fbbf24; font-weight: 700;"><i
                            class="fas fa-dice"></i> Jeux</a>
                    <a href="tasks.php" class="nav-link"><i class="fas fa-tasks"></i> Tâches</a>
                    <a href="wallet.php" class="nav-link" style="color: #60a5fa; font-weight: 700;"><i
                            class="fas fa-wallet"></i> Portefeuille</a>
                    <a href="leaderboard.php" class="nav-link"><i class="fas fa-trophy"></i> Classement</a>
                    <a href="profile.php" class="nav-link" style="color: #a78bfa;"><i class="fas fa-crown"></i> VIP</a>
                    <a href="profile.php" class="nav-link" style="color: #f472b6;"><i class="fas fa-users"></i>
                        Parrainage</a>
                </div>

                <div class="nav-actions">
                    <a href="login.php" class="btn btn-secondary"><i class="fas fa-sign-in-alt"></i> Connexion</a>
                    <a href="register.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> S'inscrire</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <div class="legal-content">
                <h1>Conditions Générales d'Utilisation</h1>
                <p class="last-updated">Dernière mise à jour : Décembre 2024</p>

                <h2>1. Acceptation des Conditions</h2>
                <p>En utilisant Cryptologist TokenPlay, vous acceptez les présentes conditions d'utilisation. Si vous
                    n'acceptez pas ces conditions, vous ne devez pas utiliser ce service.</p>

                <h2>2. Description du Service</h2>
                <p>Cryptologist TokenPlay est un faucet de cryptomonnaies qui distribue de petites quantités de crypto
                    en échange d'actions simples (captchas, publicités, tâches). Le service est gratuit et ne garantit
                    aucun enrichissement.</p>

                <h2>3. Éligibilité</h2>
                <ul>
                    <li>Vous devez avoir au moins 18 ans ou l'âge légal dans votre juridiction.</li>
                    <li>Un seul compte par personne est autorisé.</li>
                    <li>Vous devez fournir des informations exactes lors de l'inscription.</li>
                </ul>

                <h2>4. Règles d'Utilisation</h2>
                <h3>Il est interdit de :</h3>
                <ul>
                    <li>Créer plusieurs comptes.</li>
                    <li>Utiliser des VPN, proxies ou outils d'anonymisation pour contourner les protections.</li>
                    <li>Utiliser des bots, scripts ou automatisations.</li>
                    <li>Tenter de frauder ou manipuler le système de récompenses.</li>
                    <li>Partager votre compte avec d'autres personnes.</li>
                    <li>Utiliser des adresses de retrait frauduleuses.</li>
                </ul>

                <h2>5. Récompenses et Retraits</h2>
                <ul>
                    <li>Les récompenses sont distribuées à notre discrétion et peuvent être modifiées à tout moment.
                    </li>
                    <li>Les retraits sont soumis à des minimums et des frais.</li>
                    <li>Nous nous réservons le droit de suspendre les retraits en cas de suspicion de fraude.</li>
                    <li>Les gains non réclamés peuvent expirer après une période d'inactivité prolongée.</li>
                </ul>

                <h2>6. Programme de Parrainage</h2>
                <ul>
                    <li>L'auto-parrainage est interdit.</li>
                    <li>Les parrainages frauduleux entraînent la perte de toutes les commissions.</li>
                    <li>Les commisssions peuvent être modifiées sans préavis.</li>
                </ul>

                <h2>7. Suspension et Bannissement</h2>
                <p>Nous pouvons suspendre ou bannir tout compte violant ces conditions, sans préavis ni remboursement
                    des gains accumulés.</p>

                <h2>8. Limitation de Responsabilité</h2>
                <ul>
                    <li>Le service est fourni "tel quel" sans garantie.</li>
                    <li>Nous ne sommes pas responsables des pertes liées aux fluctuations des cryptomonnaies.</li>
                    <li>Nous ne sommes pas responsables des problèmes techniques des réseaux blockchain.</li>
                </ul>

                <h2>9. Modifications</h2>
                <p>Nous pouvons modifier ces conditions à tout moment. Les modifications entrent en vigueur dès leur
                    publication. Votre utilisation continue du service vaut acceptation des nouvelles conditions.</p>

                <h2>10. Contact</h2>
                <p>Pour toute question concernant ces conditions, contactez-nous à : support@cryptologist-tokenplay.com
                </p>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Cryptologist TokenPlay. Tous droits réservés.</p>
        </div>
    </footer>

    <script>const APP_CONFIG = { apiUrl: '<?php echo SITE_URL; ?>/api' };</script>
    <script src="assets/js/app.js"></script>
</body>

</html>