<?php
use App\Models\ArticleModel;

/**
 * @var array<string, int> $articles
 * @var array<string, int> $comments
 * @var int $users
 * @var int $categories
 * @var list<array<string, mixed>> $latest
 * @var list<array<string, mixed>> $pending
 * @var bool $canModerate
 */
$kpis = [
    ['Articles', array_sum($articles), plural($articles['published'], 'publié', 'publiés') . ', ' . plural($articles['draft'], 'brouillon', 'brouillons')],
    ['Commentaires', array_sum($comments), $comments['pending'] . ' en attente'],
    ['Utilisateurs', $users, 'Comptes inscrits'],
    ['Catégories', $categories, 'Rubriques du blog'],
];
?>
<div class="page-head">
    <div>
        <h1>Tableau de bord</h1>
        <p><?= $canModerate && $comments['pending'] > 0
            ? e(plural($comments['pending'], 'commentaire attend', 'commentaires attendent')) . ' votre modération.'
            : 'Rien en attente de modération.' ?></p>
    </div>
    <a class="button" href="/admin/articles/nouveau">Nouvel article</a>
</div>

<dl class="kpis">
    <?php foreach ($kpis as [$label, $value, $note]): ?>
        <div class="kpi">
            <dt><?= e($label) ?></dt>
            <dd class="kpi__value"><?= $value ?></dd>
            <dd class="kpi__note"><?= e($note) ?></dd>
        </div>
    <?php endforeach; ?>
</dl>

<div class="overview">
    <?php if ($canModerate): ?>
        <section aria-labelledby="a-moderer">
            <h2 class="section-head" id="a-moderer">À modérer</h2>
            <div class="card">
                <?php if ($pending === []): ?>
                    <p class="card__empty">Aucun commentaire en attente.</p>
                <?php else: ?>
                    <ul class="rows">
                        <?php foreach ($pending as $comment): ?>
                            <?php $base = '/admin/commentaires/' . $comment['id']; ?>
                            <li>
                                <p class="comment-text"><?= e($comment['content']) ?></p>
                                <div class="row-split">
                                    <p class="meta"><?= e($comment['author']) ?> · <?= e($comment['article_title']) ?> · <?= e(formatDate($comment['created_at'], 'd MMM')) ?></p>
                                    <div class="actions">
                                        <?= postButton($base . '/statut', 'Approuver', 'button button--small', null, ['status' => 'approved', 'from' => 'dashboard']) ?>
                                        <?= postButton($base . '/statut', 'Rejeter', 'button button--small button--secondary', null, ['status' => 'rejected', 'from' => 'dashboard']) ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="card__more"><a href="/admin/commentaires?statut=pending">Tous les commentaires en attente</a></p>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <section aria-labelledby="derniers-articles">
        <h2 class="section-head" id="derniers-articles">Derniers articles</h2>
        <div class="card">
            <?php if ($latest === []): ?>
                <p class="card__empty">Aucun article pour le moment.</p>
            <?php else: ?>
                <ul class="rows">
                    <?php foreach ($latest as $article): ?>
                        <li class="row-split">
                            <a href="/admin/articles/<?= $article['id'] ?>/modifier"><?= e($article['title']) ?></a>
                            <?= statusMark(ArticleModel::STATUSES[$article['status']], ArticleModel::STATUS_TONES[$article['status']]) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="card__more"><a href="/admin/articles">Tous les articles</a></p>
            <?php endif; ?>
        </div>
    </section>
</div>
