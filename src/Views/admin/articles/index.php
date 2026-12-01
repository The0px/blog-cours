<?php
use App\Models\ArticleModel;

/** @var list<array<string, mixed>> $articles */
$drafts = count(array_filter($articles, static fn (array $article): bool => $article['status'] === 'draft'));
?>
<div class="page-head">
    <div>
        <h1>Articles</h1>
        <p><?= e(plural(count($articles), 'article', 'articles')) ?>, dont <?= e(plural($drafts, 'brouillon', 'brouillons')) ?></p>
    </div>
    <a class="button" href="/admin/articles/nouveau">Nouvel article</a>
</div>

<?php if ($articles === []): ?>
    <p class="empty">Aucun article pour le moment.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Titre</th>
                <th scope="col">Catégorie</th>
                <th scope="col">Auteur</th>
                <th scope="col">Statut</th>
                <th scope="col">Publié le</th>
                <th scope="col" class="end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $article): ?>
                <tr>
                    <td><a class="title" href="/admin/articles/<?= $article['id'] ?>/modifier"><?= e($article['title']) ?></a></td>
                    <td><?= e($article['category_name'] ?? '—') ?></td>
                    <td><?= e($article['author']) ?></td>
                    <td><?= statusMark(ArticleModel::STATUSES[$article['status']], ArticleModel::STATUS_TONES[$article['status']]) ?></td>
                    <td class="nowrap"><?= $article['published_at'] === null ? '—' : e(formatDate($article['published_at'], 'd MMM yyyy')) ?></td>
                    <td class="end">
                        <div class="actions">
                            <?php if ($article['status'] === 'published'): ?>
                                <a class="button button--small button--secondary" href="/article/<?= e($article['slug']) ?>">Voir</a>
                            <?php endif; ?>
                            <a class="button button--small button--secondary" href="/admin/articles/<?= $article['id'] ?>/modifier">Modifier</a>
                            <?= postButton(
                                '/admin/articles/' . $article['id'] . '/supprimer',
                                'Supprimer',
                                'button button--small button--danger',
                                'Supprimer définitivement « ' . $article['title'] . ' » et ses commentaires ?'
                            ) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
