<?php
/**
 * Configuration principale du site
 */

// Mode de développement (false en production)
define('DEBUG_MODE', false);

// Informations du site
define('SITE_NAME', 'Cryptologist TokenPlay');
define('SITE_URL', 'https://cryptologist-tokenplay.com');
define('SITE_TIMEZONE', 'Europe/Paris');

// Configuration de session
define('SESSION_NAME', 'cf_session');
define('SESSION_LIFETIME', 86400); // 24 heures

// Sécurité
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_OPTIONS', ['cost' => 12]);

// hCaptcha
define('HCAPTCHA_SITE_KEY', 'votre_site_key');
define('HCAPTCHA_SECRET_KEY', 'votre_secret_key');

// FaucetPay API (pour retraits automatiques)
define('FAUCETPAY_API_KEY', 'votre_api_key');
define('FAUCETPAY_API_URL', 'https://faucetpay.io/api/v1/');

// Rate limiting
define('RATE_LIMIT_REQUESTS', 60);
define('RATE_LIMIT_WINDOW', 60); // secondes

// Chemins
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('VIEWS_PATH', APP_PATH . '/Views');

// Timezone
date_default_timezone_set(SITE_TIMEZONE);

// Charger la configuration de base de données
require_once CONFIG_PATH . '/database.php';

// Autoloader amélioré pour les namespaces
spl_autoload_register(function ($class) {
    // Map des namespaces vers les dossiers
    $prefixes = [
        'Core\\' => APP_PATH . '/Core/',
        'Models\\' => APP_PATH . '/Models/',
        'Controllers\\' => APP_PATH . '/Controllers/',
        'Services\\' => APP_PATH . '/Services/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) === 0) {
            $relativeClass = substr($class, $len);
            $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
            if (file_exists($file)) {
                require_once $file;
                return true;
            }
        }
    }

    return false;
});

// Gestion des erreurs
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
