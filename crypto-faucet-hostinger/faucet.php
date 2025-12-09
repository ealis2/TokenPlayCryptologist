<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faucet - Cryptologist TokenPlay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://js.hcaptcha.com/1/api.js" async defer></script>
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
                    <a href="faucet.php" class="nav-link active" style="color: #34d399; font-weight: 700;"><i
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
            <!-- Dashboard Stats -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user"></i></div>
                    <div class="stat-info">
                        <span class="stat-label">Rang</span>
                        <span class="stat-value" id="userRank">Bronze</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-star"></i></div>
                    <div class="stat-info">
                        <span class="stat-label">XP</span>
                        <span class="stat-value" id="userXP">0</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-fire"></i></div>
                    <div class="stat-info">
                        <span class="stat-label">Streak</span>
                        <span class="stat-value" id="userStreak">0 jours</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-percent"></i></div>
                    <div class="stat-info">
                        <span class="stat-label">Bonus Total</span>
                        <span class="stat-value" id="userBonus">+0%</span>
                    </div>
                </div>
            </div>

            <!-- Main Faucet Area -->
            <div class="faucet-grid">
                <!-- Claim Section -->
                <section class="faucet-claim-card card">
                    <h2><i class="fas fa-hand-holding-usd"></i> Réclamer vos Cryptos</h2>

                    <div class="crypto-selector">
                        <label>Choisissez la crypto :</label>
                        <div class="crypto-buttons" id="cryptoButtons">
                            <button class="crypto-btn active" data-crypto="BTC">
                                <i class="fab fa-bitcoin"></i> BTC
                            </button>
                            <button class="crypto-btn" data-crypto="ETH">
                                <i class="fab fa-ethereum"></i> ETH
                            </button>
                            <button class="crypto-btn" data-crypto="LTC">
                                <i class="fas fa-coins"></i> LTC
                            </button>
                            <button class="crypto-btn" data-crypto="DOGE">
                                <i class="fas fa-dog"></i> DOGE
                            </button>
                        </div>
                    </div>

                    <div class="reward-estimate">
                        <span class="label">Récompense estimée</span>
                        <span class="value" id="estimatedReward">10 - 100 satoshis</span>
                        <div class="bonuses" id="bonusBreakdown">
                            <span class="bonus-item">Rang: +0%</span>
                            <span class="bonus-item">Streak: +0%</span>
                        </div>
                    </div>

                    <div class="timer-display" id="timerDisplay">
                        <div class="timer-circle">
                            <span class="timer-value" id="timerValue">00:00</span>
                            <span class="timer-label">Prêt !</span>
                        </div>
                    </div>

                    <div class="captcha-container" id="captchaContainer">
                        <div class="h-captcha"
                            data-sitekey="<?php echo defined('HCAPTCHA_SITE_KEY') ? HCAPTCHA_SITE_KEY : ''; ?>"
                            data-theme="dark"></div>
                    </div>

                    <button id="claimButton" class="btn btn-primary btn-xl btn-block">
                        <i class="fas fa-gift"></i> Réclamer Maintenant
                    </button>
                </section>

                <!-- Sidebar -->
                <div class="sidebar-cards">
                    <!-- Balances -->
                    <section class="card" style="margin-bottom: 24px;">
                        <h2><i class="fas fa-wallet"></i> Vos Soldes</h2>
                        <div class="balances-list" id="balancesList">
                            <div class="balance-item">
                                <div class="crypto-icon btc"><i class="fab fa-bitcoin"></i></div>
                                <div class="balance-info">
                                    <div class="crypto-name">Bitcoin</div>
                                    <div class="crypto-symbol">BTC</div>
                                </div>
                                <div class="balance-amount">0.00000000</div>
                            </div>
                            <div class="balance-item">
                                <div class="crypto-icon eth"><i class="fab fa-ethereum"></i></div>
                                <div class="balance-info">
                                    <div class="crypto-name">Ethereum</div>
                                    <div class="crypto-symbol">ETH</div>
                                </div>
                                <div class="balance-amount">0.00000000</div>
                            </div>
                            <div class="balance-item">
                                <div class="crypto-icon ltc"><i class="fas fa-coins"></i></div>
                                <div class="balance-info">
                                    <div class="crypto-name">Litecoin</div>
                                    <div class="crypto-symbol">LTC</div>
                                </div>
                                <div class="balance-amount">0.00000000</div>
                            </div>
                            <div class="balance-item">
                                <div class="crypto-icon doge"><i class="fas fa-dog"></i></div>
                                <div class="balance-info">
                                    <div class="crypto-name">Dogecoin</div>
                                    <div class="crypto-symbol">DOGE</div>
                                </div>
                                <div class="balance-amount">0.00000000</div>
                            </div>
                        </div>
                        <a href="wallet.php" class="btn btn-outline btn-block">
                            <i class="fas fa-arrow-right"></i> Gérer les Retraits
                        </a>
                    </section>

                    <!-- Referral -->
                    <section class="card">
                        <h2><i class="fas fa-users"></i> Parrainage</h2>
                        <p style="color: var(--text-secondary); margin-bottom: 16px;">Gagnez <strong
                                style="color: var(--accent);">15%</strong> des gains de vos filleuls !</p>
                        <div class="referral-link">
                            <input type="text" id="referralLink" readonly
                                value="https://cryptologist-tokenplay.com/?ref=XXXX">
                            <button onclick="copyReferralLink()" class="btn btn-icon btn-secondary">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                        <div class="referral-stats">
                            <div class="ref-stat">
                                <span class="value" id="referralCount">0</span>
                                <span class="label">Filleuls</span>
                            </div>
                            <div class="ref-stat">
                                <span class="value" id="referralEarnings">0.00</span>
                                <span class="label">Gains (USD)</span>
                            </div>
                        </div>
                        <div class="share-buttons">
                            <a href="#" class="btn btn-twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-telegram"><i class="fab fa-telegram"></i></a>
                            <a href="#" class="btn btn-facebook"><i class="fab fa-facebook"></i></a>
                        </div>
                    </section>
                </div>
            </div>

            <!-- Claim History -->
            <section class="card">
                <h2><i class="fas fa-history"></i> Historique des Claims</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Crypto</th>
                                <th>Montant</th>
                                <th>XP</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="claimHistoryBody">
                            <tr>
                                <td colspan="4" class="loading">Aucun claim pour le moment</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2024 Cryptologist TokenPlay. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <div class="toast-container" id="toastContainer"></div>

    <script>
        // Crypto selector
        document.querySelectorAll('.crypto-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.crypto-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        function copyReferralLink() {
            const input = document.getElementById('referralLink');
            input.select();
            document.execCommand('copy');
            alert('Lien copié !');
        }
    </script>
</body>

</html>