<?php
/**
 * Contrôleur Referrals - Parrainage
 */

namespace Controllers;

use Core\Auth;
use Core\Database;
use Models\User;

class ReferralController
{
    private User $user;
    private Database $db;

    public function __construct()
    {
        $this->user = new User();
        $this->db = Database::getInstance();
    }

    /**
     * Statistiques de parrainage
     */
    public function stats(): array
    {
        $userId = Auth::id();
        $user = Auth::user();

        // Compter les filleuls
        $referralCount = $this->db->queryOne(
            "SELECT COUNT(*) as count FROM users WHERE referred_by = ?",
            [$userId]
        );

        // Total des gains
        $earnings = $this->db->queryOne(
            "SELECT SUM(amount) as total FROM referral_earnings WHERE referrer_id = ?",
            [$userId]
        );

        return [
            'success' => true,
            'referral_code' => $user['referral_code'],
            'referral_link' => SITE_URL . '/?ref=' . $user['referral_code'],
            'total_referrals' => (int) ($referralCount['count'] ?? 0),
            'total_earnings' => (float) ($earnings['total'] ?? 0),
            'commission_rate' => (float) $this->getSetting('referral_percent') + (float) ($user['referral_bonus_percent'] ?? 0)
        ];
    }

    /**
     * Liste des filleuls
     */
    public function list(): array
    {
        $userId = Auth::id();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = min((int) ($_GET['limit'] ?? 20), 50);
        $offset = ($page - 1) * $limit;

        $referrals = $this->user->getReferrals($userId, $limit, $offset);

        // Compter le total
        $total = $this->db->queryOne(
            "SELECT COUNT(*) as count FROM users WHERE referred_by = ?",
            [$userId]
        );

        return [
            'success' => true,
            'referrals' => $referrals,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => (int) ($total['count'] ?? 0),
                'pages' => ceil(($total['count'] ?? 0) / $limit)
            ]
        ];
    }

    /**
     * Historique des commissions
     */
    public function earnings(): array
    {
        $userId = Auth::id();
        $limit = min((int) ($_GET['limit'] ?? 50), 100);

        $earnings = $this->db->query(
            "SELECT re.*, u.username as referral_username, c.name as crypto_name, c.icon_url
             FROM referral_earnings re
             JOIN users u ON re.referred_id = u.id
             JOIN cryptocurrencies c ON re.crypto_id = c.id
             WHERE re.referrer_id = ?
             ORDER BY re.created_at DESC
             LIMIT ?",
            [$userId, $limit]
        );

        return [
            'success' => true,
            'earnings' => $earnings
        ];
    }

    private function getSetting(string $key): string
    {
        $result = $this->db->queryOne("SELECT setting_value FROM settings WHERE setting_key = ?", [$key]);
        return $result ? $result['setting_value'] : '';
    }
}
