<?php
/**
 * Task Model - Adapté au nouveau schéma DB
 */

namespace Models;

use Core\Database;
use Core\Security;
use Core\Auth;

class Task
{
    private Database $db;
    private Wallet $wallet;
    private User $user;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->wallet = new Wallet();
        $this->user = new User();
    }

    /**
     * Récupère les tâches actives disponibles pour un utilisateur
     */
    public function getActive(int $userId): array
    {
        $tasks = $this->db->query(
            "SELECT t.*, c.symbol, c.name as crypto_name,
                    (SELECT COUNT(*) FROM task_completions tc 
                     WHERE tc.task_id = t.id AND tc.user_id = ? AND DATE(tc.completed_at) = CURDATE()) as completions_today
             FROM tasks t
             JOIN cryptocurrencies c ON t.crypto_id = c.id
             WHERE t.is_active = 1
             ORDER BY t.type, t.reward_amount DESC",
            [$userId]
        );

        // Filtrer les tâches dont la limite quotidienne est atteinte
        return array_filter($tasks, function ($task) {
            return $task['completions_today'] < $task['daily_limit'];
        });
    }

    /**
     * Récupère toutes les tâches (admin)
     */
    public function getAll(): array
    {
        return $this->db->query(
            "SELECT t.*, c.symbol, c.name as crypto_name,
                    (SELECT COUNT(*) FROM task_completions WHERE task_id = t.id) as total_completions
             FROM tasks t
             JOIN cryptocurrencies c ON t.crypto_id = c.id
             ORDER BY t.type, t.id"
        );
    }

    /**
     * Vérifie si l'utilisateur peut compléter cette tâche
     */
    public function canComplete(int $userId, int $taskId): array
    {
        $task = $this->getById($taskId);

        if (!$task || !$task['is_active']) {
            return ['can_complete' => false, 'error' => 'Tâche non disponible'];
        }

        // Vérifier la limite quotidienne
        $todayCompletions = $this->db->queryOne(
            "SELECT COUNT(*) as count FROM task_completions 
             WHERE user_id = ? AND task_id = ? AND DATE(completed_at) = CURDATE()",
            [$userId, $taskId]
        );

        if ($todayCompletions['count'] >= $task['daily_limit']) {
            return ['can_complete' => false, 'error' => 'Limite quotidienne atteinte'];
        }

        return ['can_complete' => true, 'task' => $task];
    }

    /**
     * Complète une tâche
     */
    public function complete(int $userId, int $taskId, string $ip): array
    {
        $check = $this->canComplete($userId, $taskId);
        if (!$check['can_complete']) {
            return ['success' => false, 'error' => $check['error']];
        }

        $task = $check['task'];

        // Ajouter au solde
        $newBalance = $this->db->execute(
            "UPDATE balances SET amount = amount + ? WHERE user_id = ? AND crypto_id = ?",
            [$task['reward_amount'], $userId, $task['crypto_id']]
        );

        // Enregistrer la complétion
        $this->db->execute(
            "INSERT INTO task_completions (user_id, task_id, reward_amount, xp_earned, completed_at) 
             VALUES (?, ?, ?, ?, NOW())",
            [$userId, $taskId, $task['reward_amount'], $task['xp_reward']]
        );

        // Ajouter l'XP
        $xpResult = $this->user->addXP($userId, $task['xp_reward']);

        // Commission de parrainage
        $this->processReferralCommission($userId, $task['crypto_id'], $task['reward_amount']);

        Auth::logActivity($userId, 'task_completed', [
            'task_id' => $taskId,
            'type' => $task['type'],
            'reward' => $task['reward_amount']
        ]);

        return [
            'success' => true,
            'reward' => $task['reward_amount'],
            'xp' => $xpResult,
            'crypto' => $task['symbol']
        ];
    }

    /**
     * Traite la commission de parrainage pour les tâches
     */
    private function processReferralCommission(int $userId, int $cryptoId, float $amount): void
    {
        $user = $this->user->findById($userId);

        if (!$user['referred_by']) {
            return;
        }

        $referrer = $this->user->findById($user['referred_by']);
        if (!$referrer || $referrer['is_banned']) {
            return;
        }

        // Commission à 50% de celle des claims normaux
        $basePercent = (float) $this->getSetting('referral_percent') * 0.5;
        $commission = $amount * ($basePercent / 100);

        if ($commission > 0) {
            $this->db->execute(
                "UPDATE balances SET amount = amount + ? WHERE user_id = ? AND crypto_id = ?",
                [$commission, $referrer['id'], $cryptoId]
            );

            $this->db->execute(
                "INSERT INTO referral_earnings (referrer_id, referred_id, crypto_id, source_type, source_id, amount)
                 VALUES (?, ?, ?, 'task', LAST_INSERT_ID(), ?)",
                [$referrer['id'], $userId, $cryptoId, $commission]
            );
        }
    }

    /**
     * Récupère une tâche par ID
     */
    public function getById(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT t.*, c.symbol, c.name as crypto_name
             FROM tasks t
             JOIN cryptocurrencies c ON t.crypto_id = c.id
             WHERE t.id = ?",
            [$id]
        );
    }

    /**
     * Historique des tâches d'un utilisateur
     */
    public function getHistory(int $userId, int $limit = 50): array
    {
        return $this->db->query(
            "SELECT tc.*, t.title, t.type, c.symbol, c.name as crypto_name
             FROM task_completions tc
             JOIN tasks t ON tc.task_id = t.id
             JOIN cryptocurrencies c ON t.crypto_id = c.id
             WHERE tc.user_id = ?
             ORDER BY tc.completed_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Crée une tâche (admin)
     */
    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO tasks (type, title, description, crypto_id, reward_amount, xp_reward, duration_seconds, daily_limit, url, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['type'],
                $data['title'],
                $data['description'] ?? '',
                $data['crypto_id'],
                $data['reward_amount'],
                $data['xp_reward'] ?? 5,
                $data['duration_seconds'] ?? 30,
                $data['daily_limit'] ?? 10,
                $data['url'] ?? null,
                $data['is_active'] ?? true
            ]
        );

        return $this->db->lastInsertId();
    }

    /**
     * Met à jour une tâche (admin)
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $values = [];

        $allowedFields = ['title', 'description', 'reward_amount', 'xp_reward', 'duration_seconds', 'daily_limit', 'url', 'is_active'];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;

        return $this->db->execute(
            "UPDATE tasks SET " . implode(', ', $fields) . " WHERE id = ?",
            $values
        ) > 0;
    }

    /**
     * Supprime une tâche (admin)
     */
    public function delete(int $id): bool
    {
        return $this->db->execute("DELETE FROM tasks WHERE id = ?", [$id]) > 0;
    }

    private function getSetting(string $key): string
    {
        $result = $this->db->queryOne("SELECT setting_value FROM settings WHERE setting_key = ?", [$key]);
        return $result['setting_value'] ?? '';
    }
}
