<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function flash(?string $type = null, ?string $message = null)
{
    if ($type && $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        return null;
    }
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function selected($actual, $expected): string
{
    return (string)$actual === (string)$expected ? 'selected' : '';
}

function checked($actual, $expected): string
{
    return (string)$actual === (string)$expected ? 'checked' : '';
}

function badge_class(string $status): string
{
    return match ($status) {
        'Bekerja', 'Diterima', 'Aktif', 'Selesai', 'Open' => 'text-bg-success',
        'Mencari Kerja', 'Interview', 'Diproses', 'Pending', 'Follow Up' => 'text-bg-warning',
        'Wirausaha', 'Kontrak' => 'text-bg-primary',
        'Ditolak', 'Closed', 'Tidak Aktif' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
}

function rupiah($number): string
{
    if ($number === null || $number === '') {
        return '-';
    }
    return 'Rp ' . number_format((float)$number, 0, ',', '.');
}

function date_id($date): string
{
    if (!$date || $date === '0000-00-00') {
        return '-';
    }
    return date('d M Y', strtotime($date));
}

function post_value(string $key, $default = null)
{
    return $_POST[$key] ?? $default;
}

function null_if_empty($value)
{
    return $value === '' ? null : $value;
}

function excerpt($text, int $limit = 90): string
{
    $text = trim((string)($text ?? ''));
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $limit, strlen($text) > $limit ? '...' : '', 'UTF-8');
    }
    return strlen($text) > $limit ? substr($text, 0, $limit) . '...' : $text;
}
