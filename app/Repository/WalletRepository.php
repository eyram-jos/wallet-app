<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Wallet.php';

class WalletRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll(): array {
        $stmt = $this->db->query("SELECT * FROM wallets ORDER BY created_at DESC");
        $rows = $stmt->fetchAll();
        return array_map(fn($row) => Wallet::fromArray($row), $rows);
    }

    public function findById(int $id): ?Wallet {
        $stmt = $this->db->prepare("SELECT * FROM wallets WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? Wallet::fromArray($row) : null;
    }

    public function findByTelephone(string $telephone): ?Wallet {
        $stmt = $this->db->prepare("SELECT * FROM wallets WHERE telephone = ?");
        $stmt->execute([$telephone]);
        $row = $stmt->fetch();
        return $row ? Wallet::fromArray($row) : null;
    }

    public function findByCode(string $code): ?Wallet {
        $stmt = $this->db->prepare("SELECT * FROM wallets WHERE code = ?");
        $stmt->execute([$code]);
        $row = $stmt->fetch();
        return $row ? Wallet::fromArray($row) : null;
    }

    public function existsByTelephone(string $telephone): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM wallets WHERE telephone = ?");
        $stmt->execute([$telephone]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function existsByCode(string $code): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM wallets WHERE code = ?");
        $stmt->execute([$code]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function save(Wallet $wallet): Wallet {
        $stmt = $this->db->prepare(
            "INSERT INTO wallets (code, nom, prenom, telephone, solde) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $wallet->code,
            $wallet->nom,
            $wallet->prenom,
            $wallet->telephone,
            $wallet->solde
        ]);
        $wallet->id = (int)$this->db->lastInsertId();
        return $wallet;
    }

    public function updateSolde(int $id, float $nouveauSolde): bool {
        $stmt = $this->db->prepare("UPDATE wallets SET solde = ? WHERE id = ?");
        return $stmt->execute([$nouveauSolde, $id]);
    }
}
