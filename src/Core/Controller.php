<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    private const ERROR_TITLES = [403 => 'Accès refusé', 404 => 'Page introuvable'];

    public function __construct()
    {
        // Contrôle unique pour tous les formulaires : aucune action POST ne s'exécute sans jeton valide.
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Csrf::isValid($_POST[Csrf::FIELD] ?? null)) {
            $this->abort(403, 'Le formulaire a expiré. Revenez en arrière, rechargez la page et réessayez.');
        }
    }

    protected function render(string $view, array $data = [], string $layout = 'layouts/front'): void
    {
        $content = $this->capture($view, $data);

        echo $this->capture($layout, [...$data, 'content' => $content]);
    }

    protected function abort(int $code, ?string $message = null): never
    {
        http_response_code($code);
        $this->render('errors/' . $code, [
            'pageTitle' => self::ERROR_TITLES[$code] ?? 'Erreur',
            'message'   => $message,
        ], 'layouts/front');

        exit;
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $path, true, 303);

        exit;
    }

    protected function input(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    private function capture(string $view, array $data): string
    {
        extract($data, EXTR_SKIP);

        ob_start();
        require BASE_PATH . '/src/Views/' . $view . '.php';

        return (string) ob_get_clean();
    }
}
