/**
 * CryptoFaucet - Main JavaScript Application
 */

(function () {
    'use strict';

    // ==========================================
    // CONFIGURATION & STATE
    // ==========================================

    const config = window.APP_CONFIG || {};

    const state = {
        user: null,
        isLoggedIn: false,
        selectedCrypto: 'BTC',
        canClaim: false,
        remainingSeconds: 0,
        wallets: [],
        claimInterval: null
    };

    // ==========================================
    // API CLIENT
    // ==========================================

    const api = {
        baseUrl: '/api',

        async request(endpoint, options = {}) {
            const url = this.baseUrl + endpoint;

            const defaultOptions = {
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': config.csrfToken
                },
                credentials: 'same-origin'
            };

            const response = await fetch(url, { ...defaultOptions, ...options });
            const data = await response.json();

            if (response.status === 401) {
                state.isLoggedIn = false;
                state.user = null;
                renderApp();
            }

            return data;
        },

        get(endpoint) {
            return this.request(endpoint, { method: 'GET' });
        },

        post(endpoint, data) {
            return this.request(endpoint, {
                method: 'POST',
                body: JSON.stringify(data)
            });
        },

        delete(endpoint) {
            return this.request(endpoint, { method: 'DELETE' });
        }
    };

    // ==========================================
    // UTILITIES
    // ==========================================

    const utils = {
        formatCrypto(amount, symbol) {
            const decimals = symbol === 'DOGE' ? 4 : 8;
            return parseFloat(amount).toFixed(decimals);
        },

        formatTime(seconds) {
            const h = Math.floor(seconds / 3600);
            const m = Math.floor((seconds % 3600) / 60);
            const s = seconds % 60;
            return `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
        },

        timeAgo(date) {
            const seconds = Math.floor((new Date() - new Date(date)) / 1000);
            const intervals = {
                année: 31536000,
                mois: 2592000,
                jour: 86400,
                heure: 3600,
                minute: 60
            };

            for (const [unit, secondsInUnit] of Object.entries(intervals)) {
                const interval = Math.floor(seconds / secondsInUnit);
                if (interval >= 1) {
                    return `il y a ${interval} ${unit}${interval > 1 && unit !== 'mois' ? 's' : ''}`;
                }
            }
            return 'à l\'instant';
        },

        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    };

    // ==========================================
    // TOAST NOTIFICATIONS
    // ==========================================

    const toast = {
        container: null,

        init() {
            this.container = document.getElementById('toastContainer');
        },

        show(message, type = 'info', duration = 4000) {
            const toastEl = document.createElement('div');
            toastEl.className = `toast ${type}`;
            toastEl.innerHTML = `
                <span>${utils.escapeHtml(message)}</span>
                <button onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;cursor:pointer;">&times;</button>
            `;

            this.container.appendChild(toastEl);

            setTimeout(() => {
                toastEl.style.animation = 'slideIn 0.3s ease reverse';
                setTimeout(() => toastEl.remove(), 300);
            }, duration);
        },

        success(message) { this.show(message, 'success'); },
        error(message) { this.show(message, 'error'); },
        warning(message) { this.show(message, 'warning'); },
        info(message) { this.show(message, 'info'); }
    };

    // ==========================================
    // MODAL MANAGEMENT
    // ==========================================

    const modal = {
        element: null,
        content: null,

        init() {
            this.element = document.getElementById('authModal');
            this.content = document.getElementById('authModalContent');

            // Close on overlay click
            this.element.querySelector('.modal-overlay').addEventListener('click', () => this.close());
            this.element.querySelector('.modal-close').addEventListener('click', () => this.close());

            // Close on escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') this.close();
            });
        },

        open(content) {
            this.content.innerHTML = content;
            this.element.classList.add('active');
            document.body.style.overflow = 'hidden';
        },

        close() {
            this.element.classList.remove('active');
            document.body.style.overflow = '';
        }
    };

    // ==========================================
    // AUTH FORMS
    // ==========================================

    const auth = {
        showLogin() {
            modal.open(`
                <h2 class="text-center mb-lg">Connexion</h2>
                <form id="loginForm">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-input" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg">Se connecter</button>
                </form>
                <p class="text-center mt-md text-muted">
                    Pas de compte ? <a href="#" onclick="app.auth.showRegister(); return false;">S'inscrire</a>
                </p>
            `);

            document.getElementById('loginForm').addEventListener('submit', this.handleLogin.bind(this));
        },

        showRegister() {
            const refCode = sessionStorage.getItem('referral_code') || config.referralCode || '';

            modal.open(`
                <h2 class="text-center mb-lg">Inscription</h2>
                <form id="registerForm">
                    <div class="form-group">
                        <label class="form-label">Nom d'utilisateur</label>
                        <input type="text" name="username" class="form-input" required minlength="3" maxlength="50">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-input" required minlength="8">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Code de parrainage (optionnel)</label>
                        <input type="text" name="ref" class="form-input" value="${utils.escapeHtml(refCode)}">
                    </div>
                    <div class="form-group">
                        <div class="h-captcha" data-sitekey="${config.hcaptchaSiteKey}"></div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg">Créer mon compte</button>
                </form>
                <p class="text-center mt-md text-muted">
                    Déjà inscrit ? <a href="#" onclick="app.auth.showLogin(); return false;">Se connecter</a>
                </p>
            `);

            // Reload hCaptcha
            if (window.hcaptcha) {
                setTimeout(() => hcaptcha.render(document.querySelector('.h-captcha')), 100);
            }

            document.getElementById('registerForm').addEventListener('submit', this.handleRegister.bind(this));
        },

        async handleLogin(e) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span>';

            const data = {
                email: form.email.value,
                password: form.password.value
            };

            const result = await api.post('/auth/login', data);

            btn.disabled = false;
            btn.textContent = 'Se connecter';

            if (result.success) {
                state.isLoggedIn = true;
                state.user = result.user;
                modal.close();
                toast.success('Connexion réussie !');
                renderApp();
                loadDashboard();
            } else {
                toast.error(result.error || 'Erreur de connexion');
            }
        },

        async handleRegister(e) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span>';

            const captchaResponse = window.hcaptcha ? hcaptcha.getResponse() : '';

            const data = {
                username: form.username.value,
                email: form.email.value,
                password: form.password.value,
                ref: form.ref.value,
                captcha: captchaResponse
            };

            const result = await api.post('/auth/register', data);

            btn.disabled = false;
            btn.textContent = 'Créer mon compte';

            if (result.success) {
                toast.success('Compte créé ! Vérifiez votre email.');
                this.showLogin();
            } else {
                toast.error(result.error || (result.errors ? result.errors.join(', ') : 'Erreur'));
                if (window.hcaptcha) hcaptcha.reset();
            }
        },

        async logout() {
            await api.post('/auth/logout');
            state.isLoggedIn = false;
            state.user = null;
            toast.info('Déconnexion réussie');
            renderApp();
        }
    };

    // ==========================================
    // FAUCET LOGIC
    // ==========================================

    const faucet = {
        async loadStatus() {
            const result = await api.get(`/faucet/status?crypto=${state.selectedCrypto}`);

            if (result.success) {
                state.canClaim = result.can_claim;
                state.remainingSeconds = result.remaining_seconds || 0;
                state.wallets = result.wallets;

                this.updateTimer();
                this.startTimerInterval();
            }
        },

        updateTimer() {
            const timerEl = document.querySelector('.claim-timer');
            const claimBtn = document.querySelector('.claim-btn');

            if (!timerEl) return;

            if (state.canClaim || state.remainingSeconds <= 0) {
                timerEl.textContent = 'PRÊT !';
                timerEl.classList.add('ready');
                if (claimBtn) {
                    claimBtn.disabled = false;
                    claimBtn.textContent = 'CLAIM';
                }
            } else {
                timerEl.textContent = utils.formatTime(state.remainingSeconds);
                timerEl.classList.remove('ready');
                if (claimBtn) {
                    claimBtn.disabled = true;
                    claimBtn.textContent = 'ATTENDRE';
                }
            }
        },

        startTimerInterval() {
            if (state.claimInterval) {
                clearInterval(state.claimInterval);
            }

            state.claimInterval = setInterval(() => {
                if (state.remainingSeconds > 0) {
                    state.remainingSeconds--;
                    this.updateTimer();
                } else if (!state.canClaim) {
                    state.canClaim = true;
                    this.updateTimer();
                }
            }, 1000);
        },

        async claim() {
            const claimBtn = document.querySelector('.claim-btn');
            if (!claimBtn || claimBtn.disabled) return;

            claimBtn.disabled = true;
            claimBtn.innerHTML = '<span class="spinner"></span>';

            // Get hCaptcha response
            const captchaResponse = window.hcaptcha ? hcaptcha.getResponse() : '';

            if (!captchaResponse) {
                toast.error('Veuillez compléter le captcha');
                claimBtn.disabled = false;
                claimBtn.textContent = 'CLAIM';
                return;
            }

            const result = await api.post('/faucet/claim', {
                crypto: state.selectedCrypto,
                captcha: captchaResponse
            });

            if (result.success) {
                toast.success(`+${utils.formatCrypto(result.reward.final_amount, state.selectedCrypto)} ${state.selectedCrypto} !`);

                state.canClaim = false;
                state.remainingSeconds = result.remaining_seconds || 3600;

                this.updateTimer();
                this.updateWalletDisplay(result.new_balance);
            } else {
                toast.error(result.error || 'Erreur lors du claim');
            }

            // Reset captcha
            if (window.hcaptcha) hcaptcha.reset();

            claimBtn.disabled = state.remainingSeconds > 0;
            claimBtn.textContent = state.canClaim ? 'CLAIM' : 'ATTENDRE';
        },

        updateWalletDisplay(newBalance) {
            const wallet = state.wallets.find(w => w.crypto_symbol === state.selectedCrypto);
            if (wallet) {
                wallet.balance = newBalance;
            }

            const balanceEl = document.querySelector(`.wallet-card[data-crypto="${state.selectedCrypto}"] .wallet-balance`);
            if (balanceEl) {
                balanceEl.textContent = utils.formatCrypto(newBalance, state.selectedCrypto);
            }
        },

        selectCrypto(symbol) {
            state.selectedCrypto = symbol;
            this.loadStatus();

            // Update UI
            document.querySelectorAll('.crypto-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.crypto === symbol);
            });
        }
    };

    // ==========================================
    // DASHBOARD
    // ==========================================

    async function loadDashboard() {
        if (!state.isLoggedIn) return;

        const result = await api.get('/faucet/dashboard');

        if (result.success) {
            state.user = { ...state.user, ...result.user };
            state.wallets = result.wallets;

            renderDashboard(result);
        }
    }

    function renderDashboard(data) {
        const mainContent = document.getElementById('mainContent');

        const walletsHtml = data.wallets.map(w => `
            <div class="card wallet-card" data-crypto="${w.crypto_symbol}">
                <div class="wallet-icon ${w.crypto_symbol.toLowerCase()}">${getCryptoIcon(w.crypto_symbol)}</div>
                <div>
                    <div class="wallet-balance">${utils.formatCrypto(w.balance, w.crypto_symbol)}</div>
                    <div class="wallet-name">${w.crypto_name}</div>
                </div>
            </div>
        `).join('');

        mainContent.innerHTML = `
            <section class="hero">
                <div class="container">
                    <h1 class="hero-title">Bienvenue, ${utils.escapeHtml(data.user.username)} !</h1>
                    <p class="hero-subtitle">Votre rang : <span style="color: ${data.user.rank_color}">${data.user.rank_name}</span></p>
                </div>
            </section>
            
            <div class="container dashboard">
                <div class="dashboard-main">
                    <!-- Wallets -->
                    <section>
                        <h2 class="mb-md">💰 Mes Soldes</h2>
                        <div class="wallet-grid">${walletsHtml}</div>
                    </section>
                    
                    <!-- Faucet -->
                    <section id="faucet" class="faucet-section">
                        <div class="card faucet-card">
                            <h2>Claim Gratuit</h2>
                            
                            <div class="crypto-selector">
                                ${data.wallets.map(w => `
                                    <button class="crypto-btn ${w.crypto_symbol === state.selectedCrypto ? 'active' : ''}" 
                                            data-crypto="${w.crypto_symbol}"
                                            onclick="app.faucet.selectCrypto('${w.crypto_symbol}')">
                                        <span class="icon">${getCryptoIcon(w.crypto_symbol)}</span>
                                        <span class="name">${w.crypto_symbol}</span>
                                    </button>
                                `).join('')}
                            </div>
                            
                            <div class="claim-timer">--:--:--</div>
                            
                            <div class="reward-estimate">
                                <div class="reward-bonuses">
                                    <span class="bonus-badge">+${data.user.reward_bonus}% Rang</span>
                                    <span class="bonus-badge">🔥 ${data.streak.current} jours</span>
                                </div>
                            </div>
                            
                            <div class="h-captcha" data-sitekey="${config.hcaptchaSiteKey}" style="margin: 20px auto; display: flex; justify-content: center;"></div>
                            
                            <button class="claim-btn" onclick="app.faucet.claim()" disabled>ATTENDRE</button>
                        </div>
                    </section>
                </div>
                
                <div class="dashboard-sidebar">
                    <!-- Rank & XP -->
                    <div class="card rank-card">
                        <div class="rank-badge" style="border-color: ${data.user.rank_color}; color: ${data.user.rank_color}">
                            ⭐ ${data.user.rank_name}
                        </div>
                        <div class="xp-bar">
                            <div class="xp-progress" style="width: ${calculateXpProgress(data.user.xp_total)}%"></div>
                        </div>
                        <div class="xp-text">${data.user.xp_total} XP</div>
                    </div>
                    
                    <!-- Streak -->
                    <div class="card">
                        <h3 class="text-center mb-md">🔥 Série</h3>
                        <div class="streak-display">
                            <span class="streak-flame">🔥</span>
                            <div>
                                <div class="streak-count">${data.streak.current}</div>
                                <div class="streak-label">jours</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Referral -->
                    <div class="card">
                        <h3 class="mb-md">👥 Parrainage</h3>
                        <div class="referral-link-box">
                            <input type="text" class="referral-link-input" value="${data.referrals.link}" readonly id="refLink">
                            <button class="btn btn-secondary copy-btn" onclick="app.copyReferralLink()">📋</button>
                        </div>
                        <p class="text-muted mt-sm text-center">Gagnez ${15}% des claims de vos filleuls !</p>
                    </div>
                </div>
            </div>
        `;

        // Render hCaptcha
        if (window.hcaptcha) {
            setTimeout(() => {
                const captchaEl = document.querySelector('.faucet-card .h-captcha');
                if (captchaEl) hcaptcha.render(captchaEl);
            }, 100);
        }

        // Load faucet status
        faucet.loadStatus();
    }

    // ==========================================
    // HELPERS
    // ==========================================

    function getCryptoIcon(symbol) {
        const icons = {
            BTC: '₿',
            ETH: 'Ξ',
            LTC: 'Ł',
            DOGE: 'Ð'
        };
        return icons[symbol] || '💰';
    }

    function calculateXpProgress(xp) {
        // Simple tier calculation
        const tiers = [0, 1000, 5000, 20000, 50000, 100000];
        let currentTier = 0;
        let nextTier = tiers[1];

        for (let i = 0; i < tiers.length - 1; i++) {
            if (xp >= tiers[i]) {
                currentTier = tiers[i];
                nextTier = tiers[i + 1];
            }
        }

        const progress = ((xp - currentTier) / (nextTier - currentTier)) * 100;
        return Math.min(progress, 100);
    }

    // ==========================================
    // RENDER APP
    // ==========================================

    function renderApp() {
        const headerActions = document.getElementById('headerActions');

        if (state.isLoggedIn && state.user) {
            headerActions.innerHTML = `
                <span class="text-muted">👤 ${utils.escapeHtml(state.user.username)}</span>
                <button class="btn btn-secondary" onclick="app.auth.logout()">Déconnexion</button>
            `;
        } else {
            headerActions.innerHTML = `
                <button class="btn btn-secondary" onclick="app.auth.showLogin()">Connexion</button>
                <button class="btn btn-primary" onclick="app.auth.showRegister()">S'inscrire</button>
            `;

            renderLandingPage();
        }
    }

    function renderLandingPage() {
        const mainContent = document.getElementById('mainContent');

        mainContent.innerHTML = `
            <section class="hero">
                <div class="container">
                    <h1 class="hero-title">Gagnez des Cryptos Gratuitement</h1>
                    <p class="hero-subtitle">Claim toutes les heures et recevez du Bitcoin, Ethereum, Litecoin et Dogecoin. Simple, rapide et 100% gratuit.</p>
                    <button class="btn btn-primary btn-lg" onclick="app.auth.showRegister()">
                        Commencer Maintenant 🚀
                    </button>
                    
                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-value">10K+</div>
                            <div class="stat-label">Utilisateurs</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">₿ 0.5</div>
                            <div class="stat-label">Distribués</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">4</div>
                            <div class="stat-label">Cryptos</div>
                        </div>
                    </div>
                </div>
            </section>
            
            <section class="container" style="padding: 60px 0;">
                <h2 class="text-center mb-lg">Comment ça marche ?</h2>
                <div class="wallet-grid">
                    <div class="card text-center">
                        <div style="font-size: 3rem; margin-bottom: 16px;">📝</div>
                        <h3>1. Inscrivez-vous</h3>
                        <p class="text-muted">Créez votre compte gratuitement en quelques secondes</p>
                    </div>
                    <div class="card text-center">
                        <div style="font-size: 3rem; margin-bottom: 16px;">⏰</div>
                        <h3>2. Attendez le Timer</h3>
                        <p class="text-muted">Un claim disponible toutes les heures</p>
                    </div>
                    <div class="card text-center">
                        <div style="font-size: 3rem; margin-bottom: 16px;">💰</div>
                        <h3>3. Récoltez</h3>
                        <p class="text-muted">Cliquez sur Claim et recevez vos cryptos</p>
                    </div>
                    <div class="card text-center">
                        <div style="font-size: 3rem; margin-bottom: 16px;">🏦</div>
                        <h3>4. Retirez</h3>
                        <p class="text-muted">Transférez vers votre wallet FaucetPay</p>
                    </div>
                </div>
            </section>
            
            <section id="faq" class="container" style="padding: 60px 0;">
                <h2 class="text-center mb-lg">Questions Fréquentes</h2>
                <div class="card mb-md">
                    <h4>Comment sont financées les récompenses ?</h4>
                    <p class="text-muted mt-sm">Les récompenses proviennent des revenus publicitaires affichés sur le site.</p>
                </div>
                <div class="card mb-md">
                    <h4>Quel est le minimum de retrait ?</h4>
                    <p class="text-muted mt-sm">Le minimum varie selon la crypto. Les retraits se font instantanément via FaucetPay.</p>
                </div>
                <div class="card">
                    <h4>Puis-je augmenter mes gains ?</h4>
                    <p class="text-muted mt-sm">Oui ! Montez en rang pour obtenir des bonus, maintenez votre série quotidienne, et parrainez vos amis.</p>
                </div>
            </section>
        `;
    }

    // ==========================================
    // COPY REFERRAL LINK
    // ==========================================

    function copyReferralLink() {
        const input = document.getElementById('refLink');
        if (input) {
            input.select();
            document.execCommand('copy');
            toast.success('Lien copié !');
        }
    }

    // ==========================================
    // INITIALIZATION
    // ==========================================

    async function init() {
        toast.init();
        modal.init();

        // Check if user is already logged in
        const profile = await api.get('/auth/profile');

        if (profile.success) {
            state.isLoggedIn = true;
            state.user = profile.user;
        }

        renderApp();

        if (state.isLoggedIn) {
            loadDashboard();
        }

        // Store referral code
        if (config.referralCode) {
            sessionStorage.setItem('referral_code', config.referralCode);
        }
    }

    // ==========================================
    // EXPOSE TO GLOBAL
    // ==========================================

    window.app = {
        auth,
        faucet,
        copyReferralLink,
        state,
        utils
    };

    // Start app when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
