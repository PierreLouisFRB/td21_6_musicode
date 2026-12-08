<?php $titre = 'Page introuvable'; require __DIR__ . '/header.php'; ?>

<div class="titre-bloc">
    <h1 class="titre-page">Page introuvable</h1>
    <p class="sous-titre">La page demandée n’existe pas ou a été déplacée.</p>
</div>
<a href="<?= BASE_URL ?>/musics" class="lien-retour">← Retour au catalogue</a>

<?php require __DIR__ . '/footer.php'; ?>