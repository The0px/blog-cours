<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class ArticleModel extends Model
{
    private const SELECT_PUBLISHED = <<<'SQL'
        SELECT a.id, a.title, a.slug, a.excerpt, a.content, a.cover_image, a.published_at,
               u.username AS author,
               c.name AS category_name, c.slug AS category_slug
        FROM articles a
        INNER JOIN users u ON u.id = a.user_id
        LEFT JOIN categories c ON c.id = a.category_id
        WHERE a.status = 'published'
        SQL;

    public const STATUSES = ['draft' => 'Brouillon', 'published' => 'Publié'];
    /** Teinte du point de statut dans le back-office. */
    public const STATUS_TONES = ['draft' => 'muted', 'published' => 'success'];

    private const SELECT_ADMIN = <<<'SQL'
        SELECT a.id, a.title, a.slug, a.status, a.published_at, a.created_at, a.user_id,
               u.username AS author, c.name AS category_name
        FROM articles a
        INNER JOIN users u ON u.id = a.user_id
        LEFT JOIN categories c ON c.id = a.category_id
        SQL;

    /** @return list<array<string, mixed>> */
    public function findLatestPublished(int $limit): array
    {
        return $this->fetchAll(
            self::SELECT_PUBLISHED . ' ORDER BY a.published_at DESC LIMIT :limit',
            ['limit' => $limit]
        );
    }

    /** @return array<string, mixed>|null */
    public function findPublishedBySlug(string $slug): ?array
    {
        return $this->fetchOne(self::SELECT_PUBLISHED . ' AND a.slug = :slug', ['slug' => $slug]);
    }

    /** @return list<array<string, mixed>> Brouillons compris, les plus récents d'abord ; limité à un auteur si $authorId est fourni. */
    public function findAllForAdmin(?int $authorId = null, ?int $limit = null): array
    {
        $sql = self::SELECT_ADMIN;
        $params = [];

        if ($authorId !== null) {
            $sql .= ' WHERE a.user_id = :user_id';
            $params['user_id'] = $authorId;
        }

        $sql .= ' ORDER BY a.created_at DESC, a.id DESC';

        if ($limit !== null) {
            $sql .= ' LIMIT :limit';
            $params['limit'] = $limit;
        }

        return $this->fetchAll($sql, $params);
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT id, user_id, category_id, title, slug, excerpt, content, cover_image, status, published_at
             FROM articles WHERE id = :id',
            ['id' => $id]
        );
    }

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        return (bool) $this->fetchValue(
            'SELECT COUNT(*) FROM articles WHERE slug = :slug AND id <> :id',
            ['slug' => $slug, 'id' => $exceptId ?? 0]
        );
    }

    /** @return array<string, int> */
    public function countByStatus(): array
    {
        $counts = array_fill_keys(array_keys(self::STATUSES), 0);

        foreach ($this->fetchAll('SELECT status, COUNT(*) AS total FROM articles GROUP BY status') as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        return $counts;
    }

    /** @param array{user_id: int, category_id: ?int, title: string, slug: string, excerpt: ?string, content: string, cover_image: ?string, status: string} $data */
    public function create(array $data): int
    {
        $this->execute(<<<'SQL'
            INSERT INTO articles (user_id, category_id, title, slug, excerpt, content, cover_image, status, published_at)
            VALUES (:user_id, :category_id, :title, :slug, :excerpt, :content, :cover_image, :status, :published_at)
            SQL, [...$data, 'published_at' => $this->publishedAt($data['status'], null)]);

        return (int) $this->db->lastInsertId();
    }

    /** @param array{category_id: ?int, title: string, slug: string, excerpt: ?string, content: string, cover_image: ?string, status: string} $data */
    public function update(int $id, array $data, ?string $currentPublishedAt): void
    {
        $this->execute(<<<'SQL'
            UPDATE articles
            SET category_id = :category_id, title = :title, slug = :slug, excerpt = :excerpt, content = :content,
                cover_image = :cover_image, status = :status, published_at = :published_at
            WHERE id = :id
            SQL, [...$data, 'published_at' => $this->publishedAt($data['status'], $currentPublishedAt), 'id' => $id]);
    }

    public function countByAuthor(int $userId): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM articles WHERE user_id = :user_id', ['user_id' => $userId]);
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM articles WHERE id = :id', ['id' => $id]);
    }

    // La date de publication est posée à la première publication et effacée au retour en brouillon.
    private function publishedAt(string $status, ?string $current): ?string
    {
        return $status === 'published' ? ($current ?? date('Y-m-d H:i:s')) : null;
    }
}
