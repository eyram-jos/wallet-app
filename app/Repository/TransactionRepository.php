<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Transaction.php';

class TransactionRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll(): array {
        $stmt = $this->db->query(
            "SELECT t.*, w.nom, w.prenom, w.telephone, w.code AS wallet_code
             FROM transactions t
             JOIN wallets w ON t.wallet_id = w.id
             ORDER BY t.date_heure DESC"
        );
        return $stmt->fetchAll();
    }

    public function findByWalletId(int $walletId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM transactions WHERE wallet_id = ? ORDER BY date_heure DESC"
        );
        $stmt->execute([$walletId]);
        $rows = $stmt->fetchAll();
        return array_map(fn($row) => Transaction::fromArray($row), $rows);
    }

    public function generateCode(): string {
        do {
            $code = 'TXN-' . strtoupper(bin2hex(random_bytes(4)));
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM transactions WHERE code = ?");
            $stmt->execute([$code]);
        } while ((int)$stmt->fetchColumn() > 0);
        return $code;
    }

    public function save(Transaction $transaction): Transaction {
        $stmt = $this->db->prepare(
            "INSERT INTO transactions (code, wallet_id, montant, frais, type) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $transaction->code,
            $transaction->wallet_id,
            $transaction->montant,
            $transaction->frais,
            $transaction->type
        ]);
        $transaction->id = (int)$this->db->lastInsertId();
        return $transaction;
    }
}
