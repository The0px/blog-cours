<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function formatDate(?string $date, string $pattern = 'd MMMM yyyy'): string
{
    if ($date === null) {
        return '';
    }

    $formatter = new IntlDateFormatter('fr_FR', IntlDateFormatter::NONE, IntlDateFormatter::NONE, null, null, $pattern);

    return (string) $formatter->format(new DateTimeImmutable($date));
}

function readingTime(string $text): int
{
    $words = preg_split('/\s+/u', trim(strip_tags($text)), -1, PREG_SPLIT_NO_EMPTY) ?: [];

    return max(1, (int) ceil(count($words) / 200));
}

// "1 article", "4 articles", "0 article" : en français, zéro reste au singulier.
function plural(int $count, string $singular, string $plural): string
{
    return $count . ' ' . ($count > 1 ? $plural : $singular);
}

function upload(?string $path): ?string
{
    return $path === null || $path === '' ? null : '/assets/uploads/' . $path;
}

/** @return list<string> Paragraphes séparés par une ligne vide. */
function paragraphs(string $text): array
{
    return preg_split('/\R{2,}/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
}

/** @return array<string, mixed>|null */
function currentUser(): ?array
{
    return \App\Core\Auth::user();
}

function canAccessAdmin(): bool
{
    return \App\Core\Auth::hasRole(...\App\Core\Auth::STAFF);
}

/** @param class-string<\App\Controllers\Admin\AdminController> $controller */
function canOpen(string $controller): bool
{
    return \App\Core\Auth::hasRole(...$controller::ROLES);
}

/** @return list<array{type: string, message: string}> */
function flashes(): array
{
    return \App\Core\Session::pullFlashes();
}

function csrfField(): string
{
    return '<input type="hidden" name="' . \App\Core\Csrf::FIELD . '" value="' . e(\App\Core\Csrf::token()) . '">';
}

/** Bouton seul dans un formulaire POST protégé : déconnexion, suppression, changement de statut… */
function postButton(string $action, string $label, string $class, ?string $confirm = null, array $fields = []): string
{
    $html = '<form class="inline-form" method="post" action="' . e($action) . '"'
        . ($confirm === null ? '' : ' data-confirm="' . e($confirm) . '"') . '>' . csrfField();

    foreach ($fields as $name => $value) {
        $html .= '<input type="hidden" name="' . e((string) $name) . '" value="' . e((string) $value) . '">';
    }

    return $html . '<button type="submit" class="' . e($class) . '">' . e($label) . '</button></form>';
}

/** Point de couleur suivi du libellé : la couleur ne porte jamais seule l'information. */
function statusMark(string $label, string $tone): string
{
    return '<span class="status status--' . e($tone) . '">' . e($label) . '</span>';
}
