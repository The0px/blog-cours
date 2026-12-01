<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\CommentModel;
use App\Models\UserModel;

final class DashboardController extends AdminController
{
    protected const SECTION = 'dashboard';

    public function index(): void
    {
        $comments = new CommentModel();
        $canModerate = Auth::hasRole(...CommentController::ROLES);

        $this->render('admin/dashboard', [
            'pageTitle'   => 'Tableau de bord',
            'articles'    => (new ArticleModel())->countByStatus(),
            'comments'    => $comments->countByStatus(),
            'users'       => (new UserModel())->count(),
            'categories'  => (new CategoryModel())->count(),
            // Un auteur ne voit que ses propres articles, comme dans la liste complète.
            'latest'      => (new ArticleModel())->findAllForAdmin(Auth::hasRole('ADMIN') ? null : Auth::id(), 5),
            'pending'     => $canModerate ? $comments->findAllForAdmin('pending', 5) : [],
            'canModerate' => $canModerate,
        ]);
    }
}
