<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Cryptologist TokenPlay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php require_once 'config/config.php'; ?>

    <!-- Navbar -->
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
            <h1 class="page-title"><i class="fas fa-question-circle"></i> Foire Aux Questions</h1>

            <div class="faq-container">
                <div class="faq-item">
                    <h3><i class="fas fa-coins"></i> Qu'est-ce qu'un faucet crypto ?</h3>
                    <p>Un faucet (robinet en anglais) est un site qui distribue gratuitement de petites quantités de
                        cryptomonnaies en échange d'actions simples comme résoudre un captcha, regarder des publicités,
                        ou jouer à des mini-jeux.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="fas fa-wallet"></i> Comment gagner des cryptos ?</h3>
                    <ul>
                        <li><strong>Claims horaires</strong> - Réclamez vos récompenses toutes les 60 minutes</li>
                        <li><strong>Tâches</strong> - Regardez des vidéos, complétez des sondages, participez aux quiz
                        </li>
                        <li><strong>Mini-jeux</strong> - Jouez aux dés, tournez la roue, participez à la loterie</li>
                        <li><strong>Parrainage</strong> - Gagnez 15-25% des gains de vos filleuls</li>
                    </ul>
                </div>

                <div class="faq-item">
                    <h3><i class="fab fa-bitcoin"></i> Quelles cryptomonnaies puis-je gagner ?</h3>
                    <p>Nous supportons <strong>Bitcoin (BTC)</strong>, <strong>Ethereum (ETH)</strong>, <strong>Litecoin
                            (LTC)</strong>, <strong>Dogecoin (DOGE)</strong> et <strong>Tether (USDT)</strong>.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="fas fa-paper-plane"></i> Comment retirer mes gains ?</h3>
                    <p>Les retraits sont effectués automatiquement via <strong>FaucetPay</strong>. Créez un compte
                        FaucetPay et liez votre adresse de retrait dans votre profil.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="fas fa-list-ol"></i> Quels sont les minimums de retrait ?</h3>
                    <ul>
                        <li><strong>BTC:</strong> 0.00010000</li>
                        <li><strong>ETH:</strong> 0.00100000</li>
                        <li><strong>LTC:</strong> 0.00100000</li>
                        <li><strong>DOGE:</strong> 10.00000000</li>
                        <li><strong>USDT:</strong> 1.00000000</li>
                    </ul>
                </div>

                <div class="faq-item">
                    <h3><i class="fas fa-medal"></i> Comment fonctionne le système de rangs ?</h3>
                    <ul>
                        <li><strong>Bronze</strong> - 0 XP - Récompenses de base</li>
                        <li><strong>Silver</strong> - 1,000 XP - +10% bonus</li>
                        <li><strong>Gold</strong> - 5,000 XP - +25% bonus</li>
                        <li><strong>Platinum</strong> - 15,000 XP - +40% bonus</li>
                        <li><strong>Diamond</strong> - 50,000 XP - +60% bonus</li>
                    </ul>
                </div>

                <div class="faq-item">
                    <h3><i class="fas fa-fire"></i> Comment fonctionnent les streaks ?</h3>
                    <p>Connectez-vous et réclamez chaque jour pour accumuler des jours de streak. Chaque jour consécutif
                        vous donne un bonus supplémentaire, jusqu'à <strong>+35%</strong> après 30 jours !</p>
                </div>

                <div class="faq-item">
                    <h3><i class="fas fa-exclamation-triangle"></i> Puis-je vraiment devenir riche ?</h3>
                    <p><strong>Non.</strong> Les faucets distribuent de très petites quantités de crypto. C'est un
                        excellent moyen de découvrir les cryptomonnaies gratuitement, mais ce n'est pas un moyen de
                        s'enrichir. Soyez réaliste dans vos attentes.</p>
                </div>

                <div class="faq-item">
                    <h3><i class="fas fa-shield-alt"></i> Est-ce sûr d'utiliser ce site ?</h3>
                    <p>Oui ! Nous utilisons le protocole HTTPS, les captchas pour prévenir les bots, et nous ne
                        demandons jamais vos clés privées. Vos données sont protégées et nous ne vendons pas vos
                        informations personnelles.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2024 Cryptologist TokenPlay. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
</body>

</html>