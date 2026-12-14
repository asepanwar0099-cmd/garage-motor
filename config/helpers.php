<?php
declare(strict_types=1);
session_start();

function rupiah(float|int $number): string {
    return 'Rp ' . number_format((float)$number, 0, ',', '.');
}

function tanggal_id(string $date): string {
    if (!$date) return '-';
    $months = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $time = strtotime($date);
    return date('j', $time) . ' ' . $months[(int)date('n', $time)] . ' ' . date('Y', $time);
}

function base_url(string $path = ''): string {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
    $root = dirname(dirname($script));
    $root = rtrim($root, '/');
    return ($root === '' ? '' : $root) . '/' . ltrim($path, '/');
}

function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
