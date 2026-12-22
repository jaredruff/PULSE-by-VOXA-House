<?php
// Router for PHP's built-in server, emulating the app's .htaccess rewrite rules.
// The shared reverse proxy forwards requests with their full path (e.g. /quickpost/admin/login)
// without stripping the base path, so this router strips BASE_PATH before dispatching.

$basePath = getenv('BASE_PATH') ?: '';
$publicRoot = __DIR__;

$rawUri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Symfony's Request::getBaseUrl() fails to strip the base path when the raw
// request path is *exactly* the base path with no trailing slash (e.g.
// "/quickpost" with SCRIPT_NAME "/quickpost/index.php") - it falls back to
// treating the whole thing as PATH_INFO, which then 404s because no route
// matches "/quickpost" itself (only "/"). Redirect to the trailing-slash
// form so this always lands on the app's actual root route.
if ($basePath !== '' && $rawUri === $basePath) {
    $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
    header('Location: ' . $basePath . '/' . ($query ? '?' . $query : ''), true, 301);
    exit;
}

$uri = $rawUri;
if ($basePath !== '' && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
if ($uri === '' || $uri === false) {
    $uri = '/';
}

// Security guard: never serve app internals straight from disk.
// Blocks /application/ (.env with APP_KEY, logs, SQLite DB, vendor code),
// /scripts, /docs, dotfiles, path traversal, backups/config/data files outside
// /assets and /public, and any PHP file other than the root entry files.
$guardUri = strtolower(preg_replace('#/+#', '/', str_replace('\\', '/', $uri)));
$guardIsPublicAsset = (bool) preg_match('#^/(assets|public)/#', $guardUri);
if (
    strpos($guardUri, '..') !== false
    || strpos($guardUri, "\0") !== false
    || preg_match('#^/(application|scripts|docs|node_modules|vendor)(/|$)#', $guardUri)
    || (preg_match('#/\.#', $guardUri) && strpos($guardUri, '/.well-known/') !== 0)
    || (!$guardIsPublicAsset && preg_match('#\.(env|log|sqlite3?|db|sh|md|ini|toml|lock|sql|bak|old|orig|swp|zip|tar|gz|tgz|yml|yaml|dist)$#', $guardUri))
    || (preg_match('#\.(php\d?|phtml|phar)$#', $guardUri) && !in_array($guardUri, ['/index.php', '/pulse-preview.php'], true) && !preg_match('#^/assets/presets/[a-z0-9_-]+/css/color\.php$#', $guardUri))
) {
    http_response_code(404);
    header('Content-Type: text/plain');
    echo 'Not Found';
    return true;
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
    // All versioned static assets get a 1-year immutable cache.
    // HTML is never served here — it goes through Laravel's front controller.
    header('Cache-Control: public, max-age=31536000, immutable');
    readfile($filePath);
    return true;
}

// Everything else goes through the front controller.
$_SERVER['SCRIPT_NAME'] = $basePath . '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $publicRoot . '/index.php';
$_SERVER['PHP_SELF'] = $basePath . '/index.php';

chdir($publicRoot);
require $publicRoot . '/index.php';
