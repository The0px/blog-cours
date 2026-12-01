<?php
use App\Models\ArticleModel;

/**
 * @var array<string, mixed>|null $article
 * @var array<string, mixed> $values
 * @var array<string, string> $errors
 * @var list<array<string, mixed>> $categories
 * @var string $action
 */
// Attributs d'erreur d'un champ : état invalide et lien vers son message pour les lecteurs d'écran.
$invalid = static fn (string $field, string $help = ''): string => isset($errors[$field])
    ? ' aria-invalid="true" aria-describedby="' . trim($help . ' ' . $field . '-error') . '"'
    : ($help === '' ? '' : ' aria-describedby="' . $help . '"');
$error = static fn (string $field): string => isset($errors[$field])
    ? '<p class="field__error" id="' . $field . '-error">' . e($errors[$field]) . '</p>'
    : '';
$cover = upload($values['cover_image']);
?>
<div class="page-head">
    <div>
        <a class="back" href="/admin/articles">← Articles</a>
        <h1><?= $article === null ? 'Nouvel article' : 'Modifier l\'article' ?></h1>
    </div>
</div>

<?php if ($errors !== []): ?>
    <p class="alert alert--danger" role="alert">Le formulaire contient des erreurs : corrigez les champs signalés.</p>
<?php endif; ?>

<form class="editor" method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
    <?= csrfField() ?>

    <div class="panel">
        <div class="field">
            <label for="title">Titre</label>
            <input id="title" name="title" maxlength="200" required value="<?= e($values['title']) ?>"<?= $invalid('title') ?>>
            <?= $error('title') ?>
        </div>
        <div class="field">
            <label for="slug">Slug</label>
            <input id="slug" name="slug" maxlength="220" value="<?= e($values['slug']) ?>"<?= $invalid('slug', 'slug-help') ?>>
            <p class="field__help" id="slug-help">Adresse de l'article. Laissez vide pour la générer depuis le titre.</p>
            <?= $error('slug') ?>
        </div>
        <div class="field">
            <label for="excerpt">Extrait</label>
            <textarea id="excerpt" name="excerpt" rows="3"><?= e($values['excerpt']) ?></textarea>
        </div>
        <div class="field">
            <label for="content">Contenu</label>
            <textarea id="content" name="content" rows="16" required<?= $invalid('content', 'content-help') ?>><?= e($values['content']) ?></textarea>
            <p class="field__help" id="content-help">Séparez les paragraphes par une ligne vide.</p>
            <?= $error('content') ?>
        </div>
    </div>

    <div class="panel">
        <div class="field">
            <label for="status">Statut</label>
            <select id="status" name="status"<?= $invalid('status') ?>>
                <?php foreach (ArticleModel::STATUSES as $value => $label): ?>
                    <option value="<?= e($value) ?>"<?= $values['status'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $error('status') ?>
        </div>
        <div class="field">
            <label for="category_id">Catégorie</label>
            <select id="category_id" name="category_id"<?= $invalid('category_id') ?>>
                <option value="">Sans catégorie</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>"<?= $values['category_id'] === $category['id'] ? ' selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $error('category_id') ?>
        </div>
        <div class="field">
            <label for="cover_image">Image de couverture</label>
            <img class="cover-preview" id="cover-preview" alt=""
                <?= $cover === null ? 'hidden' : 'src="' . e($cover) . '" data-original="' . e($cover) . '"' ?>>
            <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/webp"
                   data-preview="#cover-preview"<?= $invalid('cover_image', 'cover-help') ?>>
            <p class="field__help" id="cover-help">JPEG, PNG ou WebP, 2 Mo maximum.</p>
            <?= $error('cover_image') ?>
            <?php if ($cover !== null): ?>
                <div class="check">
                    <input type="checkbox" id="remove_cover" name="remove_cover" value="1">
                    <label for="remove_cover">Retirer l'image actuelle</label>
                </div>
            <?php endif; ?>
        </div>
        <div class="actions">
            <a class="button button--secondary" href="/admin/articles">Annuler</a>
            <button class="button" type="submit">Enregistrer</button>
        </div>
    </div>
</form>
