<?php /** @var string $email @var ?string $error @var ?string $retour */ ?>
<section class="auth">
    <h1>Connexion</h1>

    <?php if ($error !== null): ?>
        <p class="alert alert--danger" role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <form class="form" method="post" action="/connexion">
        <?= csrfField() ?>
        <?php if ($retour !== null): ?>
            <input type="hidden" name="retour" value="<?= e($retour) ?>">
        <?php endif; ?>
        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>
        </div>
        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="button" type="submit">Se connecter</button>
    </form>
</section>
