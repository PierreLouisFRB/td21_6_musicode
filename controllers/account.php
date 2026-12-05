<?php

if (!isset($_SESSION['id_user'])) {
    $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'Connectez-vous pour accéder à votre compte.'];
    header('Location: ' . BASE_URL . '/login');
    exit;
}

$utilisateur = get_utilisateur_par_id($_SESSION['id_user']);
$erreurs = [];
$pseudo = $utilisateur['pseudo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $mdp = $_POST['mdp'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if (mb_strlen($pseudo) < 2 || mb_strlen($pseudo) > 50) {
        $erreurs['pseudo'] = 'Le nom d’affichage doit faire entre 2 et 50 caractères.';
    }

    if ($mdp !== '') {
        if (strlen($mdp) < 8) {
            $erreurs['mdp'] = 'Le mot de passe doit faire au moins 8 caractères.';
        } elseif ($mdp !== $confirmation) {
            $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
        }
    }

    if (empty($erreurs)) {
        modifier_utilisateur($_SESSION['id_user'], $pseudo, $mdp !== '' ? $mdp : null);
        $_SESSION['pseudo'] = $pseudo;

        $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Votre compte a été mis à jour.'];
        header('Location: ' . BASE_URL . '/account');
        exit;
    }
}

require 'views/account.php';