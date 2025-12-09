<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classement - Cryptologist TokenPlay</title>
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
                    <a href="leaderboard.php" class="nav-link active"><i class="fas fa-trophy"></i> Classement</a>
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
            <h1 class="page-title"><i class="fas fa-trophy"></i> Classement</h1>
            <p class="page-subtitle">Les meilleurs joueurs de la plateforme</p>

            <div class="leaderboard-tabs">
                <button class="tab-btn active"><i class="fas fa-star"></i> XP Total</button>
                <button class="tab-btn"><i class="fas fa-hand-holding-usd"></i> Claims</button>
                <button class="tab-btn"><i class="fas fa-users"></i> Parrainages</button>
                <button class="tab-btn"><i class="fas fa-fire"></i> Streaks</button>
                <button class="tab-btn"><i class="fas fa-calendar-day"></i> Aujourd'hui</button>
            </div>

            <div class="leaderboard-container">
                <div class="leaderboard-item top-1">
                    <div class="rank"><i class="fas fa-crown rank-icon"></i></div>
                    <div class="user-info">
                        <span class="username">CryptoMaster</span>
                        <span class="badge diamond">Diamond</span>
                    </div>
                    <div class="stat-value">125,430 XP</div>
                </div>

                <div class="leaderboard-item top-2">
                    <div class="rank">2</div>
                    <div class="user-info">
                        <span class="username">BitcoinHunter</span>
                        <span class="badge platinum">Platinum</span>
                    </div>
                    <div class="stat-value">98,210 XP</div>
                </div>

                <div class="leaderboard-item top-3">
                    <div class="rank">3</div>
                    <div class="user-info">
                        <span class="username">SatoshiFan</span>
                        <span class="badge platinum">Platinum</span>
                    </div>
                    <div class="stat-value">87,654 XP</div>
                </div>

                <div class="leaderboard-item">
                    <div class="rank">4</div>
                    <div class="user-info">
                        <span class="username">CryptoKing</span>
                        <span class="badge gold">Gold</span>
                    </div>
                    <div class="stat-value">65,432 XP</div>
                </div>

                <div class="leaderboard-item">
                    <div class="rank">5</div>
                    <div class="user-info">
                        <span class="username">FaucetPro</span>
                        <span class="badge gold">Gold</span>
                    </div>
                    <div class="stat-value">54,321 XP</div>
                </div>

                <div class="leaderboard-item">
                    <div class="rank">6</div>
                    <div class="user-info">
                        <span class="username">BlockchainWizard</span>
                        <span class="badge silver">Silver</span>
                    </div>
                    <div class="stat-value">43,210 XP</div>
                </div>

                <div class="leaderboard-item">
                    <div class="rank">7</div>
                    <div class="user-info">
                        <span class="username">TokenCollector</span>
                        <span class="badge silver">Silver</span>
                    </div>
                    <div class="stat-value">32,100 XP</div>
                </div>

                <div class="leaderboard-item">
                    <div class="rank">8</div>
                    <div class="user-info">
                        <span class="username">CoinQueen</span>
                        <span class="badge silver">Silver</span>
                    </div>
                    <div class="stat-value">28,765 XP</div>
                </div>

                <div class="leaderboard-item">
                    <div class="rank">9</div>
                    <div class="user-info">
                        <span class="username">HashMaster</span>
                        <span class="badge">Bronze</span>
                    </div>
                    <div class="stat-value">21,543 XP</div>
                </div>

                <div class="leaderboard-item">
                    <div class="rank">10</div>
                    <div class="user-info">
                        <span class="username">MiningPro</span>
                        <span class="badge">Bronze</span>
                    </div>
                    <div class="stat-value">18,900 XP</div>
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