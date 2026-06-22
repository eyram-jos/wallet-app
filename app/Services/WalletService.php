<?php

require_once __DIR__ . '/../Repository/WalletRepository.php';
require_once __DIR__ . '/../Repository/TransactionRepository.php';
require_once __DIR__ . '/../Models/Wallet.php';
require_once __DIR__ . '/../Models/Transaction.php';

class WalletService {
    private WalletRepository $walletRepo;
    private TransactionRepository $transactionRepo;

    public function __construct() {
        $this->walletRepo = new WalletRepository();
        $this->transactionRepo = new TransactionRepository();
    }

    public function creerWallet(array $data): array {
        $errors = [];

        $code      = trim($data['code'] ?? '');
        $nom       = trim($data['nom'] ?? '');
        $prenom    = trim($data['prenom'] ?? '');
        $telephone = trim($data['telephone'] ?? '');
        $solde     = isset($data['solde']) ? (float)$data['solde'] : 0.0;

        if (empty($nom))       $errors[] = "Le nom est obligatoire.";
        if (empty($prenom))    $errors[] = "Le prénom est obligatoire.";
        if (empty($telephone)) $errors[] = "Le téléphone est obligatoire.";
        if (empty($code))      $errors[] = "Le code est obligatoire.";
        if ($solde < 0)        $errors[] = "Le solde doit être positif ou nul.";

        if (empty($errors)) {
            if ($this->walletRepo->existsByTelephone($telephone))
                $errors[] = "Ce numéro de téléphone est déjà utilisé.";
            if ($this->walletRepo->existsByCode($code))
                $errors[] = "Ce code de wallet est déjà utilisé.";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $wallet = new Wallet($code, $nom, $prenom, $telephone, $solde);
        $wallet = $this->walletRepo->save($wallet);

        return ['success' => true, 'wallet' => $wallet, 'message' => 'Wallet créé avec succès.'];
    }

    public function faireDepot(array $data): array {
        $errors = [];

        $telephone = trim($data['telephone'] ?? '');
        $montant   = isset($data['montant']) ? (float)$data['montant'] : 0.0;

        if (empty($telephone)) $errors[] = "Le numéro de téléphone est obligatoire.";
        if ($montant <= 0)     $errors[] = "Le montant déposé doit être positif.";

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $wallet = $this->walletRepo->findByTelephone($telephone);
        if (!$wallet) {
            return ['success' => false, 'errors' => ["Aucun wallet trouvé pour ce numéro de téléphone."]];
        }

        $nouveauSolde = $wallet->solde + $montant;
        $this->walletRepo->updateSolde($wallet->id, $nouveauSolde);

        $transaction = new Transaction(
            $this->transactionRepo->generateCode(),
            $wallet->id,
            $montant,
            'Dépôt',
            0.0
        );
        $this->transactionRepo->save($transaction);

        return [
            'success'  => true,
            'message'  => "Dépôt de " . number_format($montant, 2) . " CFA effectué avec succès.",
            'nouveau_solde' => $nouveauSolde
        ];
    }

    public function faireRetrait(array $data): array {
        $errors = [];

        $telephone = trim($data['telephone'] ?? '');
        $montant   = isset($data['montant']) ? (float)$data['montant'] : 0.0;

        if (empty($telephone)) $errors[] = "Le numéro de téléphone est obligatoire.";
        if ($montant <= 0)     $errors[] = "Le montant retiré doit être positif.";

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $wallet = $this->walletRepo->findByTelephone($telephone);
        if (!$wallet) {
            return ['success' => false, 'errors' => ["Aucun wallet trouvé pour ce numéro de téléphone."]];
        }

        $frais = min($montant * 0.01, 5000);
        $totalDebite = $montant + $frais;

        if ($totalDebite > $wallet->solde) {
            return [
                'success' => false,
                'errors'  => [
                    "Solde insuffisant. Montant demandé : " . number_format($montant, 2) .
                    " CFA + frais " . number_format($frais, 2) .
                    " CFA = " . number_format($totalDebite, 2) .
                    " CFA. Solde disponible : " . number_format($wallet->solde, 2) . " CFA."
                ]
            ];
        }

        $nouveauSolde = $wallet->solde - $totalDebite;
        $this->walletRepo->updateSolde($wallet->id, $nouveauSolde);

        $transaction = new Transaction(
            $this->transactionRepo->generateCode(),
            $wallet->id,
            $montant,
            'Retrait',
            $frais
        );
        $this->transactionRepo->save($transaction);

        return [
            'success'       => true,
            'message'       => "Retrait de " . number_format($montant, 2) . " CFA effectué. Frais : " . number_format($frais, 2) . " CFA.",
            'frais'         => $frais,
            'nouveau_solde' => $nouveauSolde
        ];
    }

    public function listerTransactions(): array {
        return $this->transactionRepo->findAll();
    }

    public function listerWallets(): array {
        return $this->walletRepo->findAll();
    }
}
