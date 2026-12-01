<?php /** @var list<array<string, mixed>> $categories */ ?>
<div class="page-head">
    <div>
        <h1>Catégories</h1>
        <p><?= e(plural(count($categories), 'catégorie', 'catégories')) ?></p>
    </div>
</div>

<form class="add-form" method="post" action="/admin/categories">
    <?= csrfField() ?>
    <label for="new-category">Nouvelle catégorie</label>
    <div class="inline-field">
        <input id="new-category" name="name" maxlength="100" required>
        <button class="button" type="submit">Ajouter</button>
    </div>
</form>

<?php if ($categories === []): ?>
    <p class="empty">Aucune catégorie pour le moment.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Nom</th>
                <th scope="col">Slug</th>
                <th scope="col" class="num">Articles</th>
                <th scope="col" class="end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td>
                        <form class="inline-field" method="post" action="/admin/categories/<?= $category['id'] ?>">
                            <?= csrfField() ?>
                            <input name="name" maxlength="100" required value="<?= e($category['name']) ?>"
                                   aria-label="Nouveau nom pour « <?= e($category['name']) ?> »">
                            <button class="button button--small button--secondary" type="submit">Renommer</button>
                        </form>
                    </td>
                    <td class="muted"><?= e($category['slug']) ?></td>
                    <td class="num"><?= $category['article_count'] ?></td>
                    <td class="end">
                        <?= postButton(
                            '/admin/categories/' . $category['id'] . '/supprimer',
                            'Supprimer',
                            'button button--small button--danger',
                            'Supprimer « ' . $category['name'] . ' » ? ' . plural((int) $category['article_count'], 'article restera', 'articles resteront') . ' en ligne, sans catégorie.'
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
