<?php

class Wallet {
    public ?int $id;
    public string $code;
    public string $nom;
    public string $prenom;
    public string $telephone;
    public float $solde;
    public ?string $created_at;

    public function __construct(
        string $code,
        string $nom,
        string $prenom,
        string $telephone,
        float $solde = 0.0,
        ?int $id = null,
        ?string $created_at = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->solde = $solde;
        $this->created_at = $created_at;
    }

    public static function fromArray(array $data): self {
        return new self(
            $data['code'],
            $data['nom'],
            $data['prenom'],
            $data['telephone'],
            (float)$data['solde'],
            isset($data['id']) ? (int)$data['id'] : null,
            $data['created_at'] ?? null
        );
    }
}
