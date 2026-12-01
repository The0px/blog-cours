<?php
use App\Models\CommentModel;

/**
 * @var list<array<string, mixed>> $comments
 * @var array<string, int> $counts
 * @var ?string $filter
 */
$tabs = ['' => ['Tous', array_sum($counts)]];
foreach (CommentModel::STATUSES as $status => $label) {
    $tabs[$status] = [$label, $counts[$status]];
}
?>
<div class="page-head">
    <div>
        <h1>Commentaires</h1>
        <p>Seuls les commentaires approuvés s'affichent sous les articles.</p>
    </div>
</div>

<nav class="tabs" aria-label="Filtrer par statut">
    <?php foreach ($tabs as $status => [$label, $count]): ?>
        <a href="/admin/commentaires<?= $status === '' ? '' : '?statut=' . e($status) ?>"<?= ($filter ?? '') === $status ? ' aria-current="page"' : '' ?>>
            <?= e($label) ?><span class="count"><?= $count ?></span>
            <?php if (($filter ?? '') === $status): ?><span class="tabs__line" aria-hidden="true"></span><?php endif; ?>
        </a>
    <?php endforeach; ?>
</nav>

<?php if ($comments === []): ?>
    <p class="empty">Aucun commentaire dans cette liste.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Commentaire</th>
                <th scope="col">Article</th>
                <th scope="col">Auteur</th>
                <th scope="col">Date</th>
                <th scope="col">Statut</th>
                <th scope="col" class="end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comments as $comment): ?>
                <?php $base = '/admin/commentaires/' . $comment['id']; ?>
                <tr>
                    <td class="comment-text"><?= e($comment['content']) ?></td>
                    <td>
                        <?php if ($comment['article_status'] === 'published'): ?>
                            <a href="/article/<?= e($comment['article_slug']) ?>"><?= e($comment['article_title']) ?></a>
                        <?php else: ?>
                            <?= e($comment['article_title']) ?>
                        <?php endif; ?>
                    </td>
                    <td><?= e($comment['author']) ?></td>
                    <td class="nowrap"><?= e(formatDate($comment['created_at'], 'd MMM yyyy')) ?></td>
                    <td><?= statusMark(CommentModel::STATUSES[$comment['status']], CommentModel::STATUS_TONES[$comment['status']]) ?></td>
                    <td class="end">
                        <div class="actions">
                            <?php if ($comment['status'] !== 'approved'): ?>
                                <?= postButton($base . '/statut', 'Approuver', 'button button--small', null, ['status' => 'approved', 'filter' => $filter ?? '']) ?>
                            <?php endif; ?>
                            <?php if ($comment['status'] !== 'rejected'): ?>
                                <?= postButton($base . '/statut', 'Rejeter', 'button button--small button--secondary', null, ['status' => 'rejected', 'filter' => $filter ?? '']) ?>
                            <?php endif; ?>
                            <?= postButton($base . '/supprimer', 'Supprimer', 'button button--small button--danger', 'Supprimer définitivement ce commentaire ?', ['filter' => $filter ?? '']) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
