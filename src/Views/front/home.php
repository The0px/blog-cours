<?php /** @var list<array<string, mixed>> $articles */ ?>
<section class="intro">
    <h1>Le web, sans framework.</h1>
    <p>Un moteur de blog en PHP écrit pièce par pièce, et ce qu'on apprend en le construisant.</p>
</section>

<section aria-labelledby="derniers-articles">
    <h2 id="derniers-articles" class="section-title">Derniers articles</h2>

    <?php if ($articles === []): ?>
        <p class="empty">Aucun article publié pour le moment.</p>
    <?php else: ?>
        <ul class="article-list" role="list">
            <?php foreach ($articles as $index => $article): ?>
                <li>
                    <article class="article-item">
                        <?php if ($cover = upload($article['cover_image'])): ?>
                            <div class="article-item__media skeleton">
                                <img src="<?= e($cover) ?>" alt="" width="480" height="320"
                                    <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                            </div>
                        <?php endif; ?>
                        <div class="article-item__body">
                            <p class="meta">
                                <?= e($article['category_name'] ?? 'Sans catégorie') ?>
                                · <time datetime="<?= e($article['published_at']) ?>"><?= e(formatDate($article['published_at'])) ?></time>
                                · par <?= e($article['author']) ?>
                            </p>
                            <h3><a href="/article/<?= e($article['slug']) ?>"><?= e($article['title']) ?></a></h3>
                            <p><?= e($article['excerpt']) ?></p>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
