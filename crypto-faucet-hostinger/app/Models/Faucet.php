<?php
/**
 * Faucet Model - Adapté au nouveau schéma DB
 */

namespace Models;

use Core\Database;
use Core\Security;
use Core\Auth;

class Faucet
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
     * Vérifie si l'utilisateur peut claim
     */
    public function canClaim(int $userId, string $cryptoSymbol = 'BTC'): array
    {
        $user = $this->user->findById($userId);

        if (!$user) {
            return ['can_claim' => false, 'error' => 'Utilisateur non trouvé'];
        }

        if ($user['is_banned']) {
            return ['can_claim' => false, 'error' => 'Compte banni'];
        }

        // Récupérer le cooldown configuré
        $cooldownMinutes = (int) $this->getSetting('claim_cooldown_minutes');
        $cooldownReduction = (int) $user['claim_cooldown_reduction'];
        $effectiveCooldown = max(1, $cooldownMinutes - $cooldownReduction);

        // Vérifier le dernier claim
        if ($user['last_claim_at']) {
            $lastClaim = strtotime($user['last_claim_at']);
            $nextClaim = $lastClaim + ($effectiveCooldown * 60);
            $now = time();

            if ($now < $nextClaim) {
                return [
                    'can_claim' => false,
                    'remaining_seconds' => $nextClaim - $now,
                    'next_claim_at' => date('Y-m-d H:i:s', $nextClaim)
                ];
            }
        }

        // Vérifier les limites journalières
        $maxDaily = (int) $this->getSetting('max_daily_claims');
        $todayClaims = $this->getDailyClaimCount($userId);

        if ($todayClaims >= $maxDaily) {
            return ['can_claim' => false, 'error' => 'Limite journalière atteinte'];
        }

        return ['can_claim' => true];
    }

    /**
     * Effectue un claim
     */
    public function claim(int $userId, string $cryptoSymbol, string $ip): array
    {
        $canClaim = $this->canClaim($userId, $cryptoSymbol);
        if (!$canClaim['can_claim']) {
            return ['success' => false, 'error' => $canClaim['error'] ?? 'Claim non disponible'];
        }

        $crypto = $this->wallet->getCryptoBySymbol($cryptoSymbol);
        if (!$crypto) {
            return ['success' => false, 'error' => 'Crypto non disponible'];
        }

        // Vérifier limite par IP
        $maxPerIP = (int) $this->getSetting('max_claims_per_ip_daily');
        $ipClaims = $this->getDailyClaimCountByIP($ip);
        if ($ipClaims >= $maxPerIP) {
            return ['success' => false, 'error' => 'Limite IP atteinte'];
        }

        // Calculer la récompense
        $reward = $this->calculateReward($userId, $cryptoSymbol);

        // Ajouter au solde
        $newBalance = $this->wallet->addFundsBySymbol($userId, $cryptoSymbol, $reward['final_amount']);

        // Enregistrer le claim
        $this->db->execute(
            "INSERT INTO claims (user_id, crypto_id, amount, multiplier, xp_earned, ip_address, user_agent) 
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $userId,
                $crypto['id'],
                $reward['final_amount'],
                $reward['multiplier'],
                $reward['xp'],
                $ip,
                $_SERVER['HTTP_USER_AGENT'] ?? ''
            ]
        );

        // Mettre à jour les stats utilisateur
        $this->db->execute(
            "UPDATE users SET last_claim_at = NOW(), total_claims = total_claims + 1 WHERE id = ?",
            [$userId]
        );

        // Ajouter l'XP
        $xpResult = $this->user->addXP($userId, $reward['xp']);

        // Mettre à jour le streak
        $streakResult = $this->user->updateStreak($userId);

        // Traiter la commission de parrainage
        $this->processReferralCommission($userId, $crypto['id'], $reward['final_amount']);

        Auth::logActivity($userId, 'claim', [
            'crypto' => $cryptoSymbol,
            'amount' => $reward['final_amount']
        ]);

        return [
            'success' => true,
            'reward' => $reward,
            'new_balance' => $newBalance,
            'xp' => $xpResult,
            'streak' => $streakResult
        ];
    }

    /**
     * Calcule la récompense
     */
    public function calculateReward(int $userId, string $cryptoSymbol): array
    {
        $crypto = $this->wallet->getCryptoBySymbol($cryptoSymbol);
        $user = $this->user->findById($userId);

        $minClaim = (float) $crypto['min_claim_amount'];
        $maxClaim = (float) $crypto['max_claim_amount'];

        // Montant de base aléatoire
        $baseAmount = $minClaim + (mt_rand() / mt_getrandmax()) * ($maxClaim - $minClaim);

        // Multiplicateur de rang
        $rankMultiplier = (float) ($user['reward_multiplier'] ?? 1.00);

        // Bonus de streak (max 7 jours × streak_bonus_percent)
        $streakBonusPercent = (float) $this->getSetting('streak_bonus_percent');
        $streakDays = min(7, $user['current_streak']);
        $streakMultiplier = 1 + ($streakDays * $streakBonusPercent / 100);

        // Multiplicateur total
        $totalMultiplier = $rankMultiplier * $streakMultiplier;

        // Montant final
        $finalAmount = $baseAmount * $totalMultiplier;

        // XP à gagner
        $xpPerClaim = (int) $this->getSetting('xp_per_claim');

        return [
            'base_amount' => $baseAmount,
            'rank_bonus' => $rankMultiplier - 1,
            'streak_bonus' => $streakMultiplier - 1,
            'multiplier' => $totalMultiplier,
            'final_amount' => $finalAmount,
            'xp' => $xpPerClaim
        ];
    }

    /**
     * Traite la commission de parrainage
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

        // Commission de base + bonus du rang du parrain
        $basePercent = (float) $this->getSetting('referral_percent');
        $rankBonus = (float) ($referrer['referral_bonus_percent'] ?? 0);
        $totalPercent = $basePercent + $rankBonus;

        $commission = $amount * ($totalPercent / 100);

        if ($commission > 0) {
            // Ajouter au solde du parrain
            $this->db->execute(
                "UPDATE balances SET amount = amount + ? WHERE user_id = ? AND crypto_id = ?",
                [$commission, $referrer['id'], $cryptoId]
            );

            // Enregistrer le gain
            $this->db->execute(
                "INSERT INTO referral_earnings (referrer_id, referred_id, crypto_id, source_type, source_id, amount)
                 VALUES (?, ?, ?, 'claim', LAST_INSERT_ID(), ?)",
                [$referrer['id'], $userId, $cryptoId, $commission]
            );
        }
    }

    /**
     * Compte les claims du jour pour un utilisateur
     */
    public function getDailyClaimCount(int $userId): int
    {
        $result = $this->db->queryOne(
            "SELECT COUNT(*) as count FROM claims WHERE user_id = ? AND DATE(created_at) = CURDATE()",
            [$userId]
        );
        return (int) $result['count'];
    }

    /**
     * Compte les claims du jour par IP
     */
    public function getDailyClaimCountByIP(string $ip): int
    {
        $result = $this->db->queryOne(
            "SELECT COUNT(*) as count FROM claims WHERE ip_address = ? AND DATE(created_at) = CURDATE()",
            [$ip]
        );
        return (int) $result['count'];
    }

    /**
     * Récupère l'historique des claims
     */
    public function getHistory(int $userId, int $limit = 50): array
    {
        return $this->db->query(
            "SELECT cl.*, c.symbol, c.name as crypto_name
             FROM claims cl
             JOIN cryptocurrencies c ON cl.crypto_id = c.id
             WHERE cl.user_id = ?
             ORDER BY cl.created_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Récupère un paramètre
     */
    private function getSetting(string $key): string
    {
        $result = $this->db->queryOne(
            "SELECT setting_value FROM settings WHERE setting_key = ?",
            [$key]
        );
        return $result['setting_value'] ?? '';
    }
}
