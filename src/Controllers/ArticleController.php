<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\ArticleModel;
use App\Models\CommentModel;

final class ArticleController extends Controller
{
    private const MAX_COMMENT = 2000;

    public function show(string $slug): void
    {
        $this->renderArticle($this->findArticle($slug));
    }

    public function comment(string $slug): void
    {
        $article = $this->findArticle($slug);
        $url = '/article/' . $article['slug'];

        if (Auth::user() === null) {
            Session::flash('warning', 'Connectez-vous pour commenter.');
            $this->redirect('/connexion?retour=' . rawurlencode($url . '#commentaires'));
        }

        $content = $this->input('content');
        $error = match (true) {
            $content === ''                           => 'Écrivez votre commentaire avant de l\'envoyer.',
            mb_strlen($content) > self::MAX_COMMENT   => 'Votre commentaire dépasse ' . self::MAX_COMMENT . ' caractères.',
            default                                   => null,
        };

        if ($error !== null) {
            http_response_code(422);
            $this->renderArticle($article, $content, $error);

            return;
        }

        (new CommentModel())->create($article['id'], Auth::id(), $content);
        Session::flash('success', 'Merci ! Votre commentaire apparaîtra ici dès qu\'un administrateur l\'aura validé.');
        $this->redirect($url . '#commentaires');
    }

    /** @return array<string, mixed> */
    private function findArticle(string $slug): array
    {
        return (new ArticleModel())->findPublishedBySlug($slug) ?? $this->abort(404);
    }

    /** @param array<string, mixed> $article */
    private function renderArticle(array $article, string $draft = '', ?string $error = null): void
    {
        $this->render('front/article', [
            'article'    => $article,
            'pageTitle'  => $article['title'],
            'comments'   => (new CommentModel())->findApprovedByArticle($article['id']),
            'draft'      => $draft,
            'error'      => $error,
            'maxComment' => self::MAX_COMMENT,
        ]);
    }
}
