<?php
declare(strict_types=1);

session_start();

define('APP_NAME', 'LOYALBOX');
// Detect the application's URL path automatically (works in WAMP subfolders).
$appRoot = realpath(dirname(__DIR__));
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
$baseUrl = '';
if ($appRoot && $docRoot && strpos($appRoot, $docRoot) === 0) {
    $baseUrl = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
}
define('BASE_URL', rtrim($baseUrl, '/'));

$env = [];
$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) continue;
        $parts = explode('=', $line, 2);
        $key = $parts[0];
        $value = $parts[1];
        $env[trim($key)] = trim($value, " \t\n\r\0\x0B\"'");
    }
}
function env_value(string $key, string $default = ''): string {
    global $env;
    return $env[$key] ?? $default;
}
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $host = env_value('DB_HOST', '127.0.0.1');
    $port = env_value('DB_PORT', '3306');
    $name = env_value('DB_NAME', 'loyalbox');
    $user = env_value('DB_USER', 'root');
    $pass = env_value('DB_PASS', '');
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path) { header('Location: ' . BASE_URL . $path); exit; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf'] ?? '';
        if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
            http_response_code(419); exit('Invalid request token. Refresh the page and try again.');
        }
    }
}
function flash(string $type, string $message) { $_SESSION['flash'] = ['type'=>$type, 'message'=>$message]; }
function get_flash() { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function current_user() { return $_SESSION['user'] ?? null; }
function require_login() { if (!current_user()) redirect('/login.php'); }
function require_admin() {
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') { http_response_code(403); exit('Access denied.'); }
}
function login_user(array $user) {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id'=>(int)$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']];
}
function points_balance(int $userId): int {
    $q = db()->prepare('SELECT COALESCE(SUM(points_delta),0) FROM point_transactions WHERE user_id=?');
    $q->execute([$userId]); return (int)$q->fetchColumn();
}
function log_security($userId, string $event, string $detail = '') {
    $q = db()->prepare('INSERT INTO security_events(user_id,event_type,detail,ip_address,created_at) VALUES(?,?,?,?,NOW())');
    $q->execute([$userId, $event, substr($detail,0,500), $_SERVER['REMOTE_ADDR'] ?? 'unknown']);
}
function page_header(string $title) {
    $u = current_user(); $f = get_flash();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).' · LOYALBOX</title><link rel="stylesheet" href="'.BASE_URL.'/assets/style.css"></head><body>';
    echo '<header class="topbar"><a class="brand" href="'.BASE_URL.'/index.php"><span class="brand-mark">L</span> LOYALBOX</a><nav>';
    if ($u) {
        echo '<a href="'.BASE_URL.'/dashboard.php">Dashboard</a>';
        if ($u['role']==='admin') echo '<a href="'.BASE_URL.'/admin/index.php">Admin</a>';
        echo '<a href="'.BASE_URL.'/logout.php">Logout</a>';
    } else echo '<a href="'.BASE_URL.'/login.php">Login</a><a class="nav-cta" href="'.BASE_URL.'/register.php">Create account</a>';
    echo '</nav></header><main class="container">';
    if ($f) echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';
}
function page_footer() { echo '</main><footer>LOYALBOX · Customer Loyalty Rewards System</footer><script src="'.BASE_URL.'/assets/app.js"></script></body></html>'; }
