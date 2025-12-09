<?php
/**
 * Admin Panel - Interface d'administration
 */

require_once __DIR__ . '/../config/config.php';

use Core\Auth;
use Core\Security;

Auth::startSession();

// Vérifier l'authentification admin
if (!Auth::check() || !Auth::isAdmin()) {
    header('Location: /?admin_required=1');
    exit;
}

$user = Auth::user();
$csrfToken = Security::generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin - <?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .admin-layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }

        .admin-sidebar {
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            padding: var(--space-lg);
        }

        .admin-sidebar h2 {
            font-size: 1.25rem;
            margin-bottom: var(--space-xl);
            color: var(--accent-primary);
        }

        .admin-nav a {
            display: block;
            padding: var(--space-sm) var(--space-md);
            margin-bottom: var(--space-xs);
            border-radius: var(--border-radius-sm);
            color: var(--text-secondary);
            transition: all var(--transition-fast);
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            background: var(--bg-tertiary);
            color: var(--text-primary);
        }

        .admin-content {
            padding: var(--space-xl);
            overflow-y: auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-md);
            margin-bottom: var(--space-xl);
        }

        .stat-card {
            background: var(--bg-card);
            border-radius: var(--border-radius);
            padding: var(--space-lg);
            border: 1px solid var(--border-color);
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--accent-primary);
        }

        .stat-card .label {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            padding: var(--space-sm) var(--space-md);
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table th {
            background: var(--bg-tertiary);
            font-weight: 600;
        }

        .data-table tr:hover {
            background: var(--bg-card-hover);
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.2);
            color: var(--success);
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.2);
            color: var(--warning);
        }

        .badge-error {
            background: rgba(239, 68, 68, 0.2);
            color: var(--error);
        }

        .tab-nav {
            display: flex;
            gap: var(--space-sm);
            margin-bottom: var(--space-lg);
            border-bottom: 1px solid var(--border-color);
        }

        .tab-nav button {
            padding: var(--space-sm) var(--space-md);
            background: transparent;
            color: var(--text-secondary);
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }

        .tab-nav button.active {
            color: var(--accent-primary);
            border-bottom-color: var(--accent-primary);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }
    </style>
</head>

<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <h2>⚙️ Admin Panel</h2>
            <nav class="admin-nav">
                <a href="#dashboard" class="active" data-tab="dashboard">📊 Dashboard</a>
                <a href="#users" data-tab="users">👥 Utilisateurs</a>
                <a href="#withdrawals" data-tab="withdrawals">💸 Retraits</a>
                <a href="#tasks" data-tab="tasks">📋 Tâches</a>
                <a href="#settings" data-tab="settings">⚙️ Paramètres</a>
                <a href="#suspicious" data-tab="suspicious">🚨 Suspects</a>
            </nav>
            <hr style="margin: var(--space-xl) 0; border-color: var(--border-color);">
            <p class="text-muted" style="font-size: 0.875rem;">
                Connecté: <?= htmlspecialchars($user['username']) ?>
            </p>
            <a href="/" class="btn btn-secondary btn-block mt-md">← Retour au site</a>
        </aside>

        <main class="admin-content">
            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab-content active">
                <h1 class="mb-lg">📊 Dashboard</h1>
                <div class="stats-grid" id="statsGrid">
                    <div class="stat-card">
                        <div class="spinner"></div>
                    </div>
                </div>
                <div class="card">
                    <h3 class="mb-md">Claims - 7 derniers jours</h3>
                    <canvas id="claimsChart" height="100"></canvas>
                </div>
            </div>

            <!-- Users Tab -->
            <div id="users" class="tab-content">
                <h1 class="mb-lg">👥 Utilisateurs</h1>
                <div class="mb-md" style="display: flex; gap: var(--space-md);">
                    <input type="text" class="form-input" id="userSearch" placeholder="Rechercher..."
                        style="max-width: 300px;">
                    <select class="form-input" id="userStatus" style="max-width: 150px;">
                        <option value="">Tous</option>
                        <option value="active">Actifs</option>
                        <option value="suspended">Suspendus</option>
                        <option value="banned">Bannis</option>
                    </select>
                    <button class="btn btn-primary" onclick="loadUsers()">Rechercher</button>
                </div>
                <div class="card">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Username</th>
                                <th>Statut</th>
                                <th>Rang</th>
                                <th>Claims</th>
                                <th>Flags</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTable">
                            <tr>
                                <td colspan="8" class="text-center">Chargement...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Withdrawals Tab -->
            <div id="withdrawals" class="tab-content">
                <h1 class="mb-lg">💸 Retraits en attente</h1>
                <div class="card">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Utilisateur</th>
                                <th>Crypto</th>
                                <th>Montant</th>
                                <th>Adresse</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="withdrawalsTable">
                            <tr>
                                <td colspan="7" class="text-center">Chargement...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Settings Tab -->
            <div id="settings" class="tab-content">
                <h1 class="mb-lg">⚙️ Paramètres</h1>
                <div class="card">
                    <form id="settingsForm">
                        <div id="settingsFields">Chargement...</div>
                        <button type="submit" class="btn btn-primary mt-lg">Sauvegarder</button>
                    </form>
                </div>
            </div>

            <!-- Tasks Tab -->
            <div id="tasks" class="tab-content">
                <h1 class="mb-lg">📋 Gestion des Tâches</h1>
                <button class="btn btn-primary mb-md" onclick="showTaskModal()">+ Nouvelle Tâche</button>
                <div class="card">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Type</th>
                                <th>Titre</th>
                                <th>Récompense</th>
                                <th>Complétions</th>
                                <th>Actif</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="tasksTable">
                            <tr>
                                <td colspan="7" class="text-center">Chargement...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Suspicious Tab -->
            <div id="suspicious" class="tab-content">
                <h1 class="mb-lg">🚨 Comptes Suspects</h1>
                <div class="card">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Type</th>
                                <th>Détails</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="suspiciousTable">
                            <tr>
                                <td colspan="5" class="text-center">Chargement...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        const API_BASE = '/admin/api';
        const csrfToken = '<?= $csrfToken ?>';

        // API Helper
        async function api(endpoint, options = {}) {
            const res = await fetch(API_BASE + endpoint, {
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
                credentials: 'same-origin',
                ...options
            });
            return res.json();
        }

        // Tab Navigation
        document.querySelectorAll('.admin-nav a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const tab = link.dataset.tab;

                document.querySelectorAll('.admin-nav a').forEach(l => l.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));

                link.classList.add('active');
                document.getElementById(tab).classList.add('active');

                loadTabData(tab);
            });
        });

        function loadTabData(tab) {
            switch (tab) {
                case 'dashboard': loadDashboard(); break;
                case 'users': loadUsers(); break;
                case 'withdrawals': loadWithdrawals(); break;
                case 'tasks': loadTasks(); break;
                case 'settings': loadSettings(); break;
                case 'suspicious': loadSuspicious(); break;
            }
        }

        // Dashboard
        async function loadDashboard() {
            const { stats } = await api('/dashboard');
            document.getElementById('statsGrid').innerHTML = `
                <div class="stat-card"><div class="value">${stats.users.total_users}</div><div class="label">Utilisateurs</div></div>
                <div class="stat-card"><div class="value">${stats.users.active_24h}</div><div class="label">Actifs (24h)</div></div>
                <div class="stat-card"><div class="value">${stats.claims.claims_today}</div><div class="label">Claims aujourd'hui</div></div>
                <div class="stat-card"><div class="value">${stats.withdrawals.pending}</div><div class="label">Retraits en attente</div></div>
                <div class="stat-card"><div class="value">${stats.suspicious_count}</div><div class="label">Comptes suspects</div></div>
            `;
        }

        // Users
        async function loadUsers() {
            const search = document.getElementById('userSearch').value;
            const status = document.getElementById('userStatus').value;
            const { users } = await api(`/users?search=${search}&status=${status}`);

            document.getElementById('usersTable').innerHTML = users.map(u => `
                <tr>
                    <td>${u.id}</td>
                    <td>${u.email}</td>
                    <td>${u.username}</td>
                    <td><span class="badge badge-${u.status === 'active' ? 'success' : 'error'}">${u.status}</span></td>
                    <td>${u.rank_name}</td>
                    <td>${u.claim_count}</td>
                    <td>${u.flags > 0 ? '<span class="badge badge-warning">' + u.flags + '</span>' : '-'}</td>
                    <td>
                        ${u.status === 'active'
                    ? '<button class="btn btn-secondary" onclick="banUser(' + u.id + ')">Ban</button>'
                    : '<button class="btn btn-secondary" onclick="unbanUser(' + u.id + ')">Unban</button>'}
                    </td>
                </tr>
            `).join('');
        }

        async function banUser(id) {
            if (confirm('Bannir cet utilisateur ?')) {
                await api('/users/ban', { method: 'POST', body: JSON.stringify({ user_id: id }) });
                loadUsers();
            }
        }

        async function unbanUser(id) {
            await api('/users/unban', { method: 'POST', body: JSON.stringify({ user_id: id }) });
            loadUsers();
        }

        // Withdrawals
        async function loadWithdrawals() {
            const { withdrawals } = await api('/withdrawals/pending');
            document.getElementById('withdrawalsTable').innerHTML = withdrawals.length ? withdrawals.map(w => `
                <tr>
                    <td>${w.id}</td>
                    <td>${w.username} (${w.email})</td>
                    <td>${w.crypto_symbol}</td>
                    <td>${w.net_amount}</td>
                    <td style="font-size:0.75rem">${w.address.substring(0, 20)}...</td>
                    <td>${w.created_at}</td>
                    <td>
                        <button class="btn btn-primary" style="padding:4px 8px" onclick="approveWithdrawal(${w.id})">✓</button>
                        <button class="btn btn-secondary" style="padding:4px 8px" onclick="rejectWithdrawal(${w.id})">✗</button>
                    </td>
                </tr>
            `).join('') : '<tr><td colspan="7" class="text-center text-muted">Aucun retrait en attente</td></tr>';
        }

        async function approveWithdrawal(id) {
            await api('/withdrawals/approve', { method: 'POST', body: JSON.stringify({ withdrawal_id: id }) });
            loadWithdrawals();
        }

        async function rejectWithdrawal(id) {
            const reason = prompt('Raison du rejet:');
            if (reason) {
                await api('/withdrawals/reject', { method: 'POST', body: JSON.stringify({ withdrawal_id: id, reason }) });
                loadWithdrawals();
            }
        }

        // Settings
        async function loadSettings() {
            const { settings } = await api('/settings');
            document.getElementById('settingsFields').innerHTML = settings.map(s => `
                <div class="form-group">
                    <label class="form-label">${s.key}</label>
                    <input type="text" name="${s.key}" class="form-input" value="${s.value}">
                    <small class="text-muted">${s.description || ''}</small>
                </div>
            `).join('');
        }

        document.getElementById('settingsForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            for (const [key, value] of formData.entries()) {
                await api('/settings', { method: 'POST', body: JSON.stringify({ key, value }) });
            }
            alert('Paramètres sauvegardés !');
        });

        // Tasks
        async function loadTasks() {
            const { tasks } = await api('/tasks');
            document.getElementById('tasksTable').innerHTML = tasks.map(t => `
                <tr>
                    <td>${t.id}</td>
                    <td>${t.type}</td>
                    <td>${t.title}</td>
                    <td>${t.reward_amount} ${t.crypto_name}</td>
                    <td>${t.total_completions}</td>
                    <td><span class="badge badge-${t.is_active ? 'success' : 'error'}">${t.is_active ? 'Oui' : 'Non'}</span></td>
                    <td><button class="btn btn-secondary" style="padding:4px 8px" onclick="deleteTask(${t.id})">🗑</button></td>
                </tr>
            `).join('');
        }

        async function deleteTask(id) {
            if (confirm('Supprimer cette tâche ?')) {
                await api('/tasks/' + id, { method: 'DELETE' });
                loadTasks();
            }
        }

        // Suspicious
        async function loadSuspicious() {
            const { flags } = await api('/suspicious');
            document.getElementById('suspiciousTable').innerHTML = flags.length ? flags.map(f => `
                <tr>
                    <td>${f.username} (${f.email})</td>
                    <td>${f.flag_type}</td>
                    <td style="font-size:0.75rem">${JSON.stringify(f.details).substring(0, 50)}...</td>
                    <td>${f.created_at}</td>
                    <td><button class="btn btn-secondary" style="padding:4px 8px" onclick="resolveFlag(${f.id})">Résoudre</button></td>
                </tr>
            `).join('') : '<tr><td colspan="5" class="text-center text-muted">Aucun compte suspect</td></tr>';
        }

        async function resolveFlag(id) {
            const notes = prompt('Notes de résolution:');
            await api('/suspicious/resolve', { method: 'POST', body: JSON.stringify({ flag_id: id, notes }) });
            loadSuspicious();
        }

        // Init
        loadDashboard();
    </script>
</body>

</html>