<?php $titre = 'Inscription'; require __DIR__ . '/header.php'; ?>

<section class="panneau">
    <h1>Inscription</h1>

    <form method="post" action="<?= BASE_URL ?>/register" class="formulaire">
        <div class="champ <?= isset($erreurs['pseudo']) ? 'champ-erreur' : '' ?>">
            <label for="pseudo">Nom d’affichage</label>
            <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($pseudo) ?>" required>
            <?php if (isset($erreurs['pseudo'])): ?>
                <p class="message-erreur"><?= $erreurs['pseudo'] ?></p>
            <?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['email']) ? 'champ-erreur' : '' ?>">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            <?php if (isset($erreurs['email'])): ?>
                <p class="message-erreur"><?= $erreurs['email'] ?></p>
            <?php endif; ?>
        </div>

        <div class="deux-colonnes">
            <div class="champ <?= isset($erreurs['mdp']) ? 'champ-erreur' : '' ?>">
                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required>
                <?php if (isset($erreurs['mdp'])): ?>
                    <p class="message-erreur"><?= $erreurs['mdp'] ?></p>
                <?php endif; ?>
            </div>

            <div class="champ <?= isset($erreurs['confirmation']) ? 'champ-erreur' : '' ?>">
                <label for="confirmation">Confirmation</label>
                <input type="password" id="confirmation" name="confirmation" required>
                <?php if (isset($erreurs['confirmation'])): ?>
                    <p class="message-erreur"><?= $erreurs['confirmation'] ?></p>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" class="btn btn-degrade btn-large">Créer mon compte</button>
    </form>

    <p class="panneau-bas">Déjà un compte ? <a href="<?= BASE_URL ?>/login">Se connecter</a>.</p>
</section>

<?php require __DIR__ . '/footer.php'; ?>