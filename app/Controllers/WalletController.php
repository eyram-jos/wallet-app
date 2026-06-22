<?php

require_once __DIR__ . '/../Services/WalletService.php';

class WalletController {
    private WalletService $service;

    public function __construct() {
        $this->service = new WalletService();
    }

    public function index(): void {
        $transactions = $this->service->listerTransactions();
        $wallets      = $this->service->listerWallets();
        require __DIR__ . '/../../views/index.php';
    }

    public function creer(): void {
        $data   = $_POST;
        $result = $this->service->creerWallet($data);
        $this->respondJson($result);
    }

    public function depot(): void {
        $data   = $_POST;
        $result = $this->service->faireDepot($data);
        $this->respondJson($result);
    }

    public function retrait(): void {
        $data   = $_POST;
        $result = $this->service->faireRetrait($data);
        $this->respondJson($result);
    }

    public function transactions(): void {
        $transactions = $this->service->listerTransactions();
        $this->respondJson(['success' => true, 'data' => $transactions]);
    }

    private function respondJson(array $data): void {
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
