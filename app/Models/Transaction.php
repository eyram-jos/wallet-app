<?php

class Transaction {
    public ?int $id;
    public string $code;
    public int $wallet_id;
    public float $montant;
    public float $frais;
    public string $type; 
    public ?string $date_heure;

    public function __construct(
        string $code,
        int $wallet_id,
        float $montant,
        string $type,
        float $frais = 0.0,
        ?int $id = null,
        ?string $date_heure = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->wallet_id = $wallet_id;
        $this->montant = $montant;
        $this->type = $type;
        $this->frais = $frais;
        $this->date_heure = $date_heure;
    }

    public static function fromArray(array $data): self {
        return new self(
            $data['code'],
            (int)$data['wallet_id'],
            (float)$data['montant'],
            $data['type'],
            (float)($data['frais'] ?? 0.0),
            isset($data['id']) ? (int)$data['id'] : null,
            $data['date_heure'] ?? null
        );
    }
}
