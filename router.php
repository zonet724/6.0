<?php
/**
 * Router script for PHP's built-in development server.
 * Replicates Apache .htaccess rewrite rules for CodeIgniter.
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$file = __DIR__ . $uri;

if ($uri === '/favicon.ico' && !file_exists($file) && file_exists(__DIR__ . '/assets/images/icon.png')) {
    header('Content-Type: image/png');
    readfile(__DIR__ . '/assets/images/icon.png');
    return true;
}

if ($uri !== '/' && $uri !== '/index.php' && file_exists($file) && !is_dir($file)) {
    return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';
chdir(__DIR__);
require __DIR__ . '/index.php';
