<?php

if (!isset($_SESSION['id_user'])) {
    $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'Connectez-vous pour accéder à votre bibliothèque.'];
    header('Location: ' . BASE_URL . '/login');
    exit;
}

$id_user = $_SESSION['id_user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id_mu = (int) ($_POST['id_mu'] ?? 0);

    if ($action === 'ajouter') {
        if (!get_musique($id_mu)) {
            $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'Cette musique n’existe pas.'];
        } elseif (ajouter_a_collection($id_user, $id_mu)) {
            $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Musique ajoutée à votre bibliothèque.'];
        } else {
            $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'Cette musique est déjà dans votre bibliothèque.'];
        }

        if (($_POST['retour'] ?? '') === 'fiche') {
            header('Location: ' . BASE_URL . '/musics/' . $id_mu);
        } else {
            header('Location: ' . BASE_URL . '/musics');
        }
        exit;
    }

    if ($action === 'noter') {
        $note = filter_var($_POST['note'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 5]]);

        if ($note === false) {
            $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'La note doit être un nombre entre 0 et 5.'];
        } else {
            noter_musique($id_user, $id_mu, $note);
            $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Note mise à jour.'];
        }
    }

    if ($action === 'retirer') {
        retirer_de_collection($id_user, $id_mu);
        $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Musique retirée de votre bibliothèque.'];
    }

    header('Location: ' . BASE_URL . '/library');
    exit;
}

$musiques = get_collection($id_user);

require 'views/library.php';