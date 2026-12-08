<?php


$action = $parties[1] ?? '';
$connecte = isset($_SESSION['id_user']);

if ($action === '') {
    $musiques = get_musiques();

    $ids_bibliotheque = $connecte ? get_ids_collection($_SESSION['id_user']) : [];

    require 'views/musics.php';
    exit;
}

if ($action === 'add') {
    if (!$connecte) {
        $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'Connectez-vous pour ajouter une musique.'];
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    $erreurs = [];
    $titre_musique = '';  
    $auteur = '';
    $album = '';
    $minutes = 3;
    $secondes = 0;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre_musique = trim($_POST['titre'] ?? '');
        $auteur = trim($_POST['auteur'] ?? '');
        $album = trim($_POST['album'] ?? '');
        $minutes = filter_var($_POST['minutes'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 999]]);
        $secondes = filter_var($_POST['secondes'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 59]]);

        if ($titre_musique === '' || mb_strlen($titre_musique) > 100) {
            $erreurs['titre'] = 'Le titre est obligatoire (100 caractères maximum).';
        }
        if ($auteur === '' || mb_strlen($auteur) > 100) {
            $erreurs['auteur'] = 'L’artiste est obligatoire (100 caractères maximum).';
        }
        if (mb_strlen($album) > 100) {
            $erreurs['album'] = 'L’album fait 100 caractères maximum.';
        }
        if ($minutes === false || $secondes === false) {
            $erreurs['duree'] = 'Durée invalide (minutes entre 0 et 999, secondes entre 0 et 59).';
        } elseif ($minutes === 0 && $secondes === 0) {
            $erreurs['duree'] = 'La durée ne peut pas être nulle.';
        }

        if (empty($erreurs)) {
            $duree = sprintf('%02d:%02d:%02d', intdiv($minutes, 60), $minutes % 60, $secondes);
            ajouter_musique($titre_musique, $auteur, $duree, $album !== '' ? $album : null);

            $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Musique ajoutée au catalogue.'];
            header('Location: ' . BASE_URL . '/musics');
            exit;
        }
    }

    require 'views/music_add.php';
    exit;
}

if (ctype_digit($action) && !isset($parties[2])) {
    $musique = get_musique((int) $action);

    if ($musique) {
        $dans_bibliotheque = $connecte && est_dans_collection($_SESSION['id_user'], $musique['id_mu']);
        require 'views/music_detail.php';
        exit;
    }
}

http_response_code(404);
require 'views/404.php';