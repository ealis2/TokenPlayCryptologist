<?php
/**
 * Contrôleur d'authentification - Adapté au nouveau schéma
 */

namespace Controllers;

use Core\Auth;
use Core\Security;
use Core\Router;
use Models\User;

class AuthController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    /**
     * Inscription
     */
    public function register(): array
    {
        $data = Router::getJsonInput();

        // Validation
        $errors = [];

        if (empty($data['email']) || !Security::validateEmail($data['email'])) {
            $errors[] = 'Email invalide';
        }

        if (empty($data['username']) || strlen($data['username']) < 3 || strlen($data['username']) > 50) {
            $errors[] = 'Nom d\'utilisateur invalide (3-50 caractères)';
        }

        if (empty($data['password']) || strlen($data['password']) < 8) {
            $errors[] = 'Mot de passe trop court (min 8 caractères)';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Vérifier si l'email existe déjà
        if ($this->user->findByEmail($data['email'])) {
            return ['success' => false, 'error' => 'Cet email est déjà utilisé'];
        }

        // Vérifier hCaptcha
        if (!empty($data['captcha'])) {
            if (!Security::verifyHCaptcha($data['captcha'])) {
                return ['success' => false, 'error' => 'Captcha invalide'];
            }
        }

        // Créer l'utilisateur
        try {
            $userId = $this->user->create([
                'email' => $data['email'],
                'username' => $data['username'],
                'password' => $data['password'],
                'referral_code' => $data['ref'] ?? null
            ]);

            return [
                'success' => true,
                'message' => 'Compte créé. Vérifiez votre email.',
                'user_id' => $userId
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'error' => 'Erreur lors de l\'inscription'];
        }
    }

    /**
     * Connexion
     */
    public function login(): array
    {
        $data = Router::getJsonInput();

        if (empty($data['email']) || empty($data['password'])) {
            return ['success' => false, 'error' => 'Email et mot de passe requis'];
        }

        $user = $this->user->findByEmail($data['email']);

        if (!$user || !Auth::verifyPassword($data['password'], $user['password_hash'])) {
            Auth::logActivity(null, 'login_failed', ['email' => $data['email']]);
            return ['success' => false, 'error' => 'Identifiants incorrects'];
        }

        if ($user['is_banned']) {
            return ['success' => false, 'error' => 'Compte banni: ' . ($user['ban_reason'] ?? 'Violation des règles')];
        }

        // Vérifier 2FA si activé
        if ($user['two_factor_enabled']) {
            if (empty($data['two_factor_code'])) {
                return ['success' => false, 'requires_2fa' => true, 'error' => 'Code 2FA requis'];
            }

            if (!Auth::verify2FA($user['two_factor_secret'], $data['two_factor_code'])) {
                return ['success' => false, 'error' => 'Code 2FA invalide'];
            }
        }

        // Connexion réussie
        Auth::login($user['id']);

        // Mettre à jour le fingerprint
        $fingerprint = Security::generateFingerprint();
        $this->user->updateFingerprint($user['id'], $fingerprint);

        // Vérifier les comportements suspects
        $ip = Security::getClientIp();
        $this->checkSuspiciousActivity($user['id'], $ip, $fingerprint);

        return [
            'success' => true,
            'message' => 'Connexion réussie',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'rank_name' => $user['rank_name'] ?? 'Bronze'
            ]
        ];
    }

    /**
     * Déconnexion
     */
    public function logout(): array
    {
        Auth::logout();
        return ['success' => true, 'message' => 'Déconnexion réussie'];
    }

    /**
     * Vérification email
     */
    public function verifyEmail(): array
    {
        $data = Router::getJsonInput();

        if (empty($data['token'])) {
            return ['success' => false, 'error' => 'Token requis'];
        }

        if ($this->user->verifyEmail($data['token'])) {
            return ['success' => true, 'message' => 'Email vérifié avec succès'];
        }

        return ['success' => false, 'error' => 'Token invalide ou expiré'];
    }

    /**
     * Profil utilisateur
     */
    public function profile(): array
    {
        $user = Auth::user();

        if (!$user) {
            return ['success' => false, 'error' => 'Non authentifié'];
        }

        return [
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'email_verified' => (bool) $user['email_verified'],
                'rank_name' => $user['rank_name'],
                'rank_color' => $user['badge_color'],
                'xp' => (int) $user['xp'],
                'referral_code' => $user['referral_code'],
                'current_streak' => (int) $user['current_streak'],
                'two_factor_enabled' => (bool) $user['two_factor_enabled'],
                'created_at' => $user['created_at']
            ]
        ];
    }

    /**
     * Vérifie les activités suspectes
     */
    private function checkSuspiciousActivity(int $userId, string $ip, string $fingerprint): void
    {
        $ipCount = $this->user->countByIP($ip);
        if ($ipCount > 3) {
            $this->user->flagSuspicious($userId, 'multi_account', [
                'ip' => $ip,
                'count' => $ipCount
            ]);
        }

        $fpCount = $this->user->countByFingerprint($fingerprint);
        if ($fpCount > 1) {
            $this->user->flagSuspicious($userId, 'multi_account', [
                'fingerprint' => $fingerprint,
                'count' => $fpCount
            ]);
        }
    }
}
