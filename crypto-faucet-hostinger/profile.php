<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Cryptologist TokenPlay</title>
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
                    <a href="profile.php" class="nav-link active" style="color: #a78bfa;"><i class="fas fa-crown"></i>
                        VIP</a>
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
            <h1 class="page-title"><i class="fas fa-user-circle"></i> Mon Profil</h1>

            <div class="profile-grid">
                <!-- Profile Info -->
                <div class="card">
                    <h2><i class="fas fa-id-card"></i> Informations</h2>
                    <div class="info-row">
                        <span class="label">Nom d'utilisateur</span>
                        <span class="value">MonUsername</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Email</span>
                        <span class="value">user@example.com</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Rang</span>
                        <span class="value" style="color: var(--btc);">Bronze</span>
                    </div>
                    <div class="info-row">
                        <span class="label">XP</span>
                        <span class="value">0</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Streak actuel</span>
                        <span class="value">0 jours 🔥</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Claims totaux</span>
                        <span class="value">0</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Code de parrainage</span>
                        <span class="value"><code>ABCD1234</code></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Membre depuis</span>
                        <span class="value">09/12/2024</span>
                    </div>
                </div>

                <!-- Security -->
                <div class="card">
                    <h2><i class="fas fa-shield-alt"></i> Sécurité</h2>

                    <div class="security-item">
                        <div>
                            <strong>Email vérifié</strong>
                            <span class="status-badge success" style="margin-left: 10px;">✓ Vérifié</span>
                        </div>
                    </div>

                    <div class="security-item">
                        <div>
                            <strong>Authentification 2FA</strong>
                            <span class="status-badge warning" style="margin-left: 10px;">✗ Désactivé</span>
                        </div>
                        <button class="btn btn-outline btn-sm">Configurer</button>
                    </div>

                    <h3>Changer le mot de passe</h3>
                    <form>
                        <div class="form-group">
                            <label>Mot de passe actuel</label>
                            <input type="password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Nouveau mot de passe</label>
                            <input type="password" class="form-control" required minlength="8">
                        </div>
                        <div class="form-group">
                            <label>Confirmer</label>
                            <input type="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Modifier</button>
                    </form>
                </div>

                <!-- Preferences -->
                <div class="card">
                    <h2><i class="fas fa-cog"></i> Préférences</h2>
                    <form>
                        <div class="form-group">
                            <label>Thème</label>
                            <select class="form-control">
                                <option value="dark" selected>Sombre</option>
                                <option value="light">Clair</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Langue</label>
                            <select class="form-control">
                                <option value="fr" selected>Français</option>
                                <option value="en">English</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" checked>
                                <span>Notifications par email</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" checked>
                                <span>Alertes de retrait</span>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Sauvegarder</button>
                    </form>
                </div>

                <!-- VIP Status -->
                <div class="card">
                    <h2><i class="fas fa-crown"></i> Statut VIP</h2>
                    <div class="info-row">
                        <span class="label">Plan actuel</span>
                        <span class="value">Gratuit</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Bonus récompenses</span>
                        <span class="value">+0%</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Réduction cooldown</span>
                        <span class="value">0%</span>
                    </div>
                    <a href="#vip" class="btn btn-primary" style="width: 100%; margin-top: 16px;">
                        <i class="fas fa-rocket"></i> Passer VIP
                    </a>
                </div>

                <!-- Activity Log -->
                <div class="card full-width">
                    <h2><i class="fas fa-history"></i> Activité Récente</h2>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>IP</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Connexion réussie</td>
                                    <td>192.168.1.1</td>
                                    <td>09/12/2024 01:30</td>
                                </tr>
                                <tr>
                                    <td>Inscription</td>
                                    <td>192.168.1.1</td>
                                    <td>09/12/2024 01:25</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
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