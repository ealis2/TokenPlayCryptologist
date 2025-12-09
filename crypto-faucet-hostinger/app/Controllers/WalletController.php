<?php
/**
 * Contrôleur Wallet - Gestion des portefeuilles et retraits
 */

namespace Controllers;

use Core\Auth;
use Core\Router;
use Models\Wallet;
use Models\Withdrawal;

class WalletController
{
    private Wallet $wallet;
    private Withdrawal $withdrawal;

    public function __construct()
    {
        $this->wallet = new Wallet();
        $this->withdrawal = new Withdrawal();
    }

    /**
     * Récupère tous les soldes
     */
    public function balances(): array
    {
        $userId = Auth::id();
        $wallets = $this->wallet->getByUser($userId);

        return [
            'success' => true,
            'wallets' => $wallets
        ];
    }

    /**
     * Définit l'adresse de retrait
     */
    public function setAddress(): array
    {
        $userId = Auth::id();
        $data = Router::getJsonInput();

        if (empty($data['crypto']) || empty($data['address'])) {
            return ['success' => false, 'error' => 'Crypto et adresse requis'];
        }

        $symbol = strtoupper($data['crypto']);
        $address = trim($data['address']);

        // Récupérer l'ID de la crypto
        $crypto = $this->wallet->getCryptoBySymbol($symbol);
        if (!$crypto) {
            return ['success' => false, 'error' => 'Crypto non disponible'];
        }

        // Validation basique de l'adresse (longueur min)
        if (strlen($address) < 20) {
            return ['success' => false, 'error' => 'Format d\'adresse invalide'];
        }

        if ($this->wallet->setWithdrawalAddress($userId, $crypto['id'], $address)) {
            Auth::logActivity($userId, 'wallet_address_changed', [
                'crypto' => $symbol,
                'address' => substr($address, 0, 10) . '...'
            ]);

            return ['success' => true, 'message' => 'Adresse mise à jour'];
        }

        return ['success' => false, 'error' => 'Erreur lors de la mise à jour'];
    }

    /**
     * Demande un retrait
     */
    public function withdraw(): array
    {
        $userId = Auth::id();
        $data = Router::getJsonInput();

        if (empty($data['crypto']) || empty($data['amount'])) {
            return ['success' => false, 'error' => 'Crypto et montant requis'];
        }

        $crypto = strtoupper($data['crypto']);
        $amount = (float) $data['amount'];

        if ($amount <= 0) {
            return ['success' => false, 'error' => 'Montant invalide'];
        }

        // Vérifier l'email vérifié
        $user = Auth::user();
        if (!$user['email_verified']) {
            return ['success' => false, 'error' => 'Veuillez vérifier votre email d\'abord'];
        }

        $result = $this->withdrawal->create($userId, $crypto, $amount);

        return $result;
    }

    /**
     * Historique des retraits
     */
    public function withdrawals(): array
    {
        $userId = Auth::id();
        $limit = min((int) ($_GET['limit'] ?? 50), 100);

        return [
            'success' => true,
            'withdrawals' => $this->withdrawal->getByUser($userId, $limit)
        ];
    }

    /**
     * Annule un retrait en attente
     */
    public function cancelWithdrawal(string $id): array
    {
        $userId = Auth::id();
        return $this->withdrawal->cancel((int) $id, $userId);
    }
}
