<?php
/**
 * Contrôleur Admin - Adapté au nouveau schéma
 */

namespace Controllers;

use Core\Auth;
use Core\Database;
use Core\Router;
use Models\User;
use Models\Task;
use Models\Withdrawal;

class AdminController
{
    private Database $db;
    private User $user;
    private Task $task;
    private Withdrawal $withdrawal;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->user = new User();
        $this->task = new Task();
        $this->withdrawal = new Withdrawal();
    }

    /**
     * Dashboard admin avec statistiques
     */
    public function dashboard(): array
    {
        // Stats utilisateurs
        $userStats = $this->db->queryOne(
            "SELECT 
                COUNT(*) as total_users,
                SUM(CASE WHEN is_banned = 0 THEN 1 ELSE 0 END) as active_users,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as new_today,
                SUM(CASE WHEN last_login_date = CURDATE() THEN 1 ELSE 0 END) as active_today
             FROM users"
        );

        // Stats claims
        $claimStats = $this->db->queryOne(
            "SELECT 
                COUNT(*) as total_claims,
                SUM(amount) as total_distributed,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as claims_today,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN amount ELSE 0 END) as distributed_today
             FROM claims"
        );

        // Stats retraits
        $withdrawalStats = $this->db->queryOne(
            "SELECT 
                COUNT(*) as total_withdrawals,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'completed' THEN amount ELSE 0 END) as total_paid
             FROM withdrawals"
        );

        // Comptes suspects
        $suspiciousCount = $this->db->queryOne(
            "SELECT COUNT(DISTINCT user_id) as count FROM fraud_flags WHERE resolved = 0"
        );

        return [
            'success' => true,
            'stats' => [
                'users' => $userStats,
                'claims' => $claimStats,
                'withdrawals' => $withdrawalStats,
                'suspicious_count' => (int) $suspiciousCount['count']
            ]
        ];
    }

    /**
     * Liste des utilisateurs
     */
    public function users(): array
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = min((int) ($_GET['limit'] ?? 50), 100);
        $offset = ($page - 1) * $limit;
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';

        $where = "1=1";
        $params = [];

        if ($search) {
            $where .= " AND (u.email LIKE ? OR u.username LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if ($status === 'banned') {
            $where .= " AND u.is_banned = 1";
        } elseif ($status === 'active') {
            $where .= " AND u.is_banned = 0";
        }

        $users = $this->db->query(
            "SELECT u.id, u.email, u.username, u.is_banned, u.rank_id, u.xp, u.created_at, u.last_login_date,
                    r.name as rank_name,
                    (SELECT COUNT(*) FROM claims WHERE user_id = u.id) as claim_count,
                    (SELECT COUNT(*) FROM fraud_flags WHERE user_id = u.id AND resolved = 0) as flags
             FROM users u
             LEFT JOIN ranks r ON u.rank_id = r.id
             WHERE $where
             ORDER BY u.created_at DESC
             LIMIT $limit OFFSET $offset",
            $params
        );

        $total = $this->db->queryOne("SELECT COUNT(*) as count FROM users u WHERE $where", $params);

        return [
            'success' => true,
            'users' => $users,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => (int) $total['count']
            ]
        ];
    }

    /**
     * Bannir un utilisateur
     */
    public function banUser(): array
    {
        $data = Router::getJsonInput();
        $userId = (int) ($data['user_id'] ?? 0);
        $reason = $data['reason'] ?? 'Violation des règles';

        if (!$userId) {
            return ['success' => false, 'error' => 'ID utilisateur requis'];
        }

        $this->db->execute(
            "UPDATE users SET is_banned = 1, ban_reason = ? WHERE id = ?",
            [$reason, $userId]
        );

        Auth::logActivity($userId, 'banned_by_admin', ['reason' => $reason, 'admin_id' => Auth::id()]);

        return ['success' => true, 'message' => 'Utilisateur banni'];
    }

    /**
     * Débannir un utilisateur
     */
    public function unbanUser(): array
    {
        $data = Router::getJsonInput();
        $userId = (int) ($data['user_id'] ?? 0);

        if (!$userId) {
            return ['success' => false, 'error' => 'ID utilisateur requis'];
        }

        $this->db->execute(
            "UPDATE users SET is_banned = 0, ban_reason = NULL WHERE id = ?",
            [$userId]
        );

        Auth::logActivity($userId, 'unbanned_by_admin', ['admin_id' => Auth::id()]);

        return ['success' => true, 'message' => 'Utilisateur réactivé'];
    }

    /**
     * Retraits en attente
     */
    public function pendingWithdrawals(): array
    {
        return [
            'success' => true,
            'withdrawals' => $this->withdrawal->getPending()
        ];
    }

    /**
     * Approuver un retrait
     */
    public function approveWithdrawal(): array
    {
        $data = Router::getJsonInput();
        $withdrawalId = (int) ($data['withdrawal_id'] ?? 0);

        if (!$withdrawalId) {
            return ['success' => false, 'error' => 'ID retrait requis'];
        }

        return $this->withdrawal->approve($withdrawalId, Auth::id());
    }

    /**
     * Rejeter un retrait
     */
    public function rejectWithdrawal(): array
    {
        $data = Router::getJsonInput();
        $withdrawalId = (int) ($data['withdrawal_id'] ?? 0);
        $reason = $data['reason'] ?? 'Rejeté par l\'administrateur';

        if (!$withdrawalId) {
            return ['success' => false, 'error' => 'ID retrait requis'];
        }

        return $this->withdrawal->reject($withdrawalId, Auth::id(), $reason);
    }

    /**
     * Paramètres
     */
    public function settings(): array
    {
        $settings = $this->db->query("SELECT * FROM settings ORDER BY setting_key");
        return ['success' => true, 'settings' => $settings];
    }

    /**
     * Mettre à jour un paramètre
     */
    public function updateSetting(): array
    {
        $data = Router::getJsonInput();

        if (empty($data['key']) || !isset($data['value'])) {
            return ['success' => false, 'error' => 'Clé et valeur requises'];
        }

        $this->db->execute(
            "UPDATE settings SET setting_value = ? WHERE setting_key = ?",
            [$data['value'], $data['key']]
        );

        Auth::logActivity(Auth::id(), 'setting_updated', ['key' => $data['key']]);

        return ['success' => true, 'message' => 'Paramètre mis à jour'];
    }

    /**
     * Tâches
     */
    public function tasks(): array
    {
        return ['success' => true, 'tasks' => $this->task->getAll()];
    }

    /**
     * Créer une tâche
     */
    public function createTask(): array
    {
        $data = Router::getJsonInput();
        $id = $this->task->create($data);
        return ['success' => true, 'task_id' => $id];
    }

    /**
     * Mettre à jour une tâche
     */
    public function updateTask(string $id): array
    {
        $data = Router::getJsonInput();
        if ($this->task->update((int) $id, $data)) {
            return ['success' => true, 'message' => 'Tâche mise à jour'];
        }
        return ['success' => false, 'error' => 'Erreur'];
    }

    /**
     * Supprimer une tâche
     */
    public function deleteTask(string $id): array
    {
        if ($this->task->delete((int) $id)) {
            return ['success' => true, 'message' => 'Tâche supprimée'];
        }
        return ['success' => false, 'error' => 'Erreur'];
    }

    /**
     * Comptes suspects
     */
    public function suspiciousAccounts(): array
    {
        $flags = $this->db->query(
            "SELECT ff.*, u.username, u.email, u.is_banned
             FROM fraud_flags ff
             JOIN users u ON ff.user_id = u.id
             WHERE ff.resolved = 0
             ORDER BY ff.created_at DESC
             LIMIT 100"
        );

        return ['success' => true, 'flags' => $flags];
    }

    /**
     * Résoudre un flag
     */
    public function resolveFlag(): array
    {
        $data = Router::getJsonInput();
        $flagId = (int) ($data['flag_id'] ?? 0);

        if (!$flagId) {
            return ['success' => false, 'error' => 'ID flag requis'];
        }

        $this->db->execute(
            "UPDATE fraud_flags SET resolved = 1 WHERE id = ?",
            [$flagId]
        );

        return ['success' => true, 'message' => 'Flag résolu'];
    }

    /**
     * Cryptomonnaies
     */
    public function cryptos(): array
    {
        $cryptos = $this->db->query("SELECT * FROM cryptocurrencies ORDER BY id");
        return ['success' => true, 'cryptos' => $cryptos];
    }

    /**
     * Mettre à jour une crypto
     */
    public function updateCrypto(): array
    {
        $data = Router::getJsonInput();

        if (empty($data['id'])) {
            return ['success' => false, 'error' => 'ID requis'];
        }

        $fields = [];
        $values = [];

        $allowed = ['min_claim_amount', 'max_claim_amount', 'min_withdrawal', 'withdrawal_fee', 'is_active'];

        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }

        if (empty($fields)) {
            return ['success' => false, 'error' => 'Aucun champ à mettre à jour'];
        }

        $values[] = $data['id'];

        $this->db->execute(
            "UPDATE cryptocurrencies SET " . implode(', ', $fields) . " WHERE id = ?",
            $values
        );

        return ['success' => true, 'message' => 'Crypto mise à jour'];
    }
}
