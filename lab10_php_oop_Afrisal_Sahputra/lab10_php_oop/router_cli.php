<?php
// Router khusus untuk menjalankan aplikasi langsung via terminal VS Code:
// php -S localhost:8000 router_cli.php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false; // Layani file statis (CSS, file latihan/*.php) secara langsung
}
require_once __DIR__ . '/index.php';
