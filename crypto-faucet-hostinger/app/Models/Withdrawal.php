<?php
/**
 * Withdrawal Model - Adapté au nouveau schéma DB
 */

namespace Models;

use Core\Database;
use Core\Security;
use Core\Auth;
use Services\FaucetPayAPI;

class Withdrawal
{
    private Database $db;
    private Wallet $wallet;
    private FaucetPayAPI $faucetPay;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->wallet = new Wallet();
        $this->faucetPay = new FaucetPayAPI();
    }

    /**
     * Crée une demande de retrait
     */
    public function create(int $userId, string $cryptoSymbol, float $amount): array
    {
        $crypto = $this->wallet->getCryptoBySymbol($cryptoSymbol);
        if (!$crypto) {
            return ['success' => false, 'error' => 'Crypto non disponible'];
        }

        // Vérifier le minimum
        if ($amount < (float) $crypto['min_withdrawal']) {
            return ['success' => false, 'error' => 'Montant inférieur au minimum: ' . $crypto['min_withdrawal'] . ' ' . $cryptoSymbol];
        }

        // Vérifier le solde
        $balance = $this->wallet->getBalanceBySymbol($userId, $cryptoSymbol);
        if ($balance < $amount) {
            return ['success' => false, 'error' => 'Solde insuffisant'];
        }

        // Récupérer l'adresse
        $address = $this->wallet->getWithdrawalAddress($userId, $crypto['id']);
        if (!$address) {
            return ['success' => false, 'error' => 'Aucune adresse de retrait configurée'];
        }

        // Valider l'adresse via FaucetPay
        if (!$this->faucetPay->checkAddress($address, $cryptoSymbol)) {
            return ['success' => false, 'error' => 'Adresse invalide ou non liée à FaucetPay'];
        }

        // Calculer les frais
        $fee = (float) $crypto['withdrawal_fee'];
        $netAmount = $amount - $fee;

        if ($netAmount <= 0) {
            return ['success' => false, 'error' => 'Montant insuffisant pour couvrir les frais'];
        }

        // Retirer du solde
        if (!$this->wallet->subtractFunds($userId, $crypto['id'], $amount)) {
            return ['success' => false, 'error' => 'Erreur lors du débit'];
        }

        $ip = Security::getClientIp();

        // Créer le retrait
        $this->db->execute(
            "INSERT INTO withdrawals (user_id, crypto_id, wallet_address, amount, fee, status, created_at)
             VALUES (?, ?, ?, ?, ?, 'pending', NOW())",
            [$userId, $crypto['id'], $address, $netAmount, $fee]
        );

        $withdrawalId = $this->db->lastInsertId();

        Auth::logActivity($userId, 'withdrawal_requested', [
            'withdrawal_id' => $withdrawalId,
            'amount' => $netAmount,
            'crypto' => $cryptoSymbol
        ]);

        // Essayer le paiement automatique
        $this->processAutoPayment($withdrawalId);

        return [
            'success' => true,
            'withdrawal_id' => $withdrawalId,
            'amount' => $netAmount,
            'fee' => $fee,
            'status' => 'pending'
        ];
    }

    /**
     * Traite le paiement automatique via FaucetPay
     */
    public function processAutoPayment(int $withdrawalId): bool
    {
        $withdrawal = $this->getById($withdrawalId);
        if (!$withdrawal || $withdrawal['status'] !== 'pending') {
            return false;
        }

        $crypto = $this->wallet->getCryptoById($withdrawal['crypto_id']);

        // Marquer comme en cours
        $this->db->execute(
            "UPDATE withdrawals SET status = 'processing' WHERE id = ?",
            [$withdrawalId]
        );

        // Envoyer via FaucetPay
        $result = $this->faucetPay->send(
            $withdrawal['wallet_address'],
            $withdrawal['amount'],
            $crypto['symbol']
        );

        if ($result['success']) {
            $this->db->execute(
                "UPDATE withdrawals SET status = 'completed', tx_hash = ?, processed_at = NOW() WHERE id = ?",
                [$result['payout_id'] ?? '', $withdrawalId]
            );

            Auth::logActivity($withdrawal['user_id'], 'withdrawal_completed', [
                'withdrawal_id' => $withdrawalId,
                'tx_hash' => $result['payout_id'] ?? ''
            ]);

            return true;
        } else {
            // Remettre en pending si échec
            $this->db->execute(
                "UPDATE withdrawals SET status = 'pending', rejection_reason = ? WHERE id = ?",
                [$result['error'] ?? 'Erreur FaucetPay', $withdrawalId]
            );

            return false;
        }
    }

    /**
     * Récupère un retrait par ID
     */
    public function getById(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT w.*, c.symbol, c.name as crypto_name, u.username, u.email
             FROM withdrawals w
             JOIN cryptocurrencies c ON w.crypto_id = c.id
             JOIN users u ON w.user_id = u.id
             WHERE w.id = ?",
            [$id]
        );
    }

    /**
     * Récupère les retraits d'un utilisateur
     */
    public function getByUser(int $userId, int $limit = 50): array
    {
        return $this->db->query(
            "SELECT w.*, c.symbol, c.name as crypto_name
             FROM withdrawals w
             JOIN cryptocurrencies c ON w.crypto_id = c.id
             WHERE w.user_id = ?
             ORDER BY w.created_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Récupère les retraits en attente (admin)
     */
    public function getPending(): array
    {
        return $this->db->query(
            "SELECT w.*, c.symbol, c.name as crypto_name, u.username, u.email
             FROM withdrawals w
             JOIN cryptocurrencies c ON w.crypto_id = c.id
             JOIN users u ON w.user_id = u.id
             WHERE w.status IN ('pending', 'processing')
             ORDER BY w.created_at ASC"
        );
    }

    /**
     * Approuve un retrait (admin)
     */
    public function approve(int $withdrawalId, int $adminId): array
    {
        $withdrawal = $this->getById($withdrawalId);
        if (!$withdrawal) {
            return ['success' => false, 'error' => 'Retrait non trouvé'];
        }

        if ($withdrawal['status'] !== 'pending') {
            return ['success' => false, 'error' => 'Retrait déjà traité'];
        }

        $success = $this->processAutoPayment($withdrawalId);

        if ($success) {
            Auth::logActivity($withdrawal['user_id'], 'withdrawal_approved_by_admin', [
                'withdrawal_id' => $withdrawalId,
                'admin_id' => $adminId
            ]);
            return ['success' => true, 'message' => 'Retrait approuvé et envoyé'];
        }

        return ['success' => false, 'error' => 'Échec de l\'envoi'];
    }

    /**
     * Rejette un retrait (admin)
     */
    public function reject(int $withdrawalId, int $adminId, string $reason = ''): array
    {
        $withdrawal = $this->getById($withdrawalId);
        if (!$withdrawal) {
            return ['success' => false, 'error' => 'Retrait non trouvé'];
        }

        if (!in_array($withdrawal['status'], ['pending', 'processing'])) {
            return ['success' => false, 'error' => 'Retrait déjà traité'];
        }

        // Rembourser le solde
        $this->db->execute(
            "UPDATE balances SET amount = amount + ? WHERE user_id = ? AND crypto_id = ?",
            [$withdrawal['amount'] + $withdrawal['fee'], $withdrawal['user_id'], $withdrawal['crypto_id']]
        );

        $this->db->execute(
            "UPDATE withdrawals SET status = 'rejected', rejection_reason = ?, processed_at = NOW() WHERE id = ?",
            [$reason, $withdrawalId]
        );

        Auth::logActivity($withdrawal['user_id'], 'withdrawal_rejected', [
            'withdrawal_id' => $withdrawalId,
            'admin_id' => $adminId,
            'reason' => $reason
        ]);

        return ['success' => true, 'message' => 'Retrait rejeté et remboursé'];
    }

    /**
     * Annule un retrait (utilisateur)
     */
    public function cancel(int $withdrawalId, int $userId): array
    {
        $withdrawal = $this->getById($withdrawalId);

        if (!$withdrawal || $withdrawal['user_id'] !== $userId) {
            return ['success' => false, 'error' => 'Retrait non trouvé'];
        }

        if ($withdrawal['status'] !== 'pending') {
            return ['success' => false, 'error' => 'Impossible d\'annuler ce retrait'];
        }

        // Rembourser
        $this->db->execute(
            "UPDATE balances SET amount = amount + ? WHERE user_id = ? AND crypto_id = ?",
            [$withdrawal['amount'] + $withdrawal['fee'], $userId, $withdrawal['crypto_id']]
        );

        $this->db->execute("DELETE FROM withdrawals WHERE id = ?", [$withdrawalId]);

        Auth::logActivity($userId, 'withdrawal_cancelled', ['withdrawal_id' => $withdrawalId]);

        return ['success' => true, 'message' => 'Retrait annulé'];
    }
}
