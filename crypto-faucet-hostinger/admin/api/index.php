<?php
/**
 * Admin API Routes
 */

require_once __DIR__ . '/../../config/config.php';

use Core\Router;
use Core\Auth;
use Controllers\AdminController;

// Démarrer la session
Auth::startSession();

// Créer le router
$router = new Router();

// Middleware global
$router->use([Router::class, 'rateLimitMiddleware']);
$router->use([Router::class, 'authMiddleware']);
$router->use([Router::class, 'adminMiddleware']);

// ==================== DASHBOARD ====================

$router->get('/dashboard', function () {
    return (new AdminController())->dashboard();
});

// ==================== USERS ====================

$router->get('/users', function () {
    return (new AdminController())->users();
});

$router->get('/users/{id}', function ($id) {
    return (new AdminController())->userDetails($id);
});

$router->post('/users/ban', function () {
    return (new AdminController())->banUser();
});

$router->post('/users/unban', function () {
    return (new AdminController())->unbanUser();
});

// ==================== WITHDRAWALS ====================

$router->get('/withdrawals/pending', function () {
    return (new AdminController())->pendingWithdrawals();
});

$router->post('/withdrawals/approve', function () {
    return (new AdminController())->approveWithdrawal();
});

$router->post('/withdrawals/reject', function () {
    return (new AdminController())->rejectWithdrawal();
});

// ==================== SETTINGS ====================

$router->get('/settings', function () {
    return (new AdminController())->settings();
});

$router->post('/settings', function () {
    return (new AdminController())->updateSetting();
});

// ==================== TASKS ====================

$router->get('/tasks', function () {
    return (new AdminController())->tasks();
});

$router->post('/tasks', function () {
    return (new AdminController())->createTask();
});

$router->put('/tasks/{id}', function ($id) {
    return (new AdminController())->updateTask($id);
});

$router->delete('/tasks/{id}', function ($id) {
    return (new AdminController())->deleteTask($id);
});

// ==================== SUSPICIOUS ====================

$router->get('/suspicious', function () {
    return (new AdminController())->suspiciousAccounts();
});

$router->post('/suspicious/resolve', function () {
    return (new AdminController())->resolveFlag();
});

// ==================== CRYPTOS ====================

$router->get('/cryptos', function () {
    return (new AdminController())->cryptos();
});

$router->post('/cryptos', function () {
    return (new AdminController())->updateCrypto();
});

// Dispatch
$router->dispatch();
