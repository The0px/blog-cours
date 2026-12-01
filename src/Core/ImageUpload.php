<?php

declare(strict_types=1);

namespace App\Core;

use finfo;
use RuntimeException;

final class ImageUpload
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public static function isSubmitted(mixed $file): bool
    {
        return is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    /**
     * @return string Chemin relatif à public/assets/uploads/.
     * @throws RuntimeException Message affichable tel quel à l'utilisateur.
     */
    public static function store(array $file): string
    {
        if (in_array($file['error'] ?? null, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            throw new RuntimeException("L'image dépasse 2 Mo.");
        }

        if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException("L'image n'a pas pu être envoyée.");
        }

        if ($file['size'] > self::MAX_SIZE) {
            throw new RuntimeException("L'image dépasse 2 Mo.");
        }

        // Le type annoncé par le navigateur se falsifie : on lit le contenu réel du fichier.
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extension = self::TYPES[$mime] ?? null;

        if ($extension === null) {
            throw new RuntimeException("Formats acceptés : JPEG, PNG ou WebP.");
        }

        $name = bin2hex(random_bytes(16)) . '.' . $extension;

        if (!move_uploaded_file($file['tmp_name'], self::directory() . $name)) {
            throw new RuntimeException("L'image n'a pas pu être enregistrée.");
        }

        return $name;
    }

    public static function delete(?string $path): void
    {
        // Les images de démonstration sont versionnées : les garder rend schema.sql rejouable.
        if ($path === null || $path === '' || str_starts_with($path, 'fixtures/')) {
            return;
        }

        $file = self::directory() . basename($path);

        if (is_file($file)) {
            unlink($file);
        }
    }

    private static function directory(): string
    {
        return BASE_PATH . '/public/assets/uploads/';
    }
}
