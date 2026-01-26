<?php

namespace App\Core;

abstract class Controller
{
    /**
     * @param array<string,mixed> $data
     */
    protected function view($view, array $data = [])
    {
        View::render($view, $data);
    }

    protected function redirect($path)
    {
        $base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
        if (is_string($path) && strlen($path) > 0 && $path[0] === '/') {
            $path = $base . $path;
        }
        http_response_code(302);
        header('Location: ' . $path);
        exit;
    }
}
