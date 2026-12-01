<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\UserModel;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        $retour = $this->safeReturn($_GET['retour'] ?? null);

        if (Auth::user() !== null) {
            $this->redirect($retour ?? $this->homeFor());
        }

        $this->render('front/login', ['pageTitle' => 'Connexion', 'email' => '', 'error' => null, 'retour' => $retour]);
    }

    public function login(): void
    {
        $email = $this->input('email');
        $password = $_POST['password'] ?? '';
        $user = $email === '' ? null : (new UserModel())->findByEmail($email);

        // Même message pour un email inconnu ou un mauvais mot de passe : on ne révèle pas quels comptes existent.
        $error = match (true) {
            $user === null || !is_string($password) || !password_verify($password, $user['password'])
                => 'Adresse e-mail ou mot de passe incorrect.',
            (bool) $user['is_banned'] => 'Ce compte est suspendu.',
            default => null,
        };

        if ($error !== null) {
            http_response_code(422);
            $this->render('front/login', [
                'pageTitle' => 'Connexion',
                'email'     => $email,
                'error'     => $error,
                'retour'    => $this->safeReturn($this->input('retour')),
            ]);

            return;
        }

        Auth::login($user);
        Session::flash('success', 'Bonjour ' . $user['username'] . ', vous êtes connecté.');
        $this->redirect($this->safeReturn($this->input('retour')) ?? $this->homeFor());
    }

    public function logout(): void
    {
        Auth::logout();
        Session::flash('success', 'Vous êtes déconnecté.');
        $this->redirect('/');
    }

    // Uniquement un chemin de ce site : "//autre-site.fr" ou une URL complète ouvriraient une redirection vers l'extérieur.
    private function safeReturn(mixed $path): ?string
    {
        return is_string($path) && preg_match('#^/(?![/\\\\])#', $path) === 1 ? $path : null;
    }

    private function homeFor(): string
    {
        return Auth::hasRole(...Auth::STAFF) ? '/admin' : '/';
    }
}
