<?php
declare(strict_types=1);
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function post(string $key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function valid_csrf(): bool { return hash_equals(csrf(), post('csrf')); }
function redirect(string $path): never { header('Location: '.$path, true, 303); exit; }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function get_flash(): string { $m = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $m; }
function account_store(callable $fn): mixed {
    $dir = __DIR__.'/../storage';
    if (!is_dir($dir) && !mkdir($dir, 0700, true)) throw new RuntimeException('Storage unavailable');
    // The lock serializes read/write operations, including duplicate email checks.
    $lock = fopen($dir.'/users.lock', 'c');
    if (!$lock) throw new RuntimeException('Storage unavailable');
    try {
        if (!flock($lock, LOCK_EX)) throw new RuntimeException('Lock unavailable');
        $file = $dir.'/users.json';
        $raw = is_file($file) ? file_get_contents($file) : '[]';
        if ($raw === false) throw new RuntimeException('Read failed');
        $users = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($users)) throw new RuntimeException('Invalid storage');
        $before = $users;
        $result = $fn($users);
        if ($users !== $before) {
            $tmp = tempnam($dir, 'users-');
            if ($tmp === false) throw new RuntimeException('Write failed');
            try {
                if (file_put_contents($tmp, json_encode($users, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)) === false || !rename($tmp, $file)) throw new RuntimeException('Write failed');
                chmod($file, 0600);
            } finally { if (is_file($tmp)) unlink($tmp); }
        }
        return $result;
    } finally { flock($lock, LOCK_UN); fclose($lock); }
}
function field_error(array $errors, string $key): void {
    if (isset($errors[$key])) echo '<p class="field-error" id="'.e($key).'-error">'.e($errors[$key]).'</p>';
}
function error_attrs(array $errors, string $key): string {
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="'.e($key).'-error"' : '';
}
