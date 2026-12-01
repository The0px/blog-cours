<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public const FIELD = '_csrf';

    public static function token(): string
    {
        $token = Session::get(self::FIELD);

        if (!is_string($token)) {
            $token = bin2hex(random_bytes(32));
            Session::set(self::FIELD, $token);
        }

        return $token;
    }

    public static function isValid(mixed $token): bool
    {
        return is_string($token) && hash_equals(self::token(), $token);
    }
}
