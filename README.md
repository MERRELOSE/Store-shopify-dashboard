# Dashboard Shopify - Instructions d'Installation

Ce projet est une application Laravel 11 / Filament v4.

## Pré-requis
- PHP 8.2+
- Composer
- Node.js & NPM
- Une base de données (MySQL)

## Installation en local
1.  Extraire le ZIP.
2.  Dans le terminal, à la racine du projet, lancer : `composer install`
3.  Lancer : `npm install`
4.  Lancer : `npm run build`
5.  Copier le fichier `.env.example` en `.env`.
6.  Configurer les accès à la base de données dans le fichier `.env`.
7.  Lancer : `php artisan key:generate`
8.  Lancer les migrations de la base de données : `php artisan migrate`
9.  Lancer le serveur : `php artisan serve`

## Notes importantes
- Ce code est livré "en l'état".
- L'installation, la configuration serveur, le déploiement et la maintenance ne sont pas inclus.
- Aucun support technique n'est fourni pour l'installation ou l'utilisation de ce code.
