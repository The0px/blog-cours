<?php

declare(strict_types=1);

use App\Controllers\Admin;
use App\Controllers\ArticleController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;

// Seul endroit où l'on déclare une URL : le Router ne connaît que ce tableau.
return [
    ['GET', '/', [HomeController::class, 'index']],
    ['GET', '/article/{slug}', [ArticleController::class, 'show']],
    ['POST', '/article/{slug}/commentaires', [ArticleController::class, 'comment']],

    ['GET', '/connexion', [AuthController::class, 'loginForm']],
    ['POST', '/connexion', [AuthController::class, 'login']],
    ['POST', '/deconnexion', [AuthController::class, 'logout']],

    ['GET', '/admin', [Admin\DashboardController::class, 'index']],

    ['GET', '/admin/articles', [Admin\ArticleController::class, 'index']],
    ['GET', '/admin/articles/nouveau', [Admin\ArticleController::class, 'create']],
    ['POST', '/admin/articles', [Admin\ArticleController::class, 'store']],
    ['GET', '/admin/articles/{id}/modifier', [Admin\ArticleController::class, 'edit']],
    ['POST', '/admin/articles/{id}', [Admin\ArticleController::class, 'update']],
    ['POST', '/admin/articles/{id}/supprimer', [Admin\ArticleController::class, 'destroy']],

    ['GET', '/admin/categories', [Admin\CategoryController::class, 'index']],
    ['POST', '/admin/categories', [Admin\CategoryController::class, 'store']],
    ['POST', '/admin/categories/{id}', [Admin\CategoryController::class, 'update']],
    ['POST', '/admin/categories/{id}/supprimer', [Admin\CategoryController::class, 'destroy']],

    ['GET', '/admin/commentaires', [Admin\CommentController::class, 'index']],
    ['POST', '/admin/commentaires/{id}/statut', [Admin\CommentController::class, 'updateStatus']],
    ['POST', '/admin/commentaires/{id}/supprimer', [Admin\CommentController::class, 'destroy']],

    ['GET', '/admin/utilisateurs', [Admin\UserController::class, 'index']],
    ['POST', '/admin/utilisateurs/{id}/role', [Admin\UserController::class, 'updateRole']],
    ['POST', '/admin/utilisateurs/{id}/bannissement', [Admin\UserController::class, 'toggleBan']],
    ['POST', '/admin/utilisateurs/{id}/supprimer', [Admin\UserController::class, 'destroy']],
];
