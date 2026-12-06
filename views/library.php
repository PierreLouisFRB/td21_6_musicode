<?php $titre = 'Ma bibliothèque'; require __DIR__ . '/header.php'; ?>

<div class="titre-bloc">
    <h1 class="titre-page">Ma bibliothèque</h1>
    <p class="sous-titre">Gérez vos morceaux préférés et ajustez vos notes.</p>
</div>

<?php if (empty($musiques)): ?>
    <p class="vide">Votre bibliothèque est vide. <a href="<?= BASE_URL ?>/musics">Parcourir le catalogue</a></p>
<?php else: ?>
    <div class="grille">
        <?php foreach ($musiques as $musique): ?>
            <article class="carte carte-bibliotheque">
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

                <form method="post" action="<?= BASE_URL ?>/library" class="form-note">
                    <input type="hidden" name="action" value="noter">
                    <input type="hidden" name="id_mu" value="<?= $musique['id_mu'] ?>">
                    <label for="note-<?= $musique['id_mu'] ?>">Note</label>
                    <input type="number" id="note-<?= $musique['id_mu'] ?>" name="note" min="0" max="5" step="1" value="<?= $musique['note'] ?>">
                    <button type="submit" class="btn btn-doux btn-doux-violet">Mettre à jour</button>
                </form>

                <form method="post" action="<?= BASE_URL ?>/library" class="form-retirer">
                    <input type="hidden" name="action" value="retirer">
                    <input type="hidden" name="id_mu" value="<?= $musique['id_mu'] ?>">
                    <button type="submit" class="btn btn-doux btn-doux-rouge">Retirer de ma bibliothèque</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>