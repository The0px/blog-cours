<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class CategoryModel extends Model
{
    /** @return list<array<string, mixed>> */
    public function findAll(): array
    {
        return $this->fetchAll(<<<'SQL'
            SELECT c.id, c.name, c.slug, COUNT(a.id) AS article_count
            FROM categories c
            LEFT JOIN articles a ON a.category_id = c.id
            GROUP BY c.id, c.name, c.slug
            ORDER BY c.name
            SQL);
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        return $this->fetchOne('SELECT id, name, slug FROM categories WHERE id = :id', ['id' => $id]);
    }

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        return (bool) $this->fetchValue(
            'SELECT COUNT(*) FROM categories WHERE slug = :slug AND id <> :id',
            ['slug' => $slug, 'id' => $exceptId ?? 0]
        );
    }

    public function count(): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM categories');
    }

    public function create(string $name, string $slug): void
    {
        $this->execute('INSERT INTO categories (name, slug) VALUES (:name, :slug)', ['name' => $name, 'slug' => $slug]);
    }

    public function rename(int $id, string $name, string $slug): void
    {
        $this->execute(
            'UPDATE categories SET name = :name, slug = :slug WHERE id = :id',
            ['name' => $name, 'slug' => $slug, 'id' => $id]
        );
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM categories WHERE id = :id', ['id' => $id]);
    }
}
