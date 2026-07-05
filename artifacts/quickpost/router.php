<?php
// Router for PHP's built-in server, emulating the app's .htaccess rewrite rules.
// The shared reverse proxy forwards requests with their full path (e.g. /quickpost/admin/login)
// without stripping the base path, so this router strips BASE_PATH before dispatching.

$basePath = getenv('BASE_PATH') ?: '';
$publicRoot = __DIR__;

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if ($basePath !== '' && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
if ($uri === '' || $uri === false) {
    $uri = '/';
}

// Serve existing static files directly (mirrors "RewriteCond %{REQUEST_FILENAME} !-f").
// We can't just `return false` here: PHP's built-in server would re-resolve the
// *original* (unstripped) REQUEST_URI against the docroot, not our rewritten $uri.
$filePath = $publicRoot . $uri;
if ($uri !== '/' && file_exists($filePath) && !is_dir($filePath)) {
    $mimeTypes = [
        'css' => 'text/css', 'js' => 'application/javascript', 'mjs' => 'application/javascript',
        'json' => 'application/json', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif', 'svg' => 'image/svg+xml', 'webp' => 'image/webp', 'ico' => 'image/x-icon',
        'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf', 'eot' => 'application/vnd.ms-fontobject',
        'mp4' => 'video/mp4', 'pdf' => 'application/pdf', 'txt' => 'text/plain', 'xml' => 'application/xml',
        'map' => 'application/json',
    ];
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    if ($ext === 'php') {
        chdir(dirname($filePath));
        require $filePath;
        return true;
    }
    header('Content-Type: ' . ($mimeTypes[$ext] ?? 'application/octet-stream'));
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    return true;
}

// Everything else goes through the front controller.
$_SERVER['SCRIPT_NAME'] = $basePath . '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $publicRoot . '/index.php';
$_SERVER['PHP_SELF'] = $basePath . '/index.php';

chdir($publicRoot);
require $publicRoot . '/index.php';
