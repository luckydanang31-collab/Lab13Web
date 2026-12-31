<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

class Database {
    public mysqli $conn;
    public function __construct() {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(getenv('DB_HOST') ?: 'localhost', getenv('DB_USER') ?: 'root',
            getenv('DB_PASS') ?: '', getenv('DB_NAME') ?: 'lab10web');
        $this->conn->set_charset('utf8mb4');
    }
}
$db = new Database();

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function require_login($base = '') {
    if (empty($_SESSION['user'])) { header("Location: {$base}login.php"); exit; }
    header('Cache-Control: no-store');
}
function require_admin() {
    if (($_SESSION['user']['role'] ?? '') !== 'admin') { http_response_code(403); exit('Akses ditolak.'); }
}
function csrf() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function check_csrf() {
    if (!hash_equals(csrf(), $_POST['csrf'] ?? '')) { http_response_code(403); exit('Token tidak valid.'); }
}
function page_top($title, $base = '') {
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' - Lab10Web</title><link rel="icon" href="data:,"><link rel="stylesheet" href="'.$base.'assets/css/style.css"></head><body><header><strong>Lab10Web</strong>';
    if (!empty($_SESSION['user'])) echo '<nav><a href="'.$base.'index.php">Dashboard</a> <a href="'.$base.'module/artikel/index.php">Daftar Artikel</a> <a href="'.$base.'logout.php">Logout</a></nav>';
    echo '</header><main>';
}
function page_bottom() { echo '</main></body></html>'; }
