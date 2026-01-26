<?php

require_once __DIR__ . '/../app/core/Env.php';

\App\Core\Env::load(__DIR__ . '/../.env');

date_default_timezone_set(\App\Core\Env::get('APP_TIMEZONE', 'Asia/Jakarta'));

$debug = filter_var(\App\Core\Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL);
if ($debug) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

$sessionName = \App\Core\Env::get('SESSION_NAME', 'RONDA_SESSION');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name($sessionName);
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Flash.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Csrf.php';
require_once __DIR__ . '/../app/core/View.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/core/Controller.php';
