<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\UserModel;

final class Auth
{
    public const STAFF = ['ADMIN', 'AUTHOR'];

    private const KEY = 'user_id';

    private static ?array $user = null;
    private static bool $loaded = false;

    /** @return array<string, mixed>|null */
    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            $id = Session::get(self::KEY);
            $user = is_int($id) ? (new UserModel())->findById($id) : null;

            // Relu en base à chaque requête : un bannissement ou un changement de rôle s'applique tout de suite.
            if ($user === null || $user['is_banned']) {
                Session::remove(self::KEY);
                $user = null;
            }

            self::$user = $user;
        }

        return self::$user;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function hasRole(string ...$roles): bool
    {
        return in_array(self::user()['role'] ?? null, $roles, true);
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        Session::set(self::KEY, (int) $user['id']);
        self::$user = null;
        self::$loaded = false;
    }

    public static function logout(): void
    {
        Session::clear();
        self::$user = null;
        self::$loaded = true;
    }
}
