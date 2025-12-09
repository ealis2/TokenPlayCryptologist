<?php
/**
 * Classe de connexion à la base de données (Singleton)
 */

namespace Core;

class Database
{
    private static ?Database $instance = null;
    private \PDO $pdo;

    private function __construct()
    {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        try {
            $this->pdo = new \PDO($dsn, DB_USER, DB_PASS, DB_OPTIONS);
        } catch (\PDOException $e) {
            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                throw new \Exception("Erreur de connexion: " . $e->getMessage());
            }
            throw new \Exception("Erreur de connexion à la base de données");
        }
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): \PDO
    {
        return $this->pdo;
    }

    /**
     * Exécute une requête préparée et retourne les résultats
     */
    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Exécute une requête préparée et retourne un seul résultat
     */
    public function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Exécute une requête et retourne le nombre de lignes affectées
     */
    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Retourne le dernier ID inséré
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * Transaction : début
     */
    public function beginTransaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    /**
     * Transaction : commit
     */
    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    /**
     * Transaction : rollback
     */
    public function rollback(): bool
    {
        return $this->pdo->rollBack();
    }

    // Empêcher le clonage
    private function __clone()
    {
    }
}
