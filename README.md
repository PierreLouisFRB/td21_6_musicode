# Musicode

Notre projet de fin de TD en R3.01 (BUT 2 Informatique, IUT de Laval).
C'est un site où on peut écouter... enfin non, où on peut gérer sa bibliothèque de musiques : on voit les musiques du catalogue, on les ajoute à sa bibliothèque et on leur met une note.

On l'a fait en PHP, en MVC, sans JavaScript et sans écrire de classes.

## Ce qu'on peut faire sur le site
- Créer un compte, se connecter et se déconnecter
- Voir le catalogue des musiques et ouvrir la fiche d'une musique
- Ajouter une nouvelle musique au catalogue
- Ajouter des musiques à sa bibliothèque, leur mettre une note de 0 à 5 et les retirer
- Modifier son pseudo et son mot de passe dans la page compte

## Comment l'installer
1. Récupérer le projet avec git, puis taper `composer install` dans le dossier
2. Copier le fichier `.env.example`, renommer la copie en `.env` et mettre ses identifiants de base de données dedans
3. Importer le fichier `asset/td21_6_musicode.sql` dans PHPMyAdmin (il crée la base et les tables)
4. Mettre le dossier dans le serveur web (Apache), le fichier `.htaccess` sert à avoir des URL propres

## Compte pour tester
- Email : guillaume.marcel@univ-lemans.fr
- Mot de passe : 123456

## Comment le projet est rangé
- `index.php` : il regarde l'URL et envoie vers la bonne page
- `controllers/` : ce que fait chaque page
- `models/` : les requêtes vers la base de données
- `views/` : ce qu'on affiche à l'écran
- `asset/` : le CSS, le logo et le fichier SQL

## Ce qu'on a respecté
- Pas de JavaScript et pas de classes écrites par nous (on utilise seulement phpdotenv avec Composer)
- Le `.env` n'est pas sur GitHub
- On protège les affichages avec `htmlspecialchars` et les requêtes sont préparées