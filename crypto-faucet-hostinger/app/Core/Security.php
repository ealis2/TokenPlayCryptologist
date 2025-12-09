<?php
/**
 * Classe de sécurité - CSRF, XSS, validation
 */

namespace Core;

class Security
{
    /**
     * Génère un token CSRF
     */
    public static function generateCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $token = bin2hex(random_bytes(32));
        $_SESSION[CSRF_TOKEN_NAME] = $token;
        $_SESSION[CSRF_TOKEN_NAME . '_time'] = time();

        return $token;
    }

    /**
     * Vérifie un token CSRF
     */
    public static function verifyCsrfToken(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
            return false;
        }

        // Token expire après 1 heure
        $tokenTime = $_SESSION[CSRF_TOKEN_NAME . '_time'] ?? 0;
        if (time() - $tokenTime > 3600) {
            unset($_SESSION[CSRF_TOKEN_NAME]);
            return false;
        }

        return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }

    /**
     * Nettoie une chaîne contre XSS
     */
    public static function sanitize(string $input): string
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Valide un email
     */
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Valide une adresse crypto (format basique)
     */
    public static function validateCryptoAddress(string $address, string $crypto): bool
    {
        $patterns = [
            'BTC' => '/^(1|3|bc1)[a-zA-HJ-NP-Z0-9]{25,62}$/',
            'ETH' => '/^0x[a-fA-F0-9]{40}$/',
            'LTC' => '/^(L|M|ltc1)[a-zA-HJ-NP-Z0-9]{25,62}$/',
            'DOGE' => '/^D[5-9A-HJ-NP-U][1-9A-HJ-NP-Za-km-z]{32}$/',
        ];

        if (!isset($patterns[$crypto])) {
            return strlen($address) >= 26 && strlen($address) <= 128;
        }

        return preg_match($patterns[$crypto], $address) === 1;
    }

    /**
     * Génère un code de parrainage unique
     */
    public static function generateReferralCode(): string
    {
        return strtoupper(substr(bin2hex(random_bytes(8)), 0, 12));
    }

    /**
     * Génère un token de vérification email
     */
    public static function generateVerificationToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Obtient l'IP réelle de l'utilisateur
     */
    public static function getClientIp(): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP', // Cloudflare
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR'
        ];

        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ips = explode(',', $_SERVER[$header]);
                $ip = trim($ips[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    /**
     * Génère un fingerprint simple du navigateur
     */
    public static function generateFingerprint(): string
    {
        $data = [
            $_SERVER['HTTP_USER_AGENT'] ?? '',
            $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '',
            $_SERVER['HTTP_ACCEPT_ENCODING'] ?? '',
        ];

        return hash('sha256', implode('|', $data));
    }

    /**
     * Vérifie hCaptcha
     */
    public static function verifyHCaptcha(string $response): bool
    {
        if (empty($response)) {
            return false;
        }

        $data = [
            'secret' => HCAPTCHA_SECRET_KEY,
            'response' => $response,
            'remoteip' => self::getClientIp()
        ];

        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            ]
        ];

        $context = stream_context_create($options);
        $result = @file_get_contents('https://hcaptcha.com/siteverify', false, $context);

        if ($result === false) {
            return false;
        }

        $json = json_decode($result, true);
        return isset($json['success']) && $json['success'] === true;
    }

    /**
     * Rate limiting simple basé sur IP
     */
    public static function checkRateLimit(string $action = 'default'): bool
    {
        $ip = self::getClientIp();
        $key = "rate_limit_{$action}_{$ip}";

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $now = time();
        $window = RATE_LIMIT_WINDOW;
        $maxRequests = RATE_LIMIT_REQUESTS;

        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 1, 'start' => $now];
            return true;
        }

        $data = $_SESSION[$key];

        // Nouvelle fenêtre
        if ($now - $data['start'] > $window) {
            $_SESSION[$key] = ['count' => 1, 'start' => $now];
            return true;
        }

        // Vérifier limite
        if ($data['count'] >= $maxRequests) {
            return false;
        }

        $_SESSION[$key]['count']++;
        return true;
    }
}
