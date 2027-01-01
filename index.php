<?php
session_start();
require __DIR__ . '/class/Database.php';
require __DIR__ . '/class/Artikel.php';

define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $to): never { header('Location: ' . BASE . $to); exit; }
function input(string $key, array $src): string { return is_string($src[$key] ?? null) ? trim($src[$key]) : ''; }
function isAdmin(): bool { return ($_SESSION['user']['role'] ?? '') === 'admin'; }
function view(string $file, array $data = []): void
{
    extract($data);
    require __DIR__ . '/template/header.php';
    require __DIR__ . "/module/$file.php";
    require __DIR__ . '/template/footer.php';
}

// ---------- Routing ----------
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = trim(substr($path, strlen(BASE)), '/');
[$a, $b, $id] = array_pad(explode('/', $path), 3, null);
$route = $a ?: 'artikel';
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST' && !hash_equals($_SESSION['csrf'], input('csrf', $_POST))) {
    http_response_code(403);
    exit('Token tidak valid. Muat ulang halaman.');
}

if ($route !== 'login' && empty($_SESSION['user'])) {
    if ($route === 'api') {
        http_response_code(401);
        header('Content-Type: application/json');
        exit(json_encode(['success' => false, 'message' => 'Silakan login.']));
    }
    redirect('/login');
}

try {
    $db = new Database(require __DIR__ . '/config.php');
    $artikel = new Artikel($db);

    if ($route === 'login') {
        require __DIR__ . '/module/auth/login.php';
    } elseif ($route === 'logout' && $method === 'POST') {
        $_SESSION = [];
        session_destroy();
        redirect('/login');
    } elseif ($route === 'api' && $b === 'artikel') {
        require __DIR__ . '/api/artikel-list.php';
    } elseif ($route === 'artikel' && !$b) {
        view('artikel/index');
    } elseif ($route === 'artikel' && in_array($b, ['tambah', 'ubah', 'hapus'], true)) {
        if (!isAdmin()) {
            http_response_code(403);
            exit('Akses ditolak: khusus admin.');
        }
        require __DIR__ . '/module/artikel/' . ($b === 'hapus' ? 'hapus' : 'form') . '.php';
    } else {
        http_response_code(404);
        echo 'Halaman tidak ditemukan.';
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    echo 'Terjadi kesalahan pada server.';
}
