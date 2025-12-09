<?php
/**
 * User Model - Adapté au nouveau schéma DB
 */

namespace Models;

use Core\Database;
use Core\Security;
use Core\Auth;

class User
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Crée un nouvel utilisateur
     */
    public function create(array $data): int
    {
        $referralCode = Security::generateReferralCode();
        $passwordHash = Auth::hashPassword($data['password']);
        $verificationToken = bin2hex(random_bytes(32));

        // Trouver le parrain si code fourni
        $referrerId = null;
        if (!empty($data['referral_code'])) {
            $referrer = $this->findByReferralCode($data['referral_code']);
            if ($referrer) {
                $referrerId = $referrer['id'];
            }
        }

        $this->db->execute(
            "INSERT INTO users (email, username, password_hash, referral_code, referred_by, verification_token) 
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['email'],
                $data['username'],
                $passwordHash,
                $referralCode,
                $referrerId,
                $verificationToken
            ]
        );

        $userId = $this->db->lastInsertId();

        // Créer les balances pour chaque crypto
        $cryptos = $this->db->query("SELECT id FROM cryptocurrencies WHERE is_active = 1");
        foreach ($cryptos as $crypto) {
            $this->db->execute(
                "INSERT INTO balances (user_id, crypto_id, amount) VALUES (?, ?, 0)",
                [$userId, $crypto['id']]
            );
        }

        // Créer les préférences utilisateur
        $this->db->execute(
            "INSERT INTO user_preferences (user_id) VALUES (?)",
            [$userId]
        );

        Auth::logActivity($userId, 'user_registered', ['email' => $data['email']]);

        return $userId;
    }

    /**
     * Trouve un utilisateur par email
     */
    public function findByEmail(string $email): ?array
    {
        return $this->db->queryOne(
            "SELECT u.*, r.name as rank_name, r.reward_multiplier, r.claim_cooldown_reduction, r.badge_color
             FROM users u
             LEFT JOIN ranks r ON u.rank_id = r.id
             WHERE u.email = ?",
            [$email]
        );
    }

    /**
     * Trouve un utilisateur par ID
     */
    public function findById(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT u.*, r.name as rank_name, r.reward_multiplier, r.claim_cooldown_reduction, 
                    r.referral_bonus_percent, r.badge_color
             FROM users u
             LEFT JOIN ranks r ON u.rank_id = r.id
             WHERE u.id = ?",
            [$id]
        );
    }

    /**
     * Trouve par code de parrainage
     */
    public function findByReferralCode(string $code): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM users WHERE referral_code = ?",
            [$code]
        );
    }

    /**
     * Vérifie l'email
     */
    public function verifyEmail(string $token): bool
    {
        $result = $this->db->execute(
            "UPDATE users SET email_verified = TRUE, verification_token = NULL 
             WHERE verification_token = ? AND email_verified = FALSE",
            [$token]
        );
        return $result > 0;
    }

    /**
     * Met à jour le dernier login
     */
    public function updateLastLogin(int $userId): void
    {
        $this->db->execute(
            "UPDATE users SET last_login_date = CURDATE() WHERE id = ?",
            [$userId]
        );
    }

    /**
     * Ajoute de l'XP et vérifie la progression de rang
     */
    public function addXP(int $userId, int $xp): array
    {
        // Récupérer l'XP actuel
        $user = $this->findById($userId);
        $newXP = $user['xp'] + $xp;

        // Mettre à jour l'XP
        $this->db->execute(
            "UPDATE users SET xp = ? WHERE id = ?",
            [$newXP, $userId]
        );

        // Vérifier si le rang doit être mis à jour
        $newRank = $this->db->queryOne(
            "SELECT id, name FROM ranks WHERE min_xp <= ? ORDER BY min_xp DESC LIMIT 1",
            [$newXP]
        );

        $rankUp = false;
        if ($newRank && $newRank['id'] > $user['rank_id']) {
            $this->db->execute(
                "UPDATE users SET rank_id = ? WHERE id = ?",
                [$newRank['id'], $userId]
            );
            $rankUp = true;

            Auth::logActivity($userId, 'rank_up', [
                'new_rank' => $newRank['name'],
                'xp' => $newXP
            ]);
        }

        return [
            'new_xp' => $newXP,
            'rank_up' => $rankUp,
            'new_rank' => $newRank['name'] ?? null
        ];
    }

    /**
     * Met à jour le streak
     */
    public function updateStreak(int $userId): array
    {
        $user = $this->findById($userId);
        $today = date('Y-m-d');
        $lastClaim = $user['last_login_date'];

        $currentStreak = $user['current_streak'];
        $longestStreak = $user['longest_streak'];

        if ($lastClaim === null) {
            $currentStreak = 1;
        } elseif ($lastClaim === date('Y-m-d', strtotime('-1 day'))) {
            $currentStreak++;
        } elseif ($lastClaim !== $today) {
            $currentStreak = 1;
        }

        if ($currentStreak > $longestStreak) {
            $longestStreak = $currentStreak;
        }

        $this->db->execute(
            "UPDATE users SET current_streak = ?, longest_streak = ?, last_login_date = CURDATE() WHERE id = ?",
            [$currentStreak, $longestStreak, $userId]
        );

        return [
            'current_streak' => $currentStreak,
            'longest_streak' => $longestStreak
        ];
    }

    /**
     * Récupère les filleuls d'un utilisateur
     */
    public function getReferrals(int $userId, int $limit = 20, int $offset = 0): array
    {
        return $this->db->query(
            "SELECT u.id, u.username, u.created_at, u.xp, r.name as rank_name,
                    (SELECT SUM(amount) FROM referral_earnings WHERE referrer_id = ? AND referred_id = u.id) as total_earned
             FROM users u
             LEFT JOIN ranks r ON u.rank_id = r.id
             WHERE u.referred_by = ?
             ORDER BY u.created_at DESC
             LIMIT ? OFFSET ?",
            [$userId, $userId, $limit, $offset]
        );
    }

    /**
     * Compte les utilisateurs par IP
     */
    public function countByIP(string $ip): int
    {
        $result = $this->db->queryOne(
            "SELECT COUNT(DISTINCT user_id) as count FROM device_fingerprints WHERE ip_address = ?",
            [$ip]
        );
        return (int) ($result['count'] ?? 0);
    }

    /**
     * Compte par fingerprint
     */
    public function countByFingerprint(string $fingerprint): int
    {
        $result = $this->db->queryOne(
            "SELECT COUNT(DISTINCT user_id) as count FROM device_fingerprints WHERE fingerprint_hash = ?",
            [$fingerprint]
        );
        return (int) ($result['count'] ?? 0);
    }

    /**
     * Met à jour le fingerprint
     */
    public function updateFingerprint(int $userId, string $fingerprint): void
    {
        $ip = Security::getClientIp();

        // Vérifier si existe déjà
        $existing = $this->db->queryOne(
            "SELECT id FROM device_fingerprints WHERE user_id = ? AND fingerprint_hash = ?",
            [$userId, $fingerprint]
        );

        if ($existing) {
            $this->db->execute(
                "UPDATE device_fingerprints SET last_seen = NOW(), ip_address = ? WHERE id = ?",
                [$ip, $existing['id']]
            );
        } else {
            $this->db->execute(
                "INSERT INTO device_fingerprints (user_id, fingerprint_hash, ip_address) VALUES (?, ?, ?)",
                [$userId, $fingerprint, $ip]
            );
        }
    }

    /**
     * Flag un compte suspect
     */
    public function flagSuspicious(int $userId, string $type, array $details = []): void
    {
        $this->db->execute(
            "INSERT INTO fraud_flags (user_id, flag_type, severity, details) VALUES (?, ?, 'medium', ?)",
            [$userId, $type, json_encode($details)]
        );

        Auth::logActivity($userId, 'suspicious_flag', ['type' => $type]);
    }
}
