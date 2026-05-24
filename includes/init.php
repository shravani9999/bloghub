<?php
/**
 * Bootstrap: session, config, autoloader, helpers.
 * Every page (and ajax endpoint, and dashboard script) begins by including this file.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

spl_autoload_register(function (string $className): void {
    $path = __DIR__ . '/../classes/' . $className . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});

require_once __DIR__ . '/functions.php';
