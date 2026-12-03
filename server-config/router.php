<?php

$publicPath = getcwd();
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

if ($uri !== '/' && file_exists($publicPath . $uri) && is_file($publicPath . $uri)) {
    $file = $publicPath . $uri;
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mimes = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'css'  => 'text/css; charset=UTF-8',
        'js'   => 'application/javascript; charset=UTF-8',
    ];

    if (isset($mimes[$ext])) {
        $mtime = filemtime($file);
        $etag = '"' . md5($file . $mtime . filesize($file)) . '"';

        header('Content-Type: ' . $mimes[$ext]);
        header('Cache-Control: public, max-age=86400');
        header('ETag: ' . $etag);
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');

        if (
            (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag)
        ) {
            http_response_code(304);
            exit;
        }

        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    }

    return false;
}

require_once $publicPath . '/index.php';
