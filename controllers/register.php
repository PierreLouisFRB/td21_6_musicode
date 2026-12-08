<?php

if (isset($_SESSION['id_user'])) {
    header('Location: ' . BASE_URL . '/musics');
    exit;
}

$erreurs = [];  
$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if (mb_strlen($pseudo) < 2 || mb_strlen($pseudo) > 50) {
        $erreurs['pseudo'] = 'Le nom d’affichage doit faire entre 2 et 50 caractères.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Adresse e-mail invalide.';
    } elseif (get_utilisateur_par_email($email)) {
        $erreurs['email'] = 'Cette adresse e-mail est déjà utilisée.';
    }

    if (strlen($mdp) < 8) {
        $erreurs['mdp'] = 'Le mot de passe doit faire au moins 8 caractères.';
    } elseif ($mdp !== $confirmation) {
        $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
    }

    if (empty($erreurs)) {
        creer_utilisateur($email, $pseudo, $mdp);

        $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Compte créé. Vous pouvez vous connecter.'];
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}

require 'views/register.php';