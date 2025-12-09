<?php
/**
 * Wallet/Balance Model - Adapté au nouveau schéma DB
 */

namespace Models;

use Core\Database;
use Core\Auth;

class Wallet
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Récupère tous les soldes d'un utilisateur
     */
    public function getByUser(int $userId): array
    {
        return $this->db->query(
            "SELECT b.*, c.symbol, c.name as crypto_name, c.icon_url, c.min_withdrawal, c.withdrawal_fee,
                    wa.address as withdrawal_address
             FROM balances b
             JOIN cryptocurrencies c ON b.crypto_id = c.id
             LEFT JOIN wallet_addresses wa ON wa.user_id = b.user_id AND wa.crypto_id = b.crypto_id AND wa.is_primary = 1
             WHERE b.user_id = ? AND c.is_active = 1
             ORDER BY c.id",
            [$userId]
        );
    }

    /**
     * Récupère le solde pour une crypto spécifique
     */
    public function getBalance(int $userId, int $cryptoId): float
    {
        $result = $this->db->queryOne(
            "SELECT amount FROM balances WHERE user_id = ? AND crypto_id = ?",
            [$userId, $cryptoId]
        );
        return (float) ($result['amount'] ?? 0);
    }

    /**
     * Récupère le solde par symbole
     */
    public function getBalanceBySymbol(int $userId, string $symbol): float
    {
        $result = $this->db->queryOne(
            "SELECT b.amount FROM balances b
             JOIN cryptocurrencies c ON b.crypto_id = c.id
             WHERE b.user_id = ? AND c.symbol = ?",
            [$userId, $symbol]
        );
        return (float) ($result['amount'] ?? 0);
    }

    /**
     * Ajoute des fonds au solde
     */
    public function addFunds(int $userId, int $cryptoId, float $amount): float
    {
        $this->db->execute(
            "UPDATE balances SET amount = amount + ? WHERE user_id = ? AND crypto_id = ?",
            [$amount, $userId, $cryptoId]
        );

        return $this->getBalance($userId, $cryptoId);
    }

    /**
     * Ajoute des fonds par symbole
     */
    public function addFundsBySymbol(int $userId, string $symbol, float $amount): float
    {
        $this->db->execute(
            "UPDATE balances b
             JOIN cryptocurrencies c ON b.crypto_id = c.id
             SET b.amount = b.amount + ?
             WHERE b.user_id = ? AND c.symbol = ?",
            [$amount, $userId, $symbol]
        );

        return $this->getBalanceBySymbol($userId, $symbol);
    }

    /**
     * Retire des fonds du solde
     */
    public function subtractFunds(int $userId, int $cryptoId, float $amount): bool
    {
        $currentBalance = $this->getBalance($userId, $cryptoId);

        if ($currentBalance < $amount) {
            return false;
        }

        $this->db->execute(
            "UPDATE balances SET amount = amount - ? WHERE user_id = ? AND crypto_id = ?",
            [$amount, $userId, $cryptoId]
        );

        return true;
    }

    /**
     * Définit l'adresse de retrait
     */
    public function setWithdrawalAddress(int $userId, int $cryptoId, string $address): bool
    {
        // Désactiver les anciennes adresses primaires
        $this->db->execute(
            "UPDATE wallet_addresses SET is_primary = 0 WHERE user_id = ? AND crypto_id = ?",
            [$userId, $cryptoId]
        );

        // Vérifier si l'adresse existe déjà
        $existing = $this->db->queryOne(
            "SELECT id FROM wallet_addresses WHERE user_id = ? AND crypto_id = ? AND address = ?",
            [$userId, $cryptoId, $address]
        );

        if ($existing) {
            $this->db->execute(
                "UPDATE wallet_addresses SET is_primary = 1 WHERE id = ?",
                [$existing['id']]
            );
        } else {
            $this->db->execute(
                "INSERT INTO wallet_addresses (user_id, crypto_id, address, is_primary) VALUES (?, ?, ?, 1)",
                [$userId, $cryptoId, $address]
            );
        }

        Auth::logActivity($userId, 'wallet_address_set', ['crypto_id' => $cryptoId]);

        return true;
    }

    /**
     * Définit l'adresse par symbole
     */
    public function setWithdrawalAddressBySymbol(int $userId, string $symbol, string $address): bool
    {
        $crypto = $this->getCryptoBySymbol($symbol);
        if (!$crypto)
            return false;

        return $this->setWithdrawalAddress($userId, $crypto['id'], $address);
    }

    /**
     * Récupère l'adresse de retrait
     */
    public function getWithdrawalAddress(int $userId, int $cryptoId): ?string
    {
        $result = $this->db->queryOne(
            "SELECT address FROM wallet_addresses WHERE user_id = ? AND crypto_id = ? AND is_primary = 1",
            [$userId, $cryptoId]
        );
        return $result['address'] ?? null;
    }

    /**
     * Récupère une crypto par symbole
     */
    public function getCryptoBySymbol(string $symbol): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM cryptocurrencies WHERE symbol = ? AND is_active = 1",
            [$symbol]
        );
    }

    /**
     * Récupère une crypto par ID
     */
    public function getCryptoById(int $id): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM cryptocurrencies WHERE id = ?",
            [$id]
        );
    }

    /**
     * Liste toutes les cryptos actives
     */
    public function getActiveCryptos(): array
    {
        return $this->db->query(
            "SELECT * FROM cryptocurrencies WHERE is_active = 1 ORDER BY id"
        );
    }
}
