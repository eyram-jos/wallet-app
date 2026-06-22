VOICI le projet ou la description detaille de mon projet !
# Gestion de Wallet — Application PHP MVC

## Description
Application web PHP de gestion de portefeuille électronique (Wallet) avec dépôts, retraits et historique des transactions.

---

## Architecture du Projet
```
wallet-app/
├── app/
│   ├── Controllers/
│   │   └── WalletController.php    ← Reçoit les requêtes HTTP, appelle les services
│   ├── Services/
│   │   └── WalletService.php       ← Logique métier et règles de validation
│   ├── Repository/
│   │   ├── WalletRepository.php    ← Accès aux données (wallets)
│   │   └── TransactionRepository.php ← Accès aux données (transactions)
│   └── Models/
│       ├── Wallet.php              ← Entité Wallet
│       └── Transaction.php         ← Entité Transaction
├── config/
│   ├── database.php                ← Connexion PDO (Singleton)
│   └── schema.sql                  ← Script SQL de création de la BD
├── public/
│   ├── index.php                   ← Point d'entrée (Front Controller)
│   └── .htaccess                   ← Réécriture d'URL Apache
├── routes/
│   └── router.php                  ← Routeur HTTP
├── views/
│   └── index.php                   ← Vue unique (SPA)
├── .htaccess                       ← Réécriture racine
└── README.md
```

---

## Installation

### 1. Prérequis
- PHP >= 8.0
- MySQL >= 5.7 ou MariaDB
- Apache avec `mod_rewrite` activé (ou XAMPP / WAMP / Laragon)

### 2. Base de données
```bash
# Se connecter à MySQL et importer le schéma
mysql -u root -p < config/schema.sql
```

### 3. Configuration
Éditer `config/database.php` et renseigner vos identifiants MySQL :
```php
$host     = 'localhost';
$dbname   = 'wallet_db';
$username = 'root';
$password = '';
```

### 4. Démarrage
- Placer le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP)
- Accéder via : `http://localhost/wallet-app/public/`

---

## Fonctionnalités

| Feature | Description |
|---------|-------------|
| **Créer un Wallet** | Formulaire avec validation (champs obligatoires, unicité téléphone & code, solde ≥ 0) |
| **Dépôt** | Crédit du wallet via numéro de téléphone, montant > 0 |
| **Retrait** | Débit avec frais = 1% du montant, plafonné à 5 000 CFA |
| **Transactions** | Table dynamique de l'historique complet |

---

## Routes

| Méthode | URL | Action |
|---------|-----|--------|
| GET | `/` | Page principale |
| POST | `/wallet/creer` | Créer un wallet |
| POST | `/wallet/depot` | Effectuer un dépôt |
| POST | `/wallet/retrait` | Effectuer un retrait |
| GET | `/transactions` | Lister les transactions (JSON) |

---

## Calcul des Frais de Retrait
```
Frais = min(montant × 1%, 5 000 CFA)
Total débité = montant + frais
```

---

## Auteur
*Projet PHP Web — Évaluation MVC*
