<?php
/**
 * Point d'entrée API REST
 */

require_once __DIR__ . '/../config/config.php';

use Core\Router;
use Core\Auth;
use Controllers\AuthController;
use Controllers\FaucetController;
use Controllers\WalletController;
use Controllers\TaskController;
use Controllers\ReferralController;

// Démarrer la session
Auth::startSession();

// Créer le router
$router = new Router();

// Middleware global de rate limiting
$router->use([Router::class, 'rateLimitMiddleware']);

// ==================== ROUTES PUBLIQUES ====================

// Auth
$router->post('/auth/register', function () {
    return (new AuthController())->register();
});

$router->post('/auth/login', function () {
    return (new AuthController())->login();
});

$router->post('/auth/verify-email', function () {
    return (new AuthController())->verifyEmail();
});

// Cryptos disponibles (public)
$router->get('/faucet/cryptos', function () {
    return (new FaucetController())->cryptos();
});

// ==================== ROUTES AUTHENTIFIÉES ====================

// Auth
$router->post('/auth/logout', function () {
    Router::authMiddleware();
    return (new AuthController())->logout();
});

$router->get('/auth/profile', function () {
    Router::authMiddleware();
    return (new AuthController())->profile();
});

// Faucet
$router->get('/faucet/status', function () {
    Router::authMiddleware();
    return (new FaucetController())->status();
});

$router->post('/faucet/claim', function () {
    Router::authMiddleware();
    return (new FaucetController())->claim();
});

$router->get('/faucet/history', function () {
    Router::authMiddleware();
    return (new FaucetController())->history();
});

$router->get('/faucet/dashboard', function () {
    Router::authMiddleware();
    return (new FaucetController())->dashboard();
});

// Wallet
$router->get('/wallet/balances', function () {
    Router::authMiddleware();
    return (new WalletController())->balances();
});

$router->post('/wallet/set-address', function () {
    Router::authMiddleware();
    return (new WalletController())->setAddress();
});

$router->post('/wallet/withdraw', function () {
    Router::authMiddleware();
    return (new WalletController())->withdraw();
});

$router->get('/wallet/withdrawals', function () {
    Router::authMiddleware();
    return (new WalletController())->withdrawals();
});

$router->delete('/wallet/withdrawals/{id}', function ($id) {
    Router::authMiddleware();
    return (new WalletController())->cancelWithdrawal($id);
});

// Tasks
$router->get('/tasks', function () {
    Router::authMiddleware();
    return (new TaskController())->index();
});

$router->post('/tasks/{id}/complete', function ($id) {
    Router::authMiddleware();
    return (new TaskController())->complete($id);
});

$router->get('/tasks/history', function () {
    Router::authMiddleware();
    return (new TaskController())->history();
});

// Referrals
$router->get('/referrals/stats', function () {
    Router::authMiddleware();
    return (new ReferralController())->stats();
});

$router->get('/referrals/list', function () {
    Router::authMiddleware();
    return (new ReferralController())->list();
});

$router->get('/referrals/earnings', function () {
    Router::authMiddleware();
    return (new ReferralController())->earnings();
});

// Dispatch
$router->dispatch();
