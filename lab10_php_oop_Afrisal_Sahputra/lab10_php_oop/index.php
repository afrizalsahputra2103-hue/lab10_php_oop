<?php
session_start();
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

// Deteksi baseUrl otomatis agar berjalan baik di XAMPP (/lab10_php_oop) maupun PHP Built-in Server VS Code (/)
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');

// Ambil path routing dari PATH_INFO atau REQUEST_URI
if (!empty($_SERVER["PATH_INFO"])) {
    $path = $_SERVER["PATH_INFO"];
} else {
    $uriPath = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    if ($baseUrl !== '' && strpos($uriPath, $baseUrl) === 0) {
        $uriPath = substr($uriPath, strlen($baseUrl));
    }
    $path = ($uriPath === '' || $uriPath === '/') ? '/artikel/index' : $uriPath;
}

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

// Whitelist route untuk keamanan
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Route <strong>" . htmlspecialchars($routeKey, ENT_QUOTES, 'UTF-8') . "</strong> tidak terdaftar dalam whitelist.</p>";
}

include __DIR__ . "/template/footer.php";
