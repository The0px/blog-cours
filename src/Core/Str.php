<?php

declare(strict_types=1);

namespace App\Core;

final class Str
{
    public const SLUG_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    // "Sécurité & PHP" devient "securite-php".
    public static function slug(string $text): string
    {
        $ascii = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text) ?: '';

        return trim((string) preg_replace('/[^a-z0-9]+/', '-', $ascii), '-');
    }
}
