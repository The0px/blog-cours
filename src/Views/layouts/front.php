<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="description" content="Articles sur le développement web en PHP : MVC, PDO, sécurité.">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' · ' : '' ?>Carnet de code</title>
    <link rel="stylesheet" href="/assets/css/base.css">
    <link rel="stylesheet" href="/assets/css/front.css">
</head>
<body>
    <a class="skip-link" href="#contenu">Aller au contenu</a>

    <?php require BASE_PATH . '/src/Views/partials/header.php'; ?>

    <main id="contenu" class="container">
        <?php foreach (flashes() as $flash): ?>
            <p class="alert alert--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
        <?php endforeach; ?>
        <?= $content ?>
    </main>

    <?php require BASE_PATH . '/src/Views/partials/footer.php'; ?>
</body>
</html>
