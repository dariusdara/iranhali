<?php
declare(strict_types=1);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
if ($path !== '/' && str_ends_with($path, '/')) $path = rtrim($path, '/');

// PHP built-in server: serve static files directly
if (PHP_SAPI === 'cli-server') {
    $file = ROOT . $path;
    if ($path !== '/' && is_file($file) && !str_starts_with($path, '/app/')) return false;
}

$routes = [];
function route(string $m, string $pattern, callable $h): void { $GLOBALS['routes'][] = [$m, $pattern, $h]; }

require APP . '/routes/public.php';
require APP . '/routes/admin.php';

foreach ($GLOBALS['routes'] as [$m, $pattern, $h]) {
    if ($m !== $method && !($m === 'GET' && $method === 'HEAD')) continue;
    $re = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#u';
    if (preg_match($re, $path, $mt)) {
        $args = array_filter($mt, 'is_string', ARRAY_FILTER_USE_KEY);
        try {
            $h(...$args);
        } catch (Throwable $e) {
            error_log($e);
            http_response_code(500);
            render('error', ['title' => 'Bir hata oluştu', 'message' => ($GLOBALS['config']['debug'] ? $e->getMessage() : 'Beklenmeyen bir hata oluştu. Lütfen daha sonra tekrar deneyin.')]);
        }
        exit;
    }
}
http_response_code(404);
render('error', ['title' => 'Sayfa bulunamadı', 'message' => 'Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.', 'seo' => seo(['title' => 'Sayfa bulunamadı', 'noindex' => true])]);
