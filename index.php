<?php
declare(strict_types=1);
// PHP built-in dev server: let it serve static files itself
if (PHP_SAPI === 'cli-server') {
    $f = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($f) && !str_contains($f, '/app/')) return false;
}
require __DIR__ . '/app/bootstrap.php';
require APP . '/router.php';
