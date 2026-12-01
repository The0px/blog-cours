<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\ImageUpload;
use App\Core\Session;
use App\Core\Str;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use RuntimeException;

final class ArticleController extends AdminController
{
    protected const SECTION = 'articles';

    private const EMPTY = [
        'category_id' => null, 'title' => '', 'slug' => '', 'excerpt' => '',
        'content' => '', 'cover_image' => null, 'status' => 'draft',
    ];

    private ArticleModel $articles;

    public function __construct()
    {
        parent::__construct();
        $this->articles = new ArticleModel();
    }

    public function index(): void
    {
        // Un auteur ne voit que ses propres articles ; l'administrateur voit tout.
        $this->render('admin/articles/index', [
            'pageTitle' => 'Articles',
            'articles'  => $this->articles->findAllForAdmin(Auth::hasRole('ADMIN') ? null : Auth::id()),
        ]);
    }

    public function create(): void
    {
        $this->renderForm(null, self::EMPTY);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function edit(string $id): void
    {
        $article = $this->findEditable($id);
        $this->renderForm($article, $article);
    }

    public function update(string $id): void
    {
        $this->save($this->findEditable($id));
    }

    public function destroy(string $id): void
    {
        $article = $this->findEditable($id);
        $this->articles->delete($article['id']);
        ImageUpload::delete($article['cover_image']);

        $this->redirectWith('success', 'Article « ' . $article['title'] . ' » supprimé.', '/admin/articles');
    }

    /** @param array<string, mixed>|null $article null pour une création. */
    private function save(?array $article): void
    {
        [$data, $errors] = $this->validate($article['id'] ?? null);
        $oldCover = $article['cover_image'] ?? null;
        $data['cover_image'] = $this->input('remove_cover') === '1' ? null : $oldCover;

        // L'image n'est enregistrée que si le reste du formulaire est valide, pour ne pas laisser de fichier orphelin.
        if ($errors === [] && ImageUpload::isSubmitted($_FILES['cover_image'] ?? null)) {
            try {
                $data['cover_image'] = ImageUpload::store($_FILES['cover_image']);
            } catch (RuntimeException $exception) {
                $errors['cover_image'] = $exception->getMessage();
            }
        }

        if ($errors !== []) {
            http_response_code(422);
            $this->renderForm($article, [...$data, 'cover_image' => $oldCover], $errors);

            return;
        }

        if ($article === null) {
            $this->articles->create([...$data, 'user_id' => Auth::id()]);
        } else {
            $this->articles->update($article['id'], $data, $article['published_at']);
        }

        if ($data['cover_image'] !== $oldCover) {
            ImageUpload::delete($oldCover);
        }

        Session::flash('success', $article === null ? 'Article créé.' : 'Article mis à jour.');
        $this->redirect('/admin/articles');
    }

    /** @return array{0: array<string, mixed>, 1: array<string, string>} Données nettoyées et erreurs par champ. */
    private function validate(?int $id): array
    {
        $data = [
            'title'       => $this->input('title'),
            'slug'        => Str::slug($this->input('slug') ?: $this->input('title')),
            'excerpt'     => $this->input('excerpt') ?: null,
            'content'     => $this->input('content'),
            'category_id' => $this->input('category_id') === '' ? null : (int) $this->input('category_id'),
            'status'      => $this->input('status'),
        ];
        $errors = [];

        if ($data['title'] === '') {
            $errors['title'] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($data['title']) > 200) {
            $errors['title'] = 'Le titre ne doit pas dépasser 200 caractères.';
        }

        if ($data['slug'] === '' && $data['title'] !== '') {
            $errors['slug'] = 'Impossible de générer un slug depuis ce titre : saisissez-en un.';
        } elseif (strlen($data['slug']) > 220) {
            $errors['slug'] = 'Le slug ne doit pas dépasser 220 caractères.';
        } elseif ($data['slug'] !== '' && $this->articles->slugExists($data['slug'], $id)) {
            $errors['slug'] = 'Ce slug est déjà utilisé par un autre article.';
        }

        if ($data['content'] === '') {
            $errors['content'] = 'Le contenu est obligatoire.';
        }

        if ($data['category_id'] !== null && (new CategoryModel())->findById($data['category_id']) === null) {
            $errors['category_id'] = 'Cette catégorie n\'existe pas.';
        }

        if (!array_key_exists($data['status'], ArticleModel::STATUSES)) {
            $errors['status'] = 'Statut invalide.';
        }

        return [$data, $errors];
    }

    /** @return array<string, mixed> */
    private function findEditable(string $id): array
    {
        $article = $this->articles->findById((int) $id) ?? $this->abort(404);

        if (!Auth::hasRole('ADMIN') && $article['user_id'] !== Auth::id()) {
            $this->abort(403, 'Vous ne pouvez modifier que vos propres articles.');
        }

        return $article;
    }

    /**
     * @param array<string, mixed>|null $article
     * @param array<string, mixed> $values
     * @param array<string, string> $errors
     */
    private function renderForm(?array $article, array $values, array $errors = []): void
    {
        $this->render('admin/articles/form', [
            'pageTitle'  => $article === null ? 'Nouvel article' : 'Modifier l\'article',
            'article'    => $article,
            'values'     => $values,
            'errors'     => $errors,
            'categories' => (new CategoryModel())->findAll(),
            'action'     => $article === null ? '/admin/articles' : '/admin/articles/' . $article['id'],
        ]);
    }
}
