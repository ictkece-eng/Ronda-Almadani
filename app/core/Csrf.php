<?php

namespace App\Core;

final class Csrf
{
    public static function token()
    {
        if (!isset($_SESSION['_csrf']) || !is_string($_SESSION['_csrf']) || $_SESSION['_csrf'] === '') {
            // Prefer cryptographically secure randomness, but keep a fallback
            // so the app doesn't fatal if openssl is unavailable.
            $bytes = '';
            if (function_exists('random_bytes')) {
                try {
                    $bytes = random_bytes(16);
                } catch (\Exception $e) {
                    $bytes = '';
                }
            }
            if ($bytes === '' && function_exists('openssl_random_pseudo_bytes')) {
                $b = openssl_random_pseudo_bytes(16);
                if (is_string($b)) {
                    $bytes = $b;
                }
            }
            if ($bytes === '') {
                // Last resort fallback (not cryptographically strong)
                $bytes = '';
                for ($i = 0; $i < 16; $i++) {
                    $bytes .= chr(mt_rand(0, 255));
                }
            }
            $_SESSION['_csrf'] = bin2hex($bytes);
        }
        return $_SESSION['_csrf'];
    }

    public static function verify($token)
    {
        $expected = isset($_SESSION['_csrf']) ? $_SESSION['_csrf'] : null;
        return is_string($expected) && is_string($token) && $expected !== '' && hash_equals($expected, $token);
    }
}
