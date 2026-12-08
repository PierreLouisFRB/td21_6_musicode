<?php $titre = 'Connexion'; require __DIR__ . '/header.php'; ?>

<section class="panneau">
    <h1>Connexion</h1>

    <?php if ($erreur): ?>
        <div class="alerte alerte-erreur" role="alert"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/login" class="formulaire">
        <div class="champ">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="champ">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" required>
        </div>

        <button type="submit" class="btn btn-degrade btn-large">Se connecter</button>
    </form>

    <p class="panneau-bas">Pas encore de compte ? <a href="<?= BASE_URL ?>/register">Créer un compte</a>.</p>
</section>

<?php require __DIR__ . '/footer.php'; ?>