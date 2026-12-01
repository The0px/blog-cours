<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ArticleModel;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('front/home', [
            'articles' => (new ArticleModel())->findLatestPublished(6),
        ]);
    }
}
