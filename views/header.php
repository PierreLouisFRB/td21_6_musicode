<?php

$connecte = isset($_SESSION['id_user']);
$page_actuelle = $parties[0] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($titre) ? htmlspecialchars($titre) . ' · ' : '' ?>Musicode</title>
    <link rel="icon" href="<?= BASE_URL ?>/asset/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/asset/css/style.css">
</head>
<body>

<header class="entete">
    <div class="entete-contenu">
        <a class="logo" href="<?= BASE_URL ?>/musics">
            <img src="<?= BASE_URL ?>/asset/logo.svg" width="40" height="40" alt="">
            <span>Musicode</span>
        </a>

        <nav class="menu" aria-label="Navigation principale">
            <a href="<?= BASE_URL ?>/musics" <?= $page_actuelle === 'musics' && !isset($parties[1]) ? 'aria-current="page"' : '' ?>>Catalogue</a>

            <?php if ($connecte): ?>
                <a href="<?= BASE_URL ?>/musics/add" <?= ($parties[1] ?? '') === 'add' ? 'aria-current="page"' : '' ?>>Ajouter une musique</a>
                <a href="<?= BASE_URL ?>/library" <?= $page_actuelle === 'library' ? 'aria-current="page"' : '' ?>>Ma bibliothèque</a>
                <a href="<?= BASE_URL ?>/account" <?= $page_actuelle === 'account' ? 'aria-current="page"' : '' ?>>Mon compte</a>
                <form method="post" action="<?= BASE_URL ?>/logout">
                    <button type="submit" class="btn-deconnexion">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login" <?= $page_actuelle === 'login' ? 'aria-current="page"' : '' ?>>Connexion</a>
                <a href="<?= BASE_URL ?>/register" <?= $page_actuelle === 'register' ? 'aria-current="page"' : '' ?>>Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="contenu">

<?php
if (isset($_SESSION['flash'])):
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
?>
    <?php if ($flash['type'] === 'erreur'): ?>
        <div class="alerte alerte-erreur" role="alert"><?= htmlspecialchars($flash['message']) ?></div>
    <?php else: ?>
        <div class="alerte alerte-succes" role="status"><?= htmlspecialchars($flash['message']) ?></div>
    <?php endif; ?>
<?php endif; ?>