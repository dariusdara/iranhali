<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', __DIR__);

// Storage lives outside the web root when possible (Hostinger: domains/<site>/iranhali_data)
(function () {
    $outside = dirname(ROOT) . '/iranhali_data';
    if (getenv('IRANHALI_DATA')) {
        $dir = getenv('IRANHALI_DATA');
    } elseif ((is_dir($outside) && is_writable($outside)) || (is_writable(dirname(ROOT)) && @mkdir($outside, 0755, true))) {
        $dir = $outside;
    } else {
        $dir = ROOT . '/storage';
    }
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    foreach (['uploads', 'logs'] as $sub) if (!is_dir("$dir/$sub")) @mkdir("$dir/$sub", 0755, true);
    if (!file_exists("$dir/.htaccess")) @file_put_contents("$dir/.htaccess", "Require all denied\nDeny from all\n");
    define('DATA', $dir);
})();

$config = [
    'site_name' => 'İran Halı',
    'base_url' => '', // auto-detected when empty
    'timezone' => 'Europe/Istanbul',
    'debug' => false,
];
if (file_exists(DATA . '/config.php')) $config = array_merge($config, require DATA . '/config.php');
if (file_exists(APP . '/config.local.php')) $config = array_merge($config, require APP . '/config.local.php');
$GLOBALS['config'] = $config;

date_default_timezone_set($config['timezone']);
mb_internal_encoding('UTF-8');
error_reporting(E_ALL);
ini_set('display_errors', $config['debug'] ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', DATA . '/logs/php-error.log');

if (PHP_SAPI !== 'cli') {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('ih_sess');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => $secure]);
    session_start();
}

require APP . '/lib/db.php';
require APP . '/lib/helpers.php';
require APP . '/lib/shop.php';
require APP . '/lib/upload.php';
require APP . '/lib/crm.php';

db_migrate();
