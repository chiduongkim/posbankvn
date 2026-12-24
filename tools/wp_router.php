<?php
/**
 * Router for PHP built-in server supporting WordPress pretty permalinks & static files.
 */
$root = realpath(__DIR__ . '/../wordpress');
$uri  = urldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = $root . str_replace('/', DIRECTORY_SEPARATOR, $uri);

if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false; // let PHP built-in server serve static assets (images, mp4, css, js) natively
}

if (is_dir($file) && file_exists($file . DIRECTORY_SEPARATOR . 'index.php')) {
    require $file . DIRECTORY_SEPARATOR . 'index.php';
    return true;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
chdir($root);
require $root . DIRECTORY_SEPARATOR . 'index.php';
