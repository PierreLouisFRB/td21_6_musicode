<?php

if (isset($_SESSION['id_user'])) {
    header('Location: ' . BASE_URL . '/musics');
    exit;
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    $utilisateur = get_utilisateur_par_email($email);

    if ($utilisateur && password_verify($mdp, $utilisateur['mdp'])) {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $utilisateur['id_user'];
        $_SESSION['pseudo'] = $utilisateur['pseudo'];

        $_SESSION['flash'] = ['type' => 'succes', 'message' => 'Bonjour ' . $utilisateur['pseudo'] . ' !'];
        header('Location: ' . BASE_URL . '/musics');
        exit;
    }

    $erreur = 'Adresse e-mail ou mot de passe incorrect.';
}

require 'views/login.php';