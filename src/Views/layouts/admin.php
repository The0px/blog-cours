<?php
use App\Controllers\Admin;
use App\Models\UserModel;

/** @var string $section */
$menu = [
    'dashboard'  => ['Tableau de bord', '/admin', Admin\DashboardController::class],
    'articles'   => ['Articles', '/admin/articles', Admin\ArticleController::class],
    'categories' => ['Catégories', '/admin/categories', Admin\CategoryController::class],
    'comments'   => ['Commentaires', '/admin/commentaires', Admin\CommentController::class],
    'users'      => ['Utilisateurs', '/admin/utilisateurs', Admin\UserController::class],
];
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="robots" content="noindex">
    <title><?= e($pageTitle ?? 'Administration') ?> · Administration · Carnet de code</title>
    <link rel="stylesheet" href="/assets/css/base.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <script src="/assets/js/admin.js" defer></script>
</head>
<body class="admin">
    <a class="skip-link" href="#contenu">Aller au contenu</a>

    <div class="admin-shell">
        <aside class="sidebar">
            <a class="sidebar__brand wordmark" href="/admin">Carnet de code <span>Administration</span></a>

            <nav aria-label="Administration">
                <?php foreach ($menu as $key => [$label, $url, $controller]): ?>
                    <?php if (canOpen($controller)): ?>
                        <a href="<?= e($url) ?>"<?= $key === $section ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>

            <div class="sidebar__account">
                <p><strong><?= e($user['username']) ?></strong> <span class="muted">· <?= e(UserModel::ROLES[$user['role']]) ?></span></p>
                <a href="/">Voir le site</a>
                <?= postButton('/deconnexion', 'Se déconnecter', 'link-button') ?>
            </div>
        </aside>

        <main id="contenu" class="admin-main">
            <?php foreach (flashes() as $flash): ?>
                <p class="alert alert--<?= e($flash['type']) ?>" role="<?= $flash['type'] === 'danger' ? 'alert' : 'status' ?>" data-toast="<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
            <?php endforeach; ?>
            <?= $content ?>
        </main>
    </div>
</body>
</html>
