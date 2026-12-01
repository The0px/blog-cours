<?php
/**
 * @var array<string, mixed> $article
 * @var list<array<string, mixed>> $comments
 * @var string $draft
 * @var ?string $error
 * @var int $maxComment
 */
// Lus ici plutôt que dans le gabarit : après l'envoi d'un commentaire, la page s'ouvre sur cette section.
$notices = flashes();
?>
<article class="post">
    <header class="post__header">
        <a class="back-link" href="/">← Tous les articles</a>
        <h1><?= e($article['title']) ?></h1>
        <p class="meta">
            Par <?= e($article['author']) ?>
            · <time datetime="<?= e($article['published_at']) ?>"><?= e(formatDate($article['published_at'])) ?></time>
            <?php if ($article['category_name']): ?>· <?= e($article['category_name']) ?><?php endif; ?>
            · <?= readingTime($article['content']) ?> min de lecture
        </p>
    </header>

    <?php if ($cover = upload($article['cover_image'])): ?>
        <div class="post__cover skeleton">
            <img src="<?= e($cover) ?>" alt="" width="1600" height="1000" fetchpriority="high">
        </div>
    <?php endif; ?>

    <div class="prose">
        <p class="lead"><?= e($article['excerpt']) ?></p>
        <?php foreach (paragraphs($article['content']) as $paragraph): ?>
            <p><?= e($paragraph) ?></p>
        <?php endforeach; ?>
    </div>

    <section class="comments" id="commentaires" aria-labelledby="commentaires-titre">
        <h2 id="commentaires-titre">Commentaires <span class="count"><?= count($comments) ?></span></h2>

        <?php foreach ($notices as $notice): ?>
            <p class="alert alert--<?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></p>
        <?php endforeach; ?>

        <?php if ($comments === []): ?>
            <p class="empty">Aucun commentaire pour le moment.</p>
        <?php else: ?>
            <ol class="comment-list" role="list">
                <?php foreach ($comments as $comment): ?>
                    <li class="comment">
                        <p class="meta">
                            <strong><?= e($comment['author']) ?></strong>
                            · <time datetime="<?= e($comment['created_at']) ?>"><?= e(formatDate($comment['created_at'])) ?></time>
                        </p>
                        <p class="comment__body"><?= e($comment['content']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>

        <?php if (currentUser() !== null): ?>
            <form class="form comment-form" method="post" action="/article/<?= e($article['slug']) ?>/commentaires">
                <?= csrfField() ?>
                <div class="field">
                    <label for="comment-content">Votre commentaire</label>
                    <textarea id="comment-content" name="content" rows="4" maxlength="<?= $maxComment ?>" required
                              aria-describedby="comment-help<?= $error !== null ? ' comment-error' : '' ?>"
                              <?= $error !== null ? 'aria-invalid="true"' : '' ?>><?= e($draft) ?></textarea>
                    <p class="field__help" id="comment-help">Il sera publié après validation par un administrateur.</p>
                    <?php if ($error !== null): ?>
                        <p class="field__error" id="comment-error"><?= e($error) ?></p>
                    <?php endif; ?>
                </div>
                <button class="button" type="submit">Envoyer</button>
            </form>
        <?php else: ?>
            <p class="comment-login">
                <a href="/connexion?retour=<?= e(rawurlencode('/article/' . $article['slug'] . '#commentaires')) ?>">Connectez-vous</a>
                pour laisser un commentaire.
            </p>
        <?php endif; ?>
    </section>
</article>
