# cremerie_cone
Projet Web 1 (582-32W-MA) — CÔNE, site des crèmeries indépendantes du Canada.
André Carvalho Paiva et Mohamed Billel Bousserouel.

## Installation locale
1. Importer `database/cone_cafe.sql` dans MySQL (crée la base `cone_cafe` avec les données de test).
2. Vérifier la connexion dans `models/CRUD.php` (hôte, utilisateur, mot de passe).
3. Installer les dépendances (Twig) : `composer install`
4. Lancer le serveur : `php -S localhost:3232 router.php`
5. Ouvrir http://localhost:3232

## Compte de test
- Propriétaire : `proprio@example.com` / `Proprio123` (3 crèmeries de test)

## Structure
- `controllers/` : contrôleurs (Home, User, Auth, Shop, Favorite, City)
- `models/` : modèles PDO (CRUD de base + User, Shop, Favorite, City, etc.)
- `views/` : gabarits Twig
- `routes/` : routeur et liste des routes (`web.php`)
- `providers/` : Auth, View, Validator
- `public/` : CSS, JS, images
- `database/` : script SQL complet

## Routes ajoutées au Sprint 2
- `POST /favorites`, `POST /favorites/delete` : ajouter ou retirer un favori
- `GET /shops/favorites` : page « Mes favoris »
- `POST /api/cities` : villes d'une province en JSON (`{"province_id": 8}` → `{"city_ids": [...]}`)
