<?php
declare(strict_types=1);

final class Security
{
    public static function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
    public static function sessionStart(): void {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', '1'); ini_set('session.use_only_cookies', '1');
            ini_set('session.cookie_samesite', 'Lax'); session_start();
            if (empty($_SESSION['created'])) { $_SESSION['created'] = time(); }
            if (time() - $_SESSION['created'] > 1800) { session_regenerate_id(true); $_SESSION['created'] = time(); }
        }
    }
    public static function csrfToken(): string { self::sessionStart(); if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
    public static function validateCsrf(): bool { self::sessionStart(); return isset($_POST['csrf_token'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf_token']); }
    public static function login(array $user): void { session_regenerate_id(true); $_SESSION['user'] = ['id'=>(int)$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role'],'station_id'=>$user['station_id'] ?? null]; }
    public static function user(): ?array { self::sessionStart(); return $_SESSION['user'] ?? null; }
    public static function requireRole(array $roles): void { $user=self::user(); if (!$user || !in_array($user['role'],$roles,true)) { header('Location: /auth/login.php'); exit; } }
    public static function logout(): void { self::sessionStart(); $_SESSION=[]; if (ini_get('session.use_cookies')) { $p=session_get_cookie_params(); setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']); } session_destroy(); }
}
