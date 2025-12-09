<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tâches - Cryptologist TokenPlay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-dark: #0a0e17;
            --bg-card: #111827;
            --bg-card-hover: #1a2234;
            --accent: #10b981;
            --accent-light: #34d399;
            --accent-glow: rgba(16, 185, 129, 0.4);
            --btc: #f7931a;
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
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-dark);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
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

        a {
            color: var(--accent);
            text-decoration: none;
            transition: all 0.3s;
        }

        a:hover {
            color: var(--accent-light);
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 16px 0;
            background: rgba(10, 14, 23, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
        }

        .navbar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text);
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: var(--gradient-1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #000;
            box-shadow: 0 0 25px var(--accent-glow);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link {
            padding: 10px 18px;
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.95rem;
            border-radius: 10px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link:hover {
            color: var(--text);
            background: var(--bg-card);
        }

        .nav-link.active {
            color: var(--accent);
            background: rgba(16, 185, 129, 0.1);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--gradient-1);
            color: #000;
            box-shadow: 0 4px 20px var(--accent-glow);
        }

        .btn-secondary {
            background: var(--bg-card);
            color: var(--text);
            border: 1px solid var(--border);
        }

        /* Main Content */
        .main-content {
            padding-top: 110px;
            padding-bottom: 60px;
            min-height: 100vh;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .page-title i {
            color: var(--accent);
        }

        .page-subtitle {
            color: var(--text-secondary);
            margin-bottom: 40px;
            font-size: 1.1rem;
        }

        /* Tabs */
        .task-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 12px 24px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text-secondary);
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab-btn:hover {
            background: var(--bg-card-hover);
            color: var(--text);
        }

        .tab-btn.active {
            background: var(--accent);
            border-color: var(--accent);
            color: #000;
        }

        /* Task Cards */
        .task-card {
            display: flex;
            align-items: center;
            gap: 20px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 16px;
            transition: all 0.3s;
        }

        .task-card:hover {
            border-color: var(--accent);
            transform: translateX(4px);
        }

        .task-icon {
            width: 56px;
            height: 56px;
            background: #1e293b;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--accent);
        }

        .task-info {
            flex: 1;
        }

        .task-info h3 {
            margin-bottom: 4px;
            font-size: 1.1rem;
        }

        .task-info p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .task-meta {
            display: flex;
            gap: 16px;
        }

        .task-meta span {
            font-size: 0.8rem;
            color: #64748b;
        }

        .task-reward {
            text-align: right;
        }

        .task-reward .reward-amount {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--accent);
        }

        .task-reward .reward-xp {
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Offers */
        .offers-section {
            margin-top: 60px;
        }

        .offers-section h2 {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .offers-section h2 i {
            color: var(--accent);
        }

        .section-desc {
            color: var(--text-secondary);
            margin-bottom: 24px;
        }

        .offers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .offer-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s;
        }

        .offer-card:hover {
            border-color: var(--btc);
        }

        .offer-card h3 {
            margin-bottom: 8px;
        }

        .offer-card p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 16px;
        }

        .offer-reward {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--btc);
            margin-bottom: 16px;
        }

        /* Footer */
        .footer {
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            padding: 40px 0;
            margin-top: 60px;
        }

        .footer-bottom {
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .task-card {
                flex-direction: column;
                text-align: center;
            }

            .task-reward {
                text-align: center;
            }
        }
    </style>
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
                    <a href="tasks.php" class="nav-link active"><i class="fas fa-tasks"></i> Tâches</a>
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
            <h1 class="page-title"><i class="fas fa-tasks"></i> Tâches Rémunérées</h1>
            <p class="page-subtitle">Complétez des tâches simples et gagnez des cryptos supplémentaires !</p>

            <div class="task-tabs">
                <button class="tab-btn active"><i class="fas fa-list"></i> Toutes</button>
                <button class="tab-btn"><i class="fas fa-video"></i> Vidéos</button>
                <button class="tab-btn"><i class="fas fa-mouse-pointer"></i> PTC</button>
                <button class="tab-btn"><i class="fas fa-poll"></i> Sondages</button>
                <button class="tab-btn"><i class="fas fa-question-circle"></i> Quiz</button>
            </div>

            <div class="tasks-list">
                <div class="task-card">
                    <div class="task-icon"><i class="fas fa-video"></i></div>
                    <div class="task-info">
                        <h3>Regarder une vidéo publicitaire</h3>
                        <p>Regardez une courte vidéo de 30 secondes</p>
                        <div class="task-meta">
                            <span><i class="fas fa-clock"></i> ~30 sec</span>
                            <span><i class="fas fa-redo"></i> Illimité</span>
                        </div>
                    </div>
                    <div class="task-reward">
                        <div class="reward-amount">5 satoshis</div>
                        <div class="reward-xp">+2 XP</div>
                    </div>
                </div>

                <div class="task-card">
                    <div class="task-icon"><i class="fas fa-mouse-pointer"></i></div>
                    <div class="task-info">
                        <h3>Cliquer sur une publicité</h3>
                        <p>Visitez un site partenaire pendant 10 secondes</p>
                        <div class="task-meta">
                            <span><i class="fas fa-clock"></i> ~10 sec</span>
                            <span><i class="fas fa-redo"></i> 10/jour</span>
                        </div>
                    </div>
                    <div class="task-reward">
                        <div class="reward-amount">2 satoshis</div>
                        <div class="reward-xp">+1 XP</div>
                    </div>
                </div>

                <div class="task-card">
                    <div class="task-icon"><i class="fas fa-poll"></i></div>
                    <div class="task-info">
                        <h3>Compléter un sondage</h3>
                        <p>Répondez à quelques questions simples</p>
                        <div class="task-meta">
                            <span><i class="fas fa-clock"></i> ~5 min</span>
                            <span><i class="fas fa-redo"></i> Variable</span>
                        </div>
                    </div>
                    <div class="task-reward">
                        <div class="reward-amount">50-500 satoshis</div>
                        <div class="reward-xp">+10 XP</div>
                    </div>
                </div>

                <div class="task-card">
                    <div class="task-icon"><i class="fas fa-question-circle"></i></div>
                    <div class="task-info">
                        <h3>Quiz Crypto du Jour</h3>
                        <p>Testez vos connaissances en crypto !</p>
                        <div class="task-meta">
                            <span><i class="fas fa-clock"></i> ~2 min</span>
                            <span><i class="fas fa-redo"></i> 1/jour</span>
                        </div>
                    </div>
                    <div class="task-reward">
                        <div class="reward-amount">25 satoshis</div>
                        <div class="reward-xp">+15 XP</div>
                    </div>
                </div>
            </div>

            <!-- Partner Offers -->
            <section class="offers-section">
                <h2><i class="fas fa-handshake"></i> Offres Partenaires</h2>
                <p class="section-desc">Gagnez gros en complétant des offres de nos partenaires</p>

                <div class="offers-grid">
                    <div class="offer-card">
                        <h3>Inscription Coinbase</h3>
                        <p>Créez un compte et vérifiez votre identité</p>
                        <div class="offer-reward">0.00050000 BTC</div>
                        <button class="btn btn-primary">Commencer</button>
                    </div>

                    <div class="offer-card">
                        <h3>Télécharger une App</h3>
                        <p>Installez et lancez l'application partenaire</p>
                        <div class="offer-reward">0.00010000 BTC</div>
                        <button class="btn btn-primary">Commencer</button>
                    </div>

                    <div class="offer-card">
                        <h3>Essai Gratuit VPN</h3>
                        <p>Testez le service pendant 7 jours</p>
                        <div class="offer-reward">0.00025000 BTC</div>
                        <button class="btn btn-primary">Commencer</button>
                    </div>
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
</body>

</html>