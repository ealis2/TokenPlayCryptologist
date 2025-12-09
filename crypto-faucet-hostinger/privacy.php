<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique de Confidentialité - Cryptologist TokenPlay</title>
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
                <h1>Politique de Confidentialité</h1>
                <p class="last-updated">Dernière mise à jour : Décembre 2024</p>

                <h2>1. Données Collectées</h2>
                <p>Nous collectons les données suivantes :</p>
                <ul>
                    <li><strong>Données d'inscription</strong> : nom d'utilisateur, adresse email, mot de passe (hashé)
                    </li>
                    <li><strong>Données de paiement</strong> : adresses de portefeuilles crypto pour les retraits</li>
                    <li><strong>Données techniques</strong> : adresse IP, user agent, empreinte de navigateur</li>
                    <li><strong>Données d'utilisation</strong> : historique des claims, tâches, jeux, connexions</li>
                </ul>

                <h2>2. Utilisation des Données</h2>
                <p>Vos données sont utilisées pour :</p>
                <ul>
                    <li>Fournir le service et gérer votre compte</li>
                    <li>Traiter les retraits vers vos portefeuilles crypto</li>
                    <li>Prévenir la fraude et les abus (multi-comptes, bots)</li>
                    <li>Améliorer notre service et l'expérience utilisateur</li>
                    <li>Vous envoyer des notifications importantes (optionnel pour les promotions)</li>
                </ul>

                <h2>3. Protection des Données</h2>
                <ul>
                    <li>Mots de passe hashés avec bcrypt</li>
                    <li>Communication sécurisée HTTPS</li>
                    <li>Logs d'activité pour détecter les accès non autorisés</li>
                    <li>Accès aux données limité au personnel autorisé</li>
                </ul>

                <h2>4. Partage des Données</h2>
                <p>Nous ne vendons pas vos données. Nous pouvons les partager avec :</p>
                <ul>
                    <li><strong>FaucetPay</strong> : pour traiter les retraits (adresse de portefeuille uniquement)</li>
                    <li><strong>Services anti-fraude</strong> : pour vérifier les IP suspectes</li>
                    <li><strong>Autorités légales</strong> : si requis par la loi</li>
                </ul>

                <h2>5. Cookies et Tracking</h2>
                <ul>
                    <li><strong>Cookies de session</strong> : pour maintenir votre connexion</li>
                    <li><strong>Cookies de préférences</strong> : pour mémoriser vos choix (thème, langue)</li>
                    <li><strong>Cookies publicitaires</strong> : utilisés par nos partenaires publicitaires</li>
                </ul>

                <h2>6. Vos Droits</h2>
                <p>Conformément au RGPD, vous avez le droit de :</p>
                <ul>
                    <li>Accéder à vos données personnelles</li>
                    <li>Rectifier des données inexactes</li>
                    <li>Supprimer votre compte et vos données</li>
                    <li>Vous opposer au traitement de vos données</li>
                    <li>Exporter vos données</li>
                </ul>
                <p>Pour exercer ces droits, contactez : privacy@cryptologist-tokenplay.com</p>

                <h2>7. Conservation des Données</h2>
                <ul>
                    <li>Données de compte : conservées jusqu'à suppression du compte</li>
                    <li>Logs de sécurité : 1 an</li>
                    <li>Historique des transactions : 5 ans (obligations légales)</li>
                </ul>

                <h2>8. Modifications</h2>
                <p>Cette politique peut être modifiée. Les changements significatifs seront notifiés par email ou
                    notification sur le site.</p>

                <h2>9. Contact</h2>
                <p>Pour toute question concernant vos données : privacy@cryptologist-tokenplay.com</p>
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