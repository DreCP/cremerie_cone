# CÔNE — Répertoire de crèmeries indépendantes

Projet Web 1 (582-32W-MA)  
Collège de Maisonneuve — Décembre 2026

## Équipe

- André Carvalho Paiva
- Mohamed Billel Bousserouel

## Description du projet

CÔNE est une application Web permettant de découvrir des crèmeries
indépendantes canadiennes, de rechercher des établissements, de consulter
leurs produits et de partager des avis.

Les utilisateurs peuvent également enregistrer leurs crèmeries favorites,
effectuer des commandes fictives et consulter leur historique de commandes.

Les propriétaires disposent d'un espace permettant de gérer leurs
crèmeries et leurs produits.

## Liens

- Site Web : https://cremerie.e2595667.webdevmaisonneuve.ca/
- Dépôt GitHub : https://github.com/DreCP/cremerie_cone

## Technologies utilisées

- HTML5
- CSS3
- JavaScript vanilla
- PHP orienté objet
- MySQL
- Twig
- Composer
- API JSON
- Git et GitHub

Le projet respecte l'architecture MVC (Modèle–Vue–Contrôleur).

## Fonctionnalités

### Visiteur

- Consultation des crèmeries et de leurs produits.
- Recherche, filtrage et tri des crèmeries.
- Consultation des avis et des notes moyennes.
- Création d'un compte et connexion.
- Sélection du thème clair ou sombre.

### Client

- Gestion du compte et des informations personnelles.
- Modification du mot de passe.
- Gestion des favoris.
- Publication et suppression de ses propres avis.
- Gestion du panier d'achat.
- Confirmation de commandes fictives.
- Consultation de l'historique et des détails des commandes.
- Suppression du compte.

### Propriétaire

- Accès aux fonctionnalités du client.
- Ajout, modification et suppression de ses crèmeries.
- Téléversement et gestion des images.
- Ajout et suppression des produits.
- Consultation de ses établissements.

Un propriétaire ne peut pas évaluer sa propre crèmerie ni acheter
ses propres produits.

## Installation locale

### 1. Prérequis

- PHP 8.2 ou version supérieure
- MySQL 8
- Composer
- Extensions PHP PDO MySQL et mbstring

### 2. Cloner le dépôt

```bash
git clone https://github.com/DreCP/cremerie_cone.git
cd cremerie_cone
```

### 3. Installer les dépendances

```bash
composer install
```

### 4. Importer la base de données

Importer le fichier suivant dans MySQL Workbench ou phpMyAdmin :

```text
database/cone-cafe.sql
```

Le script crée la base de données `cone_cafe`, ses tables,
ses relations et les données de démonstration.

Attention : l'importation remplace les tables existantes du même nom.

### 5. Configurer la connexion à la base de données

Créer un fichier `database.local.php` à la racine du projet,
au même niveau que `config.php`.

Ajouter le contenu suivant en adaptant les identifiants :

```php
<?php

define('DB_USER', 'root');
define('DB_PASSWORD', 'votre_mot_de_passe');
```

La connexion utilise par défaut localhost et le port 3306.

Le fichier `database.local.php` est exclu du dépôt Git afin de
protéger les identifiants de connexion.

### 6. Démarrer le serveur local

À partir de la racine du projet, exécuter :

```bash
php -S localhost:8080 router.php
```

Accéder ensuite à :

http://localhost:8080

## Comptes de démonstration

| Rôle | Courriel | Mot de passe |
|---|---|---|
| Client | jeann@example.com | Conetest789 |
| Propriétaire | nosfy@example.com | Client123 |

Ces comptes sont exclusivement destinés à la démonstration
des fonctionnalités du projet.

## Structure du projet

```text
cremerie_cone/
├── controllers/       Contrôleurs
├── database/          Script SQL
├── models/            Modèles et requêtes SQL
├── providers/         Authentification, validation et rendu
├── public/
│   ├── css/           Feuilles de style
│   ├── images/        Images, logos et icônes
│   └── js/            Scripts JavaScript
├── routes/            Gestion des routes
├── views/             Gabarits Twig
├── composer.json      Dépendances
├── composer.lock      Versions des dépendances
├── config.php         Configuration générale
├── index.php          Point d'entrée
├── router.php         Routeur du serveur local
└── README.md
```

## API JSON et interactions asynchrones

| Méthode | Route | Fonction |
|---|---|---|
| GET | `/api/shops` | Recherche, filtrage et tri des crèmeries |
| POST | `/api/cities` | Récupération des villes selon la province |
| POST | `/api/account/password/validate` | Validation progressive du mot de passe |

Les favoris, les avis et l'ajout de produits au panier utilisent
également des requêtes asynchrones avec l'API Fetch.

### Recherche de crèmeries

Exemple de requête :

```text
GET /api/shops?search=glace&province_id=8&sort=name
```

Paramètres disponibles :

| Paramètre | Description |
|---|---|
| search | Nom de la crèmerie |
| province_id | Identifiant de la province |
| city_id | Identifiant de la ville |
| sort | Tri par nom ou par date |

### Sélection dynamique des villes

Exemple de requête POST à `/api/cities` :

```json
{
    "province_id": 8
}
```

Exemple de réponse :

```json
{
    "city_ids": [5, 3, 4, 1, 2]
}
```

## Règles de gestion

- Un utilisateur peut publier un seul avis par crèmerie.
- La note doit être comprise entre 1 et 5.
- Un commentaire peut contenir jusqu'à 500 caractères.
- Une crèmerie peut posséder jusqu'à trois images.
- Les formats acceptés sont JPG, PNG et WEBP.
- La taille maximale est de 2 Mo par image.
- Un panier peut contenir des produits de plusieurs crèmeries.
- Une commande distincte est générée pour chaque crèmerie.
- Les prix unitaires sont conservés au moment de la commande.
- La désactivation des crèmeries et des produits permet de
  préserver l'historique des commandes.

## Particularités du projet

Les commandes sont simulées dans le cadre du projet pédagogique.
Aucun paiement réel, aucune livraison et aucune transaction
financière ne sont effectués.