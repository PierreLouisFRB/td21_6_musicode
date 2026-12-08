# Musicode

Application web de gestion de bibliothèque musicale (TD final R3.01, BUT 2 Informatique, IUT de Laval).
PHP procédural en architecture MVC, sans JavaScript.

## Fonctionnalités
- Inscription, connexion, déconnexion (sessions PHP, mots de passe hachés)
- Catalogue de musiques et fiche détaillée
- Ajout d'une musique au catalogue
- Bibliothèque personnelle : ajout, note de 0 à 5, retrait
- Gestion du compte (pseudo, mot de passe)

## Installation
1. Cloner le dépôt puis, dans le dossier : `composer install`
2. Copier `.env.example` en `.env` et renseigner les identifiants de la base de données
3. Créer une base de données et importer `asset/td21_6_musicode.sql`
4. Lancer le site avec un serveur web (Apache avec réécriture d'URL activée, le fichier `.htaccess` est fourni)

## Compte de démonstration
- Email : guillaume.marcel@univ-lemans.fr
- Mot de passe : 123456

## Structure
- `index.php` : routeur
- `controllers/` : logique de chaque page
- `models/` : requêtes SQL (PDO, requêtes préparées)
- `views/` : affichage HTML
- `asset/` : CSS, logo, script SQL

## Règles respectées
- Aucun JavaScript, aucune classe PHP écrite par nous (seule la bibliothèque phpdotenv est utilisée via Composer)
- Le fichier `.env` n'est pas versionné
- Sorties échappées avec `htmlspecialchars`, requêtes préparées