<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

abstract class AdminController extends Controller
{
    /** Rôles admis : les sections sensibles restreignent cette liste à ADMIN. */
    public const ROLES = Auth::STAFF;

    /** Entrée du menu à mettre en évidence. */
    protected const SECTION = '';

    public function __construct()
    {
        if (Auth::user() === null) {
            Session::flash('warning', "Connectez-vous pour accéder à l'administration.");
            $this->redirect('/connexion');
        }

        if (!Auth::hasRole(...static::ROLES)) {
            $this->abort(403);
        }

        parent::__construct();
    }

    protected function render(string $view, array $data = [], string $layout = 'layouts/admin'): void
    {
        parent::render($view, [...$data, 'section' => static::SECTION], $layout);
    }

    protected function redirectWith(string $type, string $message, string $path): never
    {
        Session::flash($type, $message);
        $this->redirect($path);
    }
}
