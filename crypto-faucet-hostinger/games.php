<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini-Jeux - Cryptologist TokenPlay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
.games-grid {
grid-template-columns: 1fr;
}

.lottery-info {
flex-direction: column;
}

.number-inputs {
flex-wrap: wrap;
}

.lottery-num {
width: 50px;
height: 50px;
font-size: 1.1rem;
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
                    <a href="games.php" class="nav-link active" style="color: #fbbf24; font-weight: 700;"><i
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
            <h1 class="page-title"><i class="fas fa-gamepad"></i> Mini-Jeux</h1>
            <p class="page-subtitle">Multipliez vos gains en jouant à nos mini-jeux !</p>

            <div class="games-grid">
                <!-- Dice Game -->
                <div class="game-card">
                    <div class="game-header">
                        <i class="fas fa-dice"></i>
                        <div>
                            <h2>Jeu de Dés</h2>
                            <p>Pariez et tentez de doubler vos gains</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Mise (satoshis)</label>
                        <input type="number" class="form-control" value="10" min="1" max="1000">
                    </div>
                    <div class="form-group">
                        <label>Cible : <span id="diceTarget">50</span></label>
                        <input type="range" class="slider" min="5" max="95" value="50"
                            oninput="document.getElementById('diceTarget').textContent = this.value">
                    </div>
                    <div class="form-group">
                        <label>Multiplicateur : <strong style="color: var(--accent);">1.9x</strong></label>
                    </div>
                    <button class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-dice"></i> Lancer les Dés
                    </button>
                </div>

                <!-- Wheel of Fortune -->
                <div class="game-card">
                    <div class="game-header">
                        <i class="fas fa-dharmachakra"></i>
                        <div>
                            <h2>Roue de Fortune</h2>
                            <p>Un tour gratuit par jour !</p>
                        </div>
                    </div>

                    <div class="wheel-container">
                        <div class="wheel" id="wheel"></div>
                        <div class="wheel-pointer"><i class="fas fa-caret-down"></i></div>
                    </div>

                    <button class="btn btn-primary btn-block btn-lg" onclick="spinWheel()">
                        <i class="fas fa-sync"></i> Tourner la Roue
                    </button>
                </div>

                <!-- Lottery -->
                <div class="game-card">
                    <div class="game-header">
                        <i class="fas fa-ticket-alt"></i>
                        <div>
                            <h2>Loterie Quotidienne</h2>
                            <p>Choisissez 5 numéros et tentez de gagner le jackpot !</p>
                        </div>
                    </div>

                    <div class="lottery-info">
                        <div class="jackpot-display">
                            <div class="label">Jackpot actuel</div>
                            <div class="value">0.00100000 BTC</div>
                        </div>
                        <div class="draw-time">
                            <div class="label">Prochain tirage</div>
                            <div class="value">21:00 UTC</div>
                        </div>
                    </div>

                    <div class="lottery-numbers">
                        <label>Vos numéros (1-50) :</label>
                        <div class="number-inputs">
                            <input type="number" class="lottery-num" min="1" max="50" placeholder="?">
                            <input type="number" class="lottery-num" min="1" max="50" placeholder="?">
                            <input type="number" class="lottery-num" min="1" max="50" placeholder="?">
                            <input type="number" class="lottery-num" min="1" max="50" placeholder="?">
                            <input type="number" class="lottery-num" min="1" max="50" placeholder="?">
                        </div>
                        <button class="btn btn-secondary btn-sm" onclick="randomNumbers()">
                            <i class="fas fa-random"></i> Aléatoire
                        </button>
                    </div>

                    <button class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-ticket-alt"></i> Participer (Gratuit)
                    </button>
                </div>
            </div>

            <!-- Game History -->
            <section class="card">
                <h2 style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                    <i class="fas fa-history" style="color: var(--accent);"></i> Historique des Jeux
                </h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Jeu</th>
                                <th>Résultat</th>
                                <th>Gain</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="loading">Aucun jeu pour le moment</td>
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

    <script>
        function spinWheel() {
            const wheel = document.getElementById('wheel');
            const rotation = Math.floor(Math.random() * 360) + 1440;
            wheel.style.transform = `rotate(${rotation}deg)`;
        }

        function randomNumbers() {
            document.querySelectorAll('.lottery-num').forEach(input => {
                input.value = Math.floor(Math.random() * 50) + 1;
            });
        }
    </script>
</body>

</html>