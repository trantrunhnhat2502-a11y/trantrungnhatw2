<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('farm_session');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true, 'samesite' => 'Lax'
    ]);
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string { return ($path === '') ? 'index.php' : $path; }
function go(string $path): never { header('Location: ' . $path); exit; }
function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    $sent = (string)($_POST['_csrf'] ?? '');
    if ($sent === '' || !hash_equals(csrf_token(), $sent)) { http_response_code(419); exit('Phiên biểu mẫu đã hết hạn. Hãy quay lại và thử lại.'); }
}
function flash(string $type, string $message): void { $_SESSION['_flash'][] = ['type'=>$type, 'message'=>$message]; }
function show_flashes(): void {
    foreach ($_SESSION['_flash'] ?? [] as $f) echo '<div class="alert alert-' . e($f['type']) . '">' . e($f['message']) . '</div>';
    unset($_SESSION['_flash']);
}
function logged_in(): bool { return isset($_SESSION['user']['id']); }
function require_login(): void { if (!logged_in()) { go('login.php'); } }
function require_admin(): void { require_login(); if (($_SESSION['user']['role'] ?? '') !== 'admin') { http_response_code(403); exit('Bạn không có quyền truy cập chức năng này.'); } }
function current_user(): array { return $_SESSION['user'] ?? []; }
function format_date(?string $d): string { return $d ? date('d/m/Y', strtotime($d)) : '—'; }
function money($n): string { return number_format((float)$n, 0, ',', '.') . ' đ'; }
function int_post(string $name, int $min=0): int { $v = filter_var($_POST[$name] ?? null, FILTER_VALIDATE_INT); return ($v !== false && $v >= $min) ? $v : -1; }
function valid_date(string $value): bool { $d = DateTime::createFromFormat('Y-m-d', $value); return $d && $d->format('Y-m-d') === $value; }
function page_limit(): int { return 10; }
function page_info(int $total, int $page, int $limit): array { $pages=max(1,(int)ceil($total/$limit)); return [$pages, max(0,($page-1)*$limit)]; }
function render_pagination(int $page, int $pages, string $query=''): void {
    if ($pages <= 1) return;
    echo '<nav class="pagination">';
    for ($i=1;$i<=$pages;$i++) {
        $href='?page='.$i.($query!==''?'&q='.urlencode($query):'');
        echo '<a class="'.($i===$page?'active':'').'" href="'.e($href).'">'.$i.'</a>';
    }
    echo '</nav>';
}
