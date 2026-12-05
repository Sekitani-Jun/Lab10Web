<?php
ob_start();
session_start();

define('ROOT_PATH', __DIR__);

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host     = $_SERVER['HTTP_HOST'];
$baseDir  = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
define('BASE_URL', $protocol . $host . $baseDir . '/');

// Memuat helper dan Class Library OOP dari folder modules/oop/
require_once ROOT_PATH . '/helpers/functions.php';
require_once ROOT_PATH . '/modules/oop/Database.php';
require_once ROOT_PATH . '/modules/oop/Form.php';

// Whitelist rute yang diizinkan (Route => File Target)
$routes = [
    'home'            => 'views/dashboard.php',
    'dashboard'       => 'views/dashboard.php',
    'profil'          => 'views/profil.php',
    'kontak'          => 'views/kontak.php',
    'login'           => 'views/login.php',
    'logout'          => 'views/logout.php',
    'oop'             => 'modules/oop/latihan.php',
    'pengayaan'       => 'modules/oop/pengayaan.php',
    'kategori'        => 'modules/kategori/index.php',
    'kategori/index'  => 'modules/kategori/index.php',
    'kategori/tambah' => 'modules/kategori/tambah.php',
    'kategori/ubah'   => 'modules/kategori/ubah.php',
    'barang'          => 'modules/barang/list.php',
    'barang/list'     => 'modules/barang/list.php',
    'barang/add'      => 'modules/barang/add.php',
    'barang/edit'     => 'modules/barang/edit.php',
    'barang/delete'   => 'modules/barang/delete.php',
];

// Rute modul yang hanya dapat diakses setelah pengguna login
$protectedRoutes = [
    'barang',
    'barang/list',
    'barang/add',
    'barang/edit',
    'barang/delete',
];

// Parsing parameter URL dari .htaccess tanpa menggunakannya langsung sebagai path file
$rawUrl   = isset($_GET['url']) ? trim($_GET['url'], '/') : '';
$segments = $rawUrl !== '' ? explode('/', filter_var($rawUrl, FILTER_SANITIZE_URL)) : [];

if (empty($segments)) {
    $routeKey = 'home';
} elseif (count($segments) >= 2) {
    $routeKey = $segments[0] . '/' . $segments[1];
    // Mendukung parameter ID pada clean URL, misalnya: kategori/ubah/1 atau barang/edit/5
    if (isset($segments[2]) && !isset($_GET['id'])) {
        $_GET['id'] = $segments[2];
    }
} else {
    $routeKey = $segments[0];
}

// Pembatasan akses untuk modul terproteksi
if (in_array($routeKey, $protectedRoutes, true) && !isLoggedIn()) {
    setFlash('error', 'Akses dibatasi! Silakan login terlebih dahulu untuk membuka modul Data Barang.');
    header('Location: ' . base_url('login'));
    exit;
}

// Validasi rute terhadap whitelist
if (array_key_exists($routeKey, $routes) && file_exists(ROOT_PATH . '/' . $routes[$routeKey])) {
    $currentRoute = $routeKey;
    $targetFile   = ROOT_PATH . '/' . $routes[$routeKey];
} else {
    http_response_code(404);
    $currentRoute = '404';
    $targetFile   = ROOT_PATH . '/views/404.php';
}

// Render layout utama secara konsisten
require_once ROOT_PATH . '/views/header.php';
require_once ROOT_PATH . '/views/sidebar.php';
require_once $targetFile;
require_once ROOT_PATH . '/views/footer.php';

ob_end_flush();
ob_end_flush();
