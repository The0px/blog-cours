<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Models\ArticleModel;
use App\Models\UserModel;

final class UserController extends AdminController
{
    public const ROLES = ['ADMIN'];
    protected const SECTION = 'users';

    private const INDEX = '/admin/utilisateurs';

    private UserModel $users;

    public function __construct()
    {
        parent::__construct();
        $this->users = new UserModel();
    }

    public function index(): void
    {
        $this->render('admin/users/index', [
            'pageTitle' => 'Utilisateurs',
            'users'     => $this->users->findAll(),
        ]);
    }

    public function updateRole(string $id): void
    {
        $user = $this->findOther($id);
        $role = $this->input('role');

        if (!array_key_exists($role, UserModel::ROLES)) {
            $this->redirectWith('danger', 'Rôle invalide.', self::INDEX);
        }

        $this->users->updateRole($user['id'], $role);
        $this->redirectWith('success', $user['username'] . ' est maintenant ' . mb_strtolower(UserModel::ROLES[$role]) . '.', self::INDEX);
    }

    public function toggleBan(string $id): void
    {
        $user = $this->findOther($id);
        $banned = !$user['is_banned'];
        $this->users->setBanned($user['id'], $banned);

        $this->redirectWith('success', $user['username'] . ($banned ? ' est banni.' : ' est réactivé.'), self::INDEX);
    }

    public function destroy(string $id): void
    {
        $user = $this->findOther($id);
        $articleCount = (new ArticleModel())->countByAuthor($user['id']);

        // La base refuse (RESTRICT) : on explique plutôt que de laisser remonter une erreur SQL.
        if ($articleCount > 0) {
            $this->redirectWith(
                'danger',
                $user['username'] . ' a écrit ' . $articleCount . ' article(s) : supprimez-les ou bannissez plutôt le compte.',
                self::INDEX
            );
        }

        $this->users->delete($user['id']);
        $this->redirectWith('success', 'Compte de ' . $user['username'] . ' supprimé.', self::INDEX);
    }

    /**
     * Interdit d'agir sur son propre compte : un administrateur ne peut ni se rétrograder, ni se bannir, ni se supprimer.
     *
     * @return array<string, mixed>
     */
    private function findOther(string $id): array
    {
        $user = $this->users->findById((int) $id) ?? $this->abort(404);

        if ($user['id'] === Auth::id()) {
            $this->redirectWith('danger', 'Vous ne pouvez pas modifier votre propre compte depuis cette page.', self::INDEX);
        }

        return $user;
    }
}
