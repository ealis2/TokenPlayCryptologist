<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portefeuille - Cryptologist TokenPlay</title>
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
            --eth: #627eea;
            --text: #f1f5f9;
            --text-secondary: #94a3b8;
            --border: #1e293b;
            --gradient-1: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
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

        .btn-lg {
            padding: 16px 32px;
            font-size: 1.05rem;
        }

        .btn-block {
            width: 100%;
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

        /* Wallet Grid */
        .wallet-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .balance-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s;
        }

        .balance-card:hover {
            border-color: var(--accent);
            transform: translateY(-4px);
        }

        .balance-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .crypto-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #fff;
        }

        .crypto-icon.btc {
            background: linear-gradient(135deg, #f7931a, #ff9500);
        }

        .crypto-icon.eth {
            background: linear-gradient(135deg, #627eea, #8c9eff);
        }

        .crypto-icon.ltc {
            background: linear-gradient(135deg, #bfbbbb, #a0a0a0);
        }

        .crypto-icon.doge {
            background: linear-gradient(135deg, #c2a633, #d4b642);
        }

        .crypto-icon.usdt {
            background: linear-gradient(135deg, #26a17b, #1e8f6e);
        }

        .crypto-name {
            font-weight: 700;
            font-size: 1.1rem;
        }

        .crypto-symbol {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .balance-amount {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 16px;
        }

        .balance-usd {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 16px;
        }

        .balance-actions {
            display: flex;
            gap: 10px;
        }

        /* Forms */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 24px;
        }

        .card h2 {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            font-size: 1.25rem;
        }

        .card h2 i {
            color: var(--accent);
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
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
        }

        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .data-table th {
            background: #1e293b;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.15);
            color: var(--warning);
        }

        .status-completed {
            background: rgba(16, 185, 129, 0.15);
            color: var(--success);
        }

        .status-rejected {
            background: rgba(239, 68, 68, 0.15);
            color: var(--danger);
        }

        .loading {
            text-align: center;
            color: #64748b;
            padding: 40px;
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

            .balance-actions {
                flex-direction: column;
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
                    <a href="tasks.php" class="nav-link"><i class="fas fa-tasks"></i> Tâches</a>
                    <a href="wallet.php" class="nav-link active" style="color: #60a5fa; font-weight: 700;"><i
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
            <h1 class="page-title"><i class="fas fa-wallet"></i> Portefeuille</h1>
            <p class="page-subtitle">Gérez vos soldes et demandez des retraits</p>

            <!-- Balances -->
            <div class="wallet-grid">
                <div class="balance-card">
                    <div class="balance-header">
                        <div class="crypto-icon btc"><i class="fab fa-bitcoin"></i></div>
                        <div>
                            <div class="crypto-name">Bitcoin</div>
                            <div class="crypto-symbol">BTC</div>
                        </div>
                    </div>
                    <div class="balance-amount">0.00000000</div>
                    <div class="balance-usd">≈ $0.00 USD</div>
                    <div class="balance-actions">
                        <button class="btn btn-primary" style="flex: 1;">Retirer</button>
                    </div>
                </div>

                <div class="balance-card">
                    <div class="balance-header">
                        <div class="crypto-icon eth"><i class="fab fa-ethereum"></i></div>
                        <div>
                            <div class="crypto-name">Ethereum</div>
                            <div class="crypto-symbol">ETH</div>
                        </div>
                    </div>
                    <div class="balance-amount">0.00000000</div>
                    <div class="balance-usd">≈ $0.00 USD</div>
                    <div class="balance-actions">
                        <button class="btn btn-primary" style="flex: 1;">Retirer</button>
                    </div>
                </div>

                <div class="balance-card">
                    <div class="balance-header">
                        <div class="crypto-icon ltc"><i class="fas fa-coins"></i></div>
                        <div>
                            <div class="crypto-name">Litecoin</div>
                            <div class="crypto-symbol">LTC</div>
                        </div>
                    </div>
                    <div class="balance-amount">0.00000000</div>
                    <div class="balance-usd">≈ $0.00 USD</div>
                    <div class="balance-actions">
                        <button class="btn btn-primary" style="flex: 1;">Retirer</button>
                    </div>
                </div>

                <div class="balance-card">
                    <div class="balance-header">
                        <div class="crypto-icon doge"><i class="fas fa-dog"></i></div>
                        <div>
                            <div class="crypto-name">Dogecoin</div>
                            <div class="crypto-symbol">DOGE</div>
                        </div>
                    </div>
                    <div class="balance-amount">0.00000000</div>
                    <div class="balance-usd">≈ $0.00 USD</div>
                    <div class="balance-actions">
                        <button class="btn btn-primary" style="flex: 1;">Retirer</button>
                    </div>
                </div>
            </div>

            <!-- Withdrawal Form -->
            <div class="card">
                <h2><i class="fas fa-paper-plane"></i> Demander un Retrait</h2>
                <form>
                    <div class="form-group">
                        <label>Cryptomonnaie</label>
                        <select class="form-control">
                            <option value="BTC">Bitcoin (BTC) - Min: 0.00010000</option>
                            <option value="ETH">Ethereum (ETH) - Min: 0.00100000</option>
                            <option value="LTC">Litecoin (LTC) - Min: 0.00100000</option>
                            <option value="DOGE">Dogecoin (DOGE) - Min: 10.00000000</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Adresse FaucetPay</label>
                        <input type="text" class="form-control" placeholder="Votre adresse FaucetPay...">
                    </div>
                    <div class="form-group">
                        <label>Montant</label>
                        <input type="number" class="form-control" placeholder="0.00000000" step="0.00000001">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-paper-plane"></i> Envoyer la Demande
                    </button>
                </form>
            </div>

            <!-- Withdrawal History -->
            <div class="card">
                <h2><i class="fas fa-history"></i> Historique des Retraits</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Crypto</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="loading">Aucun retrait pour le moment</td>
                            </tr>
                        </tbody>
                    </table>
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