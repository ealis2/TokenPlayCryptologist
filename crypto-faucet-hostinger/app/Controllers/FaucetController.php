<?php
/**
 * Contrôleur Faucet - Adapté au nouveau schéma
 */

namespace Controllers;

use Core\Auth;
use Core\Security;
use Core\Router;
use Core\Database;
use Models\Faucet;
use Models\Wallet;
use Models\User;

class FaucetController
{
    private Faucet $faucet;
    private Wallet $wallet;
    private User $user;
    private Database $db;

    public function __construct()
    {
        $this->faucet = new Faucet();
        $this->wallet = new Wallet();
        $this->user = new User();
        $this->db = Database::getInstance();
    }

    /**
     * Statut du faucet pour l'utilisateur
     */
    public function status(): array
    {
        $userId = Auth::id();
        $crypto = $_GET['crypto'] ?? 'BTC';

        $canClaim = $this->faucet->canClaim($userId, $crypto);
        $wallets = $this->wallet->getByUser($userId);
        $user = Auth::user();

        // Calculer la récompense estimée
        $estimatedReward = $this->faucet->calculateReward($userId, $crypto);

        return [
            'success' => true,
            'can_claim' => $canClaim['can_claim'],
            'remaining_seconds' => $canClaim['remaining_seconds'] ?? 0,
            'next_claim_at' => $canClaim['next_claim_at'] ?? null,
            'estimated_reward' => [
                'min' => $estimatedReward['base_amount'] * 0.8,
                'max' => $estimatedReward['base_amount'] * 1.2,
                'bonuses' => [
                    'rank' => $estimatedReward['rank_bonus'],
                    'streak' => $estimatedReward['streak_bonus'],
                    'multiplier' => $estimatedReward['multiplier']
                ]
            ],
            'streak' => [
                'current' => (int) $user['current_streak'],
                'longest' => (int) $user['longest_streak']
            ],
            'wallets' => $wallets
        ];
    }

    /**
     * Effectuer un claim
     */
    public function claim(): array
    {
        $userId = Auth::id();
        $data = Router::getJsonInput();

        $crypto = $data['crypto'] ?? 'BTC';

        // Vérifier le captcha
        if (empty($data['captcha'])) {
            return ['success' => false, 'error' => 'Captcha requis'];
        }

        if (!Security::verifyHCaptcha($data['captcha'])) {
            return ['success' => false, 'error' => 'Captcha invalide'];
        }

        // Effectuer le claim
        $ip = Security::getClientIp();
        $result = $this->faucet->claim($userId, $crypto, $ip);

        if ($result['success']) {
            $newStatus = $this->status();

            return [
                'success' => true,
                'reward' => $result['reward'],
                'new_balance' => $result['new_balance'],
                'next_claim_at' => $newStatus['next_claim_at'],
                'remaining_seconds' => $newStatus['remaining_seconds']
            ];
        }

        return $result;
    }

    /**
     * Historique des claims
     */
    public function history(): array
    {
        $userId = Auth::id();
        $limit = min((int) ($_GET['limit'] ?? 50), 100);

        return [
            'success' => true,
            'claims' => $this->faucet->getHistory($userId, $limit)
        ];
    }

    /**
     * Dashboard complet
     */
    public function dashboard(): array
    {
        $userId = Auth::id();
        $user = Auth::user();

        $wallets = $this->wallet->getByUser($userId);
        $referrals = $this->user->getReferrals($userId, 10, 0);

        // Stats des 7 derniers jours
        $weeklyStats = $this->getWeeklyStats($userId);

        return [
            'success' => true,
            'user' => [
                'username' => $user['username'],
                'rank_name' => $user['rank_name'],
                'rank_color' => $user['badge_color'],
                'xp' => (int) $user['xp'],
                'reward_multiplier' => (float) $user['reward_multiplier'],
                'cooldown_reduction' => (int) $user['claim_cooldown_reduction'],
                'current_streak' => (int) $user['current_streak'],
                'longest_streak' => (int) $user['longest_streak']
            ],
            'wallets' => $wallets,
            'referrals' => [
                'code' => $user['referral_code'],
                'link' => SITE_URL . '/?ref=' . $user['referral_code'],
                'recent' => $referrals
            ],
            'weekly_stats' => $weeklyStats
        ];
    }

    /**
     * Statistiques hebdomadaires
     */
    private function getWeeklyStats(int $userId): array
    {
        return $this->db->query(
            "SELECT DATE(cl.created_at) as date, 
                    COUNT(*) as claims_count, 
                    SUM(cl.amount) as total_earned,
                    c.symbol
             FROM claims cl
             JOIN cryptocurrencies c ON cl.crypto_id = c.id
             WHERE cl.user_id = ? AND cl.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
             GROUP BY DATE(cl.created_at), c.symbol
             ORDER BY date ASC",
            [$userId]
        );
    }

    /**
     * Cryptomonnaies disponibles
     */
    public function cryptos(): array
    {
        return [
            'success' => true,
            'cryptos' => $this->wallet->getActiveCryptos()
        ];
    }
}
