<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\CommentModel;

final class CommentController extends AdminController
{
    public const ROLES = ['ADMIN'];
    protected const SECTION = 'comments';

    private CommentModel $comments;

    public function __construct()
    {
        parent::__construct();
        $this->comments = new CommentModel();
    }

    public function index(): void
    {
        $filter = $this->filter($_GET['statut'] ?? null);

        $this->render('admin/comments/index', [
            'pageTitle' => 'Commentaires',
            'comments'  => $this->comments->findAllForAdmin($filter),
            'counts'    => $this->comments->countByStatus(),
            'filter'    => $filter,
        ]);
    }

    public function updateStatus(string $id): void
    {
        $status = $this->input('status');

        if (!array_key_exists($status, CommentModel::STATUSES)) {
            $this->abort(404);
        }

        $this->comments->setStatus($this->find($id), $status);
        $this->redirectWith('success', 'Commentaire passé en « ' . CommentModel::STATUSES[$status] . ' ».', $this->back());
    }

    public function destroy(string $id): void
    {
        $this->comments->delete($this->find($id));
        $this->redirectWith('success', 'Commentaire supprimé.', $this->back());
    }

    private function find(string $id): int
    {
        return $this->comments->exists((int) $id) ? (int) $id : $this->abort(404);
    }

    private function filter(mixed $status): ?string
    {
        return is_string($status) && array_key_exists($status, CommentModel::STATUSES) ? $status : null;
    }

    // Revient là où l'action a été lancée : le tableau de bord ou l'onglet de filtre.
    private function back(): string
    {
        if ($this->input('from') === 'dashboard') {
            return '/admin';
        }

        $filter = $this->filter($this->input('filter'));

        return '/admin/commentaires' . ($filter === null ? '' : '?statut=' . $filter);
    }
}
