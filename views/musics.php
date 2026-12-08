<?php $titre = 'Catalogue'; require __DIR__ . '/header.php'; ?>

<div class="titre-avec-action">
    <div class="titre-bloc">
        <h1 class="titre-page">Catalogue des musiques</h1>
        <p class="sous-titre">Découvrez les morceaux disponibles et ajoutez-les à votre bibliothèque.</p>
    </div>
    <?php if ($connecte): ?>
        <a href="<?= BASE_URL ?>/musics/add" class="btn btn-bleu btn-nouvelle">
            <span class="plus" aria-hidden="true">＋</span> Nouvelle musique
        </a>
    <?php endif; ?>
</div>

<?php if (empty($musiques)): ?>
    <p class="vide">Le catalogue est vide pour le moment.</p>
<?php else: ?>
    <div class="grille grille-3">
        <?php foreach ($musiques as $musique): ?>
            <article class="carte">
                <h2 class="carte-titre">
                    <a href="<?= BASE_URL ?>/musics/<?= $musique['id_mu'] ?>"><?= htmlspecialchars($musique['titre']) ?></a>
                </h2>
                <p class="carte-info">
                    <?= htmlspecialchars($musique['auteur']) ?>
                    <?php if ($musique['album']): ?>
                        · Album : <?= htmlspecialchars($musique['album']) ?>
                    <?php endif; ?>
                </p>
                <p class="carte-duree">Durée : <?= formater_duree($musique['duree']) ?></p>

                <div class="carte-actions">
                    <a href="<?= BASE_URL ?>/musics/<?= $musique['id_mu'] ?>" class="lien">Voir la fiche</a>

                    <?php if (!$connecte): ?>
                        <span class="texte-discret">Connectez-vous pour ajouter</span>
                    <?php elseif (in_array($musique['id_mu'], $ids_bibliotheque)): ?>
                        <span class="texte-discret">Dans ma bibliothèque</span>
                    <?php else: ?>
                        <form method="post" action="<?= BASE_URL ?>/library">
                            <input type="hidden" name="action" value="ajouter">
                            <input type="hidden" name="id_mu" value="<?= $musique['id_mu'] ?>">
                            <button type="submit" class="btn btn-doux btn-doux-bleu">Ajouter</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>