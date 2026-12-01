<?php $user = currentUser(); ?>
<header class="site-header">
    <div class="container site-header__inner">
        <a class="wordmark" href="/">Carnet de code</a>
        <nav aria-label="Navigation principale">
            <a href="/">Articles</a>
            <?php if ($user === null): ?>
                <a href="/connexion">Connexion</a>
            <?php else: ?>
                <?php if (canAccessAdmin()): ?>
                    <a href="/admin">Administration</a>
                <?php endif; ?>
                <?= postButton('/deconnexion', 'Déconnexion', 'link-button') ?>
            <?php endif; ?>
        </nav>
    </div>
</header>
