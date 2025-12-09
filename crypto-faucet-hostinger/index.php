<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cryptologist TokenPlay - Gagnez des Cryptos Gratuitement</title>
    <meta name="description"
        content="Le faucet crypto nouvelle génération. Gagnez Bitcoin, Ethereum, Litecoin et Dogecoin gratuitement toutes les heures.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ==================== MODERN CRYPTO FAUCET DESIGN ==================== */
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
            --gradient-2: linear-gradient(135deg, #0a0e17 0%, #111827 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-dark);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(ellipse at 20% 0%, rgba(16, 185, 129, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 100%, rgba(247, 147, 26, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(98, 126, 234, 0.05) 0%, transparent 70%);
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

        /* ==================== NAVBAR ==================== */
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
            transition: all 0.3s;
        }

        .navbar.scrolled {
            padding: 12px 0;
            background: rgba(10, 14, 23, 0.95);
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
            font-size: 1.5rem;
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
            font-size: 1.4rem;
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link {
            padding: 10px 20px;
            color: var(--text-secondary);
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--text);
            background: var(--bg-card);
        }

        .nav-link i {
            margin-right: 8px;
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

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px var(--accent-glow);
        }

        .btn-secondary {
            background: var(--bg-card);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--bg-card-hover);
            border-color: var(--accent);
        }

        .btn-lg {
            padding: 16px 32px;
            font-size: 1.1rem;
        }

        .btn-xl {
            padding: 20px 48px;
            font-size: 1.2rem;
            border-radius: 16px;
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text);
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* ==================== HERO SECTION ==================== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 0 80px;
            position: relative;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 100px;
            font-size: 0.9rem;
            color: var(--accent);
            margin-bottom: 24px;
        }

        .hero-tag i {
            font-size: 0.8rem;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
        }

        .hero h1 span {
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-text {
            font-size: 1.25rem;
            color: var(--text-secondary);
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            margin-bottom: 60px;
        }

        .hero-stats {
            display: flex;
            gap: 48px;
        }

        .hero-stat {
            text-align: left;
        }

        .hero-stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--accent);
            font-family: 'JetBrains Mono', monospace;
        }

        .hero-stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Hero Visual */
        .hero-visual {
            position: relative;
        }

        .hero-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .hero-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-1);
        }

        .claim-timer {
            text-align: center;
            margin-bottom: 30px;
        }

        .timer-circle {
            width: 180px;
            height: 180px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--bg-dark), var(--bg-card));
            border: 3px solid var(--accent);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow:
                0 0 60px var(--accent-glow),
                inset 0 0 30px rgba(16, 185, 129, 0.1);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                box-shadow: 0 0 40px var(--accent-glow), inset 0 0 30px rgba(16, 185, 129, 0.1);
            }

            50% {
                box-shadow: 0 0 80px var(--accent-glow), inset 0 0 40px rgba(16, 185, 129, 0.15);
            }
        }

        .timer-value {
            font-family: 'JetBrains Mono', monospace;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--accent);
        }

        .timer-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .crypto-selector {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 24px;
        }

        .crypto-btn {
            padding: 14px;
            background: var(--bg-dark);
            border: 2px solid var(--border);
            border-radius: 12px;
            color: var(--text-secondary);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .crypto-btn i {
            font-size: 1.3rem;
        }

        .crypto-btn:hover,
        .crypto-btn.active {
            border-color: var(--btc);
            color: var(--btc);
            background: rgba(247, 147, 26, 0.1);
        }

        .reward-display {
            background: var(--bg-dark);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            margin-bottom: 24px;
        }

        .reward-display .label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .reward-display .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent);
        }

        .claim-btn {
            width: 100%;
            padding: 18px;
            background: var(--gradient-1);
            border: none;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 700;
            color: #000;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .claim-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px var(--accent-glow);
        }

        /* Floating Coins Animation */
        .floating-coins {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
        }

        .coin {
            position: absolute;
            font-size: 2rem;
            animation: float 6s ease-in-out infinite;
            opacity: 0.3;
        }

        .coin:nth-child(1) {
            left: 10%;
            top: 20%;
            animation-delay: 0s;
            color: var(--btc);
        }

        .coin:nth-child(2) {
            left: 80%;
            top: 10%;
            animation-delay: 1s;
            color: var(--eth);
        }

        .coin:nth-child(3) {
            left: 20%;
            top: 70%;
            animation-delay: 2s;
            color: #bfbbbb;
        }

        .coin:nth-child(4) {
            left: 70%;
            top: 60%;
            animation-delay: 3s;
            color: #c2a633;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(10deg);
            }
        }

        /* ==================== FEATURES ==================== */
        .section {
            padding: 100px 0;
        }

        .section-header {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 60px;
        }

        .section-tag {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 100px;
            font-size: 0.85rem;
            color: var(--accent);
            font-weight: 600;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .section-desc {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px;
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: var(--accent);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            background: var(--gradient-1);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #000;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 1.25rem;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        /* ==================== CRYPTOS ==================== */
        .cryptos-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
        }

        .crypto-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 28px;
            text-align: center;
            transition: all 0.3s;
        }

        .crypto-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
        }

        .crypto-icon-lg {
            width: 72px;
            height: 72px;
            margin: 0 auto 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #fff;
        }

        .crypto-icon-lg.btc {
            background: linear-gradient(135deg, #f7931a, #ff9500);
        }

        .crypto-icon-lg.eth {
            background: linear-gradient(135deg, #627eea, #8c9eff);
        }

        .crypto-icon-lg.ltc {
            background: linear-gradient(135deg, #bfbbbb, #a0a0a0);
        }

        .crypto-icon-lg.doge {
            background: linear-gradient(135deg, #c2a633, #d4b642);
        }

        .crypto-icon-lg.usdt {
            background: linear-gradient(135deg, #26a17b, #1e8f6e);
        }

        .crypto-card h3 {
            margin-bottom: 4px;
        }

        .crypto-card .symbol {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .crypto-card .reward {
            color: var(--accent);
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* ==================== HOW IT WORKS ==================== */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .step-card {
            text-align: center;
            padding: 32px 24px;
            position: relative;
        }

        .step-number {
            width: 56px;
            height: 56px;
            background: var(--gradient-1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: #000;
            margin: 0 auto 20px;
        }

        .step-card h3 {
            margin-bottom: 12px;
        }

        .step-card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .step-arrow {
            position: absolute;
            right: -12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent);
            font-size: 1.5rem;
        }

        .step-card:last-child .step-arrow {
            display: none;
        }

        /* ==================== VIP SECTION ==================== */
        .vip-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .vip-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px 32px;
            text-align: center;
            position: relative;
            transition: all 0.3s;
        }

        .vip-card.featured {
            border-color: var(--btc);
            transform: scale(1.05);
        }

        .vip-card.featured::before {
            content: '⭐ POPULAIRE';
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #f7931a, #ff9500);
            padding: 6px 20px;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
        }

        .vip-badge {
            display: inline-block;
            padding: 8px 24px;
            border-radius: 100px;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .vip-badge.bronze {
            background: linear-gradient(135deg, #cd7f32, #b8722c);
            color: #fff;
        }

        .vip-badge.silver {
            background: linear-gradient(135deg, #c0c0c0, #a0a0a0);
            color: #333;
        }

        .vip-badge.gold {
            background: linear-gradient(135deg, #ffd700, #ffb800);
            color: #333;
        }

        .vip-price {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .vip-price span {
            font-size: 1rem;
            color: var(--text-secondary);
            font-weight: 400;
        }

        .vip-duration {
            color: var(--text-secondary);
            margin-bottom: 24px;
        }

        .vip-features {
            list-style: none;
            text-align: left;
            margin-bottom: 32px;
        }

        .vip-features li {
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .vip-features li:last-child {
            border-bottom: none;
        }

        .vip-features i.fa-check {
            color: var(--accent);
        }

        .vip-features i.fa-times {
            color: #ef4444;
        }

        .vip-card .btn {
            width: 100%;
        }

        /* ==================== CTA ==================== */
        .cta-section {
            background: var(--bg-card);
            border-radius: 32px;
            padding: 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
            opacity: 0.3;
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 16px;
        }

        .cta-section p {
            color: var(--text-secondary);
            font-size: 1.1rem;
            margin-bottom: 32px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ==================== FOOTER ==================== */
        .footer {
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            padding: 60px 0 30px;
            margin-top: 100px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 48px;
        }

        .footer-brand p {
            color: var(--text-secondary);
            margin-top: 16px;
            font-size: 0.95rem;
        }

        .footer-col h4 {
            font-size: 1rem;
            margin-bottom: 20px;
            color: var(--text);
        }

        .footer-col a {
            display: block;
            color: var(--text-secondary);
            padding: 6px 0;
            font-size: 0.95rem;
        }

        .footer-col a:hover {
            color: var(--accent);
        }

        .social-links {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .social-links a {
            width: 44px;
            height: 44px;
            background: var(--bg-dark);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .social-links a:hover {
            background: var(--accent);
            color: #000;
        }

        .footer-bottom {
            padding-top: 32px;
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .footer-bottom .disclaimer {
            font-size: 0.8rem;
            margin-top: 12px;
            opacity: 0.7;
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero {
                text-align: center;
            }

            .hero h1 {
                font-size: 3rem;
            }

            .hero-text {
                margin: 0 auto 40px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-stats {
                justify-content: center;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .cryptos-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .steps-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .step-arrow {
                display: none;
            }

            .vip-grid {
                grid-template-columns: 1fr;
            }

            .vip-card.featured {
                transform: scale(1);
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .mobile-toggle {
                display: block;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .hero-stats {
                flex-direction: column;
                gap: 20px;
            }

            .hero-stat {
                text-align: center;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .cryptos-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps-grid {
                grid-template-columns: 1fr;
            }

            .cta-section {
                padding: 48px 24px;
            }

            .cta-section h2 {
                font-size: 1.8rem;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .social-links {
                justify-content: center;
            }

            .crypto-selector {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .cryptos-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 2rem;
            }

            .timer-circle {
                width: 150px;
                height: 150px;
            }

            .timer-value {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="navbar-content">
                <a href="/" class="logo">
                    <div class="logo-icon"><i class="fas fa-coins"></i></div>
                    <span>Cryptologist</span>
                </a>

                <div class="nav-links" id="navLinks">
                    <a href="/" class="nav-link active"><i class="fas fa-home"></i> Accueil</a>
                    <a href="faucet.php" class="nav-link" style="color: #34d399; font-weight: 700;"><i class="fas fa-faucet"></i> Faucet</a>
                    <a href="games.php" class="nav-link" style="color: #fbbf24; font-weight: 700;"><i class="fas fa-dice"></i> Jeux</a>
                    <a href="tasks.php" class="nav-link"><i class="fas fa-tasks"></i> Tâches</a>
                    <a href="wallet.php" class="nav-link" style="color: #60a5fa; font-weight: 700;"><i class="fas fa-wallet"></i> Portefeuille</a>
                    <a href="leaderboard.php" class="nav-link"><i class="fas fa-trophy"></i> Classement</a>
                    <a href="profile.php" class="nav-link" style="color: #a78bfa;"><i class="fas fa-crown"></i> VIP</a>
                    <a href="profile.php" class="nav-link" style="color: #f472b6;"><i class="fas fa-users"></i> Parrainage</a>
                </div>

                <div class="nav-actions">
                    <a href="login.php" class="btn btn-secondary"><i class="fas fa-sign-in-alt"></i> Connexion</a>
                    <a href="register.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> S'inscrire</a>
                </div>

                <button class="mobile-toggle" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="floating-coins">
            <i class="fab fa-bitcoin coin"></i>
            <i class="fab fa-ethereum coin"></i>
            <i class="fas fa-coins coin"></i>
            <i class="fas fa-dog coin"></i>
        </div>

        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <div class="hero-tag">
                        <i class="fas fa-bolt"></i>
                        <span>Faucet Crypto #1 en France</span>
                    </div>

                    <h1>Gagnez des <span>Cryptos</span> Gratuitement</h1>

                    <p class="hero-text">
                        Réclamez vos récompenses toutes les heures. Bitcoin, Ethereum, Litecoin, Dogecoin - c'est
                        gratuit et sans risque.
                    </p>

                    <div class="hero-buttons">
                        <a href="#register" class="btn btn-primary btn-xl">
                            <i class="fas fa-rocket"></i> Commencer Maintenant
                        </a>
                        <a href="#how-it-works" class="btn btn-secondary btn-lg">
                            <i class="fas fa-play"></i> Comment ça marche
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div class="hero-stat">
                            <div class="hero-stat-value">10,423</div>
                            <div class="hero-stat-label">Utilisateurs actifs</div>
                        </div>
                        <div class="hero-stat">
                            <div class="hero-stat-value">0.5 BTC</div>
                            <div class="hero-stat-label">Distribués ce mois</div>
                        </div>
                        <div class="hero-stat">
                            <div class="hero-stat-value">60 min</div>
                            <div class="hero-stat-label">Entre chaque claim</div>
                        </div>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="hero-card">
                        <div class="claim-timer">
                            <div class="timer-circle">
                                <span class="timer-value">00:00</span>
                                <span class="timer-label">Prêt !</span>
                            </div>
                        </div>

                        <div class="crypto-selector">
                            <button class="crypto-btn active">
                                <i class="fab fa-bitcoin"></i>
                                <span>BTC</span>
                            </button>
                            <button class="crypto-btn">
                                <i class="fab fa-ethereum"></i>
                                <span>ETH</span>
                            </button>
                            <button class="crypto-btn">
                                <i class="fas fa-coins"></i>
                                <span>LTC</span>
                            </button>
                            <button class="crypto-btn">
                                <i class="fas fa-dog"></i>
                                <span>DOGE</span>
                            </button>
                        </div>

                        <div class="reward-display">
                            <div class="label">Récompense estimée</div>
                            <div class="value">10 - 100 satoshis</div>
                        </div>

                        <button class="claim-btn">
                            <i class="fas fa-hand-holding-usd"></i> Réclamer Maintenant
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" id="features">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Fonctionnalités</span>
                <h2 class="section-title">Pourquoi nous choisir ?</h2>
                <p class="section-desc">Des fonctionnalités pensées pour maximiser vos gains et votre expérience</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <h3>Claims Horaires</h3>
                    <p>Réclamez vos cryptos toutes les 60 minutes. Plus vous êtes actif, plus vous gagnez.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Système de Rangs</h3>
                    <p>Montez en grade et débloquez des bonus : +60% de récompenses au rang Diamond.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-fire"></i></div>
                    <h3>Bonus Streak</h3>
                    <p>Connectez-vous chaque jour pour accumuler des bonus jusqu'à +35%.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-gamepad"></i></div>
                    <h3>Mini-Jeux</h3>
                    <p>Dés, Roue de Fortune, Loterie - multipliez vos gains en jouant.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-users"></i></div>
                    <h3>Parrainage 25%</h3>
                    <p>Invitez vos amis et gagnez 25% de leurs gains à vie.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Retraits Instantanés</h3>
                    <p>Retraits automatiques via FaucetPay. Recevez vos cryptos en quelques minutes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Cryptos Section -->
    <section class="section" id="cryptos">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Multi-Crypto</span>
                <h2 class="section-title">Cryptomonnaies Disponibles</h2>
                <p class="section-desc">Choisissez parmi 5 cryptomonnaies majeures</p>
            </div>

            <div class="cryptos-grid">
                <div class="crypto-card">
                    <div class="crypto-icon-lg btc"><i class="fab fa-bitcoin"></i></div>
                    <h3>Bitcoin</h3>
                    <div class="symbol">BTC</div>
                    <div class="reward">10-100 satoshis/claim</div>
                </div>

                <div class="crypto-card">
                    <div class="crypto-icon-lg eth"><i class="fab fa-ethereum"></i></div>
                    <h3>Ethereum</h3>
                    <div class="symbol">ETH</div>
                    <div class="reward">0.00001-0.0001 ETH/claim</div>
                </div>

                <div class="crypto-card">
                    <div class="crypto-icon-lg ltc"><i class="fas fa-coins"></i></div>
                    <h3>Litecoin</h3>
                    <div class="symbol">LTC</div>
                    <div class="reward">0.00001-0.0001 LTC/claim</div>
                </div>

                <div class="crypto-card">
                    <div class="crypto-icon-lg doge"><i class="fas fa-dog"></i></div>
                    <h3>Dogecoin</h3>
                    <div class="symbol">DOGE</div>
                    <div class="reward">0.01-0.1 DOGE/claim</div>
                </div>

                <div class="crypto-card">
                    <div class="crypto-icon-lg usdt"><i class="fas fa-dollar-sign"></i></div>
                    <h3>Tether</h3>
                    <div class="symbol">USDT</div>
                    <div class="reward">0.001-0.01 USDT/claim</div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section" id="how-it-works">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Simple</span>
                <h2 class="section-title">Comment ça marche ?</h2>
                <p class="section-desc">4 étapes simples pour commencer à gagner</p>
            </div>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>Inscription</h3>
                    <p>Créez votre compte en moins d'une minute. C'est gratuit !</p>
                    <span class="step-arrow"><i class="fas fa-arrow-right"></i></span>
                </div>

                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Choisissez</h3>
                    <p>Sélectionnez la crypto que vous souhaitez réclamer.</p>
                    <span class="step-arrow"><i class="fas fa-arrow-right"></i></span>
                </div>

                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Réclamez</h3>
                    <p>Résolvez le captcha et recevez vos récompenses instantanément.</p>
                    <span class="step-arrow"><i class="fas fa-arrow-right"></i></span>
                </div>

                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3>Retirez</h3>
                    <p>Demandez un retrait vers votre wallet FaucetPay.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- VIP Section -->
    <section class="section" id="vip">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Premium</span>
                <h2 class="section-title">Plans VIP</h2>
                <p class="section-desc">Boostez vos gains avec nos plans premium</p>
            </div>

            <div class="vip-grid">
                <div class="vip-card">
                    <span class="vip-badge bronze">VIP BRONZE</span>
                    <div class="vip-price">$4.99<span>/mois</span></div>
                    <div class="vip-duration">30 jours</div>
                    <ul class="vip-features">
                        <li><i class="fas fa-check"></i> +10% de récompenses</li>
                        <li><i class="fas fa-check"></i> -10% de cooldown</li>
                        <li><i class="fas fa-times"></i> Publicités</li>
                        <li><i class="fas fa-times"></i> Retraits prioritaires</li>
                    </ul>
                    <button class="btn btn-secondary">Souscrire</button>
                </div>

                <div class="vip-card featured">
                    <span class="vip-badge silver">VIP SILVER</span>
                    <div class="vip-price">$9.99<span>/mois</span></div>
                    <div class="vip-duration">30 jours</div>
                    <ul class="vip-features">
                        <li><i class="fas fa-check"></i> +25% de récompenses</li>
                        <li><i class="fas fa-check"></i> -20% de cooldown</li>
                        <li><i class="fas fa-check"></i> Sans publicités</li>
                        <li><i class="fas fa-times"></i> Retraits prioritaires</li>
                    </ul>
                    <button class="btn btn-primary">Souscrire</button>
                </div>

                <div class="vip-card">
                    <span class="vip-badge gold">VIP GOLD</span>
                    <div class="vip-price">$19.99<span>/mois</span></div>
                    <div class="vip-duration">30 jours</div>
                    <ul class="vip-features">
                        <li><i class="fas fa-check"></i> +50% de récompenses</li>
                        <li><i class="fas fa-check"></i> -30% de cooldown</li>
                        <li><i class="fas fa-check"></i> Sans publicités</li>
                        <li><i class="fas fa-check"></i> Retraits prioritaires</li>
                    </ul>
                    <button class="btn btn-secondary">Souscrire</button>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section">
        <div class="container">
            <div class="cta-section">
                <div class="cta-content">
                    <h2>Prêt à gagner des cryptos ?</h2>
                    <p>Rejoignez plus de 10 000 utilisateurs qui gagnent des cryptomonnaies gratuitement chaque jour.
                    </p>
                    <a href="#register" class="btn btn-primary btn-xl">
                        <i class="fas fa-rocket"></i> Créer mon compte gratuit
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="/" class="logo">
                        <div class="logo-icon"><i class="fas fa-coins"></i></div>
                        <span>Cryptologist</span>
                    </a>
                    <p>Le faucet crypto nouvelle génération. Gagnez des cryptomonnaies gratuitement, simplement et en
                        toute sécurité.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                        <a href="#"><i class="fab fa-discord"></i></a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Faucet</h4>
                    <a href="faucet.php">Réclamer</a>
                    <a href="games.php">Mini-Jeux</a>
                    <a href="tasks.php">Tâches</a>
                    <a href="leaderboard.php">Classement</a>
                </div>

                <div class="footer-col">
                    <h4>Compte</h4>
                    <a href="#login">Connexion</a>
                    <a href="#register">Inscription</a>
                    <a href="wallet.php">Portefeuille</a>
                    <a href="profile.php">Profil</a>
                </div>

                <div class="footer-col">
                    <h4>Légal</h4>
                    <a href="faq.php">FAQ</a>
                    <a href="terms.php">CGU</a>
                    <a href="privacy.php">Confidentialité</a>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2024 Cryptologist TokenPlay. Tous droits réservés.</p>
                <p class="disclaimer">Les faucets distribuent de très petites quantités de crypto. Ce n'est pas un moyen
                    de s'enrichir.</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        document.getElementById('mobileToggle').addEventListener('click', () => {
            const navLinks = document.getElementById('navLinks');
            navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
        });

        // Crypto selector
        document.querySelectorAll('.crypto-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.crypto-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>

</html>