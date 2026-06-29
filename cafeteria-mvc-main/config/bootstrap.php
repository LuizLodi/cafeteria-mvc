<?php

if (!defined('ROOT')) {
    define('ROOT', dirname(__DIR__));
}

require_once ROOT . '/config/env.php';
loadEnv(ROOT . '/.env');

if (env('APP_ENV', 'production') === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

require_once ROOT . '/config/Database.php';

spl_autoload_register(function (string $classe): void {
    $pastas = [
        ROOT . '/app/models/',
        ROOT . '/app/dao/',
        ROOT . '/app/controllers/',
    ];
    foreach ($pastas as $pasta) {
        $arquivo = $pasta . $classe . '.php';
        if (is_file($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});

require_once ROOT . '/app/core/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}