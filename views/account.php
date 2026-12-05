<?php $titre = 'Mon compte'; require __DIR__ . '/header.php'; ?>

<section class="panneau panneau-large">
    <h1>Mon compte</h1>

    <form method="post" action="<?= BASE_URL ?>/account" class="formulaire">
        <div class="champ <?= isset($erreurs['pseudo']) ? 'champ-erreur' : '' ?>">
            <label for="pseudo">Nom d’affichage</label>
            <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($pseudo) ?>" required>
            <?php if (isset($erreurs['pseudo'])): ?>
                <p class="message-erreur"><?= $erreurs['pseudo'] ?></p>
            <?php endif; ?>
        </div>

        <div class="deux-colonnes">
            <div class="champ <?= isset($erreurs['mdp']) ? 'champ-erreur' : '' ?>">
                <label for="mdp">Nouveau mot de passe</label>
                <input type="password" id="mdp" name="mdp">
                <p class="aide">Laissez vide pour conserver l’actuel.</p>
                <?php if (isset($erreurs['mdp'])): ?>
                    <p class="message-erreur"><?= $erreurs['mdp'] ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreurs['confirmation']) ? 'champ-erreur' : '' ?>">
                <label for="confirmation">Confirmation</label>
                <input type="password" id="confirmation" name="confirmation">
                <?php if (isset($erreurs['confirmation'])): ?>
                    <p class="message-erreur"><?= $erreurs['confirmation'] ?></p>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" class="btn btn-degrade-rose btn-large">Mettre à jour</button>
    </form>
</section>

<?php require __DIR__ . '/footer.php'; ?>