<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Str;
use App\Models\CategoryModel;

final class CategoryController extends AdminController
{
    public const ROLES = ['ADMIN'];
    protected const SECTION = 'categories';

    private const INDEX = '/admin/categories';

    private CategoryModel $categories;

    public function __construct()
    {
        parent::__construct();
        $this->categories = new CategoryModel();
    }

    public function index(): void
    {
        $this->render('admin/categories/index', [
            'pageTitle'  => 'Catégories',
            'categories' => $this->categories->findAll(),
        ]);
    }

    public function store(): void
    {
        [$name, $slug] = $this->validName(null);
        $this->categories->create($name, $slug);

        $this->redirectWith('success', 'Catégorie « ' . $name . ' » ajoutée.', self::INDEX);
    }

    public function update(string $id): void
    {
        $category = $this->find($id);
        [$name, $slug] = $this->validName($category['id']);
        $this->categories->rename($category['id'], $name, $slug);

        $this->redirectWith('success', 'Catégorie renommée en « ' . $name . ' ».', self::INDEX);
    }

    public function destroy(string $id): void
    {
        $category = $this->find($id);
        $this->categories->delete($category['id']);

        $this->redirectWith('success', 'Catégorie « ' . $category['name'] . ' » supprimée.', self::INDEX);
    }

    /** @return array{0: string, 1: string} Nom et slug, ou retour à la liste avec un message d'erreur. */
    private function validName(?int $exceptId): array
    {
        $name = $this->input('name');
        $slug = Str::slug($name);

        $error = match (true) {
            $name === ''                                      => 'Le nom de la catégorie est obligatoire.',
            mb_strlen($name) > 100                            => 'Le nom ne doit pas dépasser 100 caractères.',
            $slug === ''                                      => 'Ce nom doit contenir au moins une lettre ou un chiffre.',
            $this->categories->slugExists($slug, $exceptId)   => 'Une catégorie porte déjà ce nom.',
            default                                           => null,
        };

        if ($error !== null) {
            $this->redirectWith('danger', $error, self::INDEX);
        }

        return [$name, $slug];
    }

    /** @return array<string, mixed> */
    private function find(string $id): array
    {
        return $this->categories->findById((int) $id) ?? $this->abort(404);
    }
}
