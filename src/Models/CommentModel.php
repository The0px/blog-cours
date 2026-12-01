<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class CommentModel extends Model
{
    public const STATUSES = ['pending' => 'En attente', 'approved' => 'Approuvé', 'rejected' => 'Rejeté'];
    /** Teinte du point de statut dans le back-office. */
    public const STATUS_TONES = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'muted'];

    /** @return list<array<string, mixed>> Les plus récents d'abord, filtrés par statut si $status est fourni. */
    public function findAllForAdmin(?string $status = null, ?int $limit = null): array
    {
        $sql = <<<'SQL'
            SELECT cm.id, cm.content, cm.status, cm.created_at,
                   a.title AS article_title, a.slug AS article_slug, a.status AS article_status,
                   u.username AS author
            FROM comments cm
            INNER JOIN articles a ON a.id = cm.article_id
            INNER JOIN users u ON u.id = cm.user_id
            SQL;
        $params = [];

        if ($status !== null) {
            $sql .= ' WHERE cm.status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY cm.created_at DESC, cm.id DESC';

        if ($limit !== null) {
            $sql .= ' LIMIT :limit';
            $params['limit'] = $limit;
        }

        return $this->fetchAll($sql, $params);
    }

    /** @return list<array<string, mixed>> Seuls les commentaires approuvés sont publics, du plus ancien au plus récent. */
    public function findApprovedByArticle(int $articleId): array
    {
        return $this->fetchAll(<<<'SQL'
            SELECT cm.id, cm.content, cm.created_at, u.username AS author
            FROM comments cm
            INNER JOIN users u ON u.id = cm.user_id
            WHERE cm.article_id = :article_id AND cm.status = 'approved'
            ORDER BY cm.created_at, cm.id
            SQL, ['article_id' => $articleId]);
    }

    // Tout nouveau commentaire part en attente : il n'est publié qu'après modération.
    public function create(int $articleId, int $userId, string $content): void
    {
        $this->execute(
            'INSERT INTO comments (article_id, user_id, content) VALUES (:article_id, :user_id, :content)',
            ['article_id' => $articleId, 'user_id' => $userId, 'content' => $content]
        );
    }

    /** @return array<string, int> Nombre de commentaires par statut, statuts vides compris. */
    public function countByStatus(): array
    {
        $counts = array_fill_keys(array_keys(self::STATUSES), 0);

        foreach ($this->fetchAll('SELECT status, COUNT(*) AS total FROM comments GROUP BY status') as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        return $counts;
    }

    public function exists(int $id): bool
    {
        return (bool) $this->fetchValue('SELECT COUNT(*) FROM comments WHERE id = :id', ['id' => $id]);
    }

    public function setStatus(int $id, string $status): void
    {
        $this->execute('UPDATE comments SET status = :status WHERE id = :id', ['status' => $status, 'id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM comments WHERE id = :id', ['id' => $id]);
    }
}
