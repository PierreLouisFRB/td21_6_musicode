<?php $titre = $musique['titre']; require __DIR__ . '/header.php'; ?>

<div class="fiche">
    <a href="<?= BASE_URL ?>/musics" class="lien-retour">← Retour au catalogue</a>

    <article class="fiche-carte">
        <h1 class="fiche-titre"><?= htmlspecialchars($musique['titre']) ?></h1>
        <p class="fiche-auteur">Par <?= htmlspecialchars($musique['auteur']) ?></p>
        <?php if ($musique['album']): ?>
            <p class="fiche-album">Album : <?= htmlspecialchars($musique['album']) ?></p>
        <?php endif; ?>
        <p class="fiche-duree">Durée : <?= formater_duree($musique['duree']) ?></p>

        <div class="fiche-action">
            <?php if (!$connecte): ?>
                <a href="<?= BASE_URL ?>/login" class="lien">Connectez-vous pour ajouter cette musique</a>
            <?php elseif ($dans_bibliotheque): ?>
                <span class="texte-discret">Dans ma bibliothèque</span>
            <?php else: ?>
                <form method="post" action="<?= BASE_URL ?>/library">
                    <input type="hidden" name="action" value="ajouter">
                    <input type="hidden" name="id_mu" value="<?= $musique['id_mu'] ?>">
                    <input type="hidden" name="retour" value="fiche">
                    <button type="submit" class="btn btn-degrade">Ajouter à ma bibliothèque</button>
                </form>
            <?php endif; ?>
        </div>
    </article>
</div>

<?php require __DIR__ . '/footer.php'; ?>