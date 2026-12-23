# Saisie de commandes

Mini-application de saisie de commandes de livraison, sur une seule page.

- Créer, afficher, modifier et supprimer une commande
- Prix calculé automatiquement : distance × 2,10 €/km, arrondi à 2 décimales
- Prix affiché pendant la saisie, puis recalculé côté serveur à l'enregistrement

**Technologies :** Laravel 10, Livewire 2, Bootstrap 5 (CDN), SQLite.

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

Les tests utilisent une base en mémoire : les commandes enregistrées ne sont pas modifiées.

## Changer le tarif

Le tarif au kilomètre se trouve dans `config/livraison.php`.

## Sécurité

Laravel 10 n'est plus maintenu et Composer le bloque par défaut. Comme cette version est imposée, `composer.json` autorise uniquement `laravel/framework` et `nesbot/carbon`. Le projet est prévu pour un usage local, pas pour une mise en ligne.
