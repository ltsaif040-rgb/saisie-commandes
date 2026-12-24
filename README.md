# Saisie de commandes

Petite application pour saisir des commandes de livraison. Tout se passe sur une seule page.

On peut créer, afficher, modifier et supprimer une commande. Le prix vaut distance × 2,10 €/km, arrondi à 2 décimales. Il s'affiche pendant la saisie et le serveur le recalcule à l'enregistrement.

Fait avec Laravel 10, Livewire 2, Bootstrap 5 (par CDN) et SQLite.

## Prérequis

- PHP 8.3 avec l'extension SQLite
- Composer 2

## Installation

Depuis le dossier du projet :

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
```

La dernière commande crée les tables et ajoute 5 commandes fictives.

## Lancement

```bash
php artisan serve
```

Puis ouvrir http://localhost:8000.

## Tests

```bash
php artisan test
```

Ils tournent sur une base en mémoire, donc les commandes enregistrées ne bougent pas.

## Changer le tarif

Il est dans `config/livraison.php`.

## Sécurité

Laravel 10 n'est plus maintenu et Composer le bloque par défaut. La version étant imposée pour cet exercice, j'ai ajouté une exception dans `composer.json` pour `laravel/framework` et `nesbot/carbon`. Il ne faut donc pas mettre le projet en ligne tel quel.
