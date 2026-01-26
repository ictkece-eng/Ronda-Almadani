<?php

namespace App\Core;

final class Csrf
{
    public static function token()
    {
        if (!isset($_SESSION['_csrf']) || !is_string($_SESSION['_csrf']) || $_SESSION['_csrf'] === '') {
            $_SESSION['_csrf'] = bin2hex(openssl_random_pseudo_bytes(16));
        }
        return $_SESSION['_csrf'];
    }

    public static function verify($token)
    {
        $expected = isset($_SESSION['_csrf']) ? $_SESSION['_csrf'] : null;
        return is_string($expected) && is_string($token) && $expected !== '' && hash_equals($expected, $token);
    }
}
