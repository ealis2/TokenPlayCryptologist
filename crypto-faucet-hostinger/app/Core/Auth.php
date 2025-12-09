<?php
/**
 * Auth Core - Adapté au nouveau schéma DB
 */

namespace Core;

class Auth
{
    private static ?array $user = null;

    /**
     * Démarre la session de manière sécurisée
     */
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', 1);
            ini_set('session.use_strict_mode', 1);
            ini_set('session.cookie_samesite', 'Strict');

            session_start();
        }
    }

    /**
     * Connecte un utilisateur
     */
    public static function login(int $userId): void
    {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $userId;
        $_SESSION['logged_in_at'] = time();
        $_SESSION['ip'] = Security::getClientIp();
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

        // Mettre à jour le dernier login
        $db = Database::getInstance();
        $db->execute(
            "UPDATE users SET last_login_date = CURDATE() WHERE id = ?",
            [$userId]
        );

        self::logActivity($userId, 'login');
    }

    /**
     * Déconnecte l'utilisateur
     */
    public static function logout(): void
    {
        if (isset($_SESSION['user_id'])) {
            self::logActivity($_SESSION['user_id'], 'logout');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        self::$user = null;
    }

    /**
     * Vérifie si l'utilisateur est connecté
     */
    public static function check(): bool
    {
        if (!isset($_SESSION['user_id'])) {
            return false;
        }

        // Vérifier la validité de la session
        if (isset($_SESSION['ip']) && $_SESSION['ip'] !== Security::getClientIp()) {
            self::logout();
            return false;
        }

        // Expiration après 24h
        if (isset($_SESSION['logged_in_at']) && (time() - $_SESSION['logged_in_at']) > 86400) {
            self::logout();
            return false;
        }

        return true;
    }

    /**
     * Récupère l'ID de l'utilisateur connecté
     */
    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Récupère l'utilisateur connecté
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        if (self::$user === null) {
            $db = Database::getInstance();
            self::$user = $db->queryOne(
                "SELECT u.*, r.name as rank_name, r.reward_multiplier, r.claim_cooldown_reduction,
                        r.referral_bonus_percent, r.badge_color
                 FROM users u
                 LEFT JOIN ranks r ON u.rank_id = r.id
                 WHERE u.id = ?",
                [$_SESSION['user_id']]
            );
        }

        return self::$user;
    }

    /**
     * Vérifie si l'utilisateur est admin
     */
    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user && isset($user['is_admin']) && $user['is_admin'];
    }

    /**
     * Hash un mot de passe
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Vérifie un mot de passe
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Vérifie un code 2FA
     */
    public static function verify2FA(string $secret, string $code): bool
    {
        // Implémentation TOTP basique
        $timeSlice = floor(time() / 30);

        for ($i = -1; $i <= 1; $i++) {
            $calculatedCode = self::getOTPCode($secret, $timeSlice + $i);
            if ($calculatedCode === $code) {
                return true;
            }
        }

        return false;
    }

    /**
     * Génère un code OTP
     */
    private static function getOTPCode(string $secret, int $timeSlice): string
    {
        $secretKey = base64_decode($secret);
        $time = pack('N*', 0, $timeSlice);
        $hash = hash_hmac('sha1', $time, $secretKey, true);
        $offset = ord(substr($hash, -1)) & 0x0F;
        $code = (
            ((ord($hash[$offset]) & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8) |
            (ord($hash[$offset + 3]) & 0xFF)
        ) % 1000000;

        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Log une activité
     */
    public static function logActivity(?int $userId, string $action, array $details = []): void
    {
        $db = Database::getInstance();

        $db->execute(
            "INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent, severity) 
             VALUES (?, ?, ?, ?, ?, 'info')",
            [
                $userId,
                $action,
                json_encode($details),
                Security::getClientIp(),
                $_SERVER['HTTP_USER_AGENT'] ?? ''
            ]
        );
    }
}
