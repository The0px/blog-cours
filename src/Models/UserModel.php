<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class UserModel extends Model
{
    public const ROLES = ['ADMIN' => 'Administrateur', 'AUTHOR' => 'Auteur', 'USER' => 'Membre'];

    /** @return array<string, mixed>|null Inclut le hash du mot de passe : réservé à la connexion. */
    public function findByEmail(string $email): ?array
    {
        return $this->fetchOne(
            'SELECT id, username, email, password, role, is_banned FROM users WHERE email = :email',
            ['email' => $email]
        );
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT id, username, email, role, is_banned, created_at FROM users WHERE id = :id',
            ['id' => $id]
        );
    }

    /** @return list<array<string, mixed>> */
    public function findAll(): array
    {
        return $this->fetchAll(<<<'SQL'
            SELECT u.id, u.username, u.email, u.role, u.is_banned, u.created_at,
                   (SELECT COUNT(*) FROM articles a WHERE a.user_id = u.id) AS article_count
            FROM users u
            ORDER BY u.created_at, u.id
            SQL);
    }

    public function count(): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM users');
    }

    public function updateRole(int $id, string $role): void
    {
        $this->execute('UPDATE users SET role = :role WHERE id = :id', ['role' => $role, 'id' => $id]);
    }

    public function setBanned(int $id, bool $banned): void
    {
        $this->execute('UPDATE users SET is_banned = :banned WHERE id = :id', ['banned' => (int) $banned, 'id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM users WHERE id = :id', ['id' => $id]);
    }
}
