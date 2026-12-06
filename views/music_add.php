<?php $titre = 'Ajouter une musique'; require __DIR__ . '/header.php'; ?>

<a href="<?= BASE_URL ?>/musics" class="lien-retour">← Retour au catalogue</a>

<div class="titre-bloc">
    <h1 class="titre-page">Ajouter une musique</h1>
    <p class="sous-titre">La musique sera visible par tous dans le catalogue.</p>
</div>

<form method="post" action="<?= BASE_URL ?>/musics/add" class="form-musique">
    <div class="champ <?= isset($erreurs['titre']) ? 'champ-erreur' : '' ?>">
        <label for="titre">Titre *</label>
        <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($titre_musique) ?>" maxlength="100" required>
        <?php if (isset($erreurs['titre'])): ?>
            <p class="message-erreur"><?= $erreurs['titre'] ?></p>
        <?php endif; ?>
    </div>

    <div class="champ <?= isset($erreurs['auteur']) ? 'champ-erreur' : '' ?>">
        <label for="auteur">Artiste *</label>
        <input type="text" id="auteur" name="auteur" value="<?= htmlspecialchars($auteur) ?>" maxlength="100" required>
        <?php if (isset($erreurs['auteur'])): ?>
            <p class="message-erreur"><?= $erreurs['auteur'] ?></p>
        <?php endif; ?>
    </div>

    <div class="champ <?= isset($erreurs['album']) ? 'champ-erreur' : '' ?>">
        <label for="album">Album</label>
        <input type="text" id="album" name="album" value="<?= htmlspecialchars($album) ?>" maxlength="100" placeholder="Optionnel">
        <?php if (isset($erreurs['album'])): ?>
            <p class="message-erreur"><?= $erreurs['album'] ?></p>
        <?php endif; ?>
    </div>

    <fieldset class="champ <?= isset($erreurs['duree']) ? 'champ-erreur' : '' ?>">
        <legend>Durée *</legend>
        <div class="duree-champs">
            <div class="duree-champ">
                <input type="number" name="minutes" value="<?= htmlspecialchars((string) $minutes) ?>" min="0" max="999" aria-label="Minutes" required>
                <span class="texte-discret">Minutes</span>
            </div>
            <span class="duree-separateur" aria-hidden="true">:</span>
            <div class="duree-champ">
                <input type="number" name="secondes" value="<?= htmlspecialchars((string) $secondes) ?>" min="0" max="59" aria-label="Secondes" required>
                <span class="texte-discret">Secondes</span>
            </div>
        </div>
        <?php if (isset($erreurs['duree'])): ?>
            <p class="message-erreur"><?= $erreurs['duree'] ?></p>
        <?php endif; ?>
    </fieldset>

    <div class="form-musique-bas">
        <button type="submit" class="btn btn-bleu">Enregistrer la musique</button>
    </div>
</form>

<?php require __DIR__ . '/footer.php'; ?>