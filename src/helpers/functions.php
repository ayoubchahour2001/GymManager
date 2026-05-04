<?php

declare(strict_types=1);

function redirect(string $path): never
{
    $base = rtrim($_ENV['APP_URL'] ?? '', '/');
    header('Location: ' . $base . $path);
    exit;
}

function view(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $file = __DIR__ . '/../views/' . $template . '.php';
    if (!file_exists($file)) {
        error_log("View not found: $file");
        http_response_code(404);
        echo '<h1>Vista no encontrada</h1>';
        return;
    }
    require $file;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function formatDate(string $datetime, string $format = 'd/m/Y H:i'): string
{
    return date($format, strtotime($datetime));
}

function timeAgo(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    return match(true) {
        $diff < 60     => 'hace un momento',
        $diff < 3600   => 'hace ' . floor($diff / 60) . ' min',
        $diff < 86400  => 'hace ' . floor($diff / 3600) . ' h',
        default        => 'hace ' . floor($diff / 86400) . ' días',
    };
}

function paginate(int $total, int $page, int $perPage = 10): array
{
    $totalPages = (int)ceil($total / $perPage);
    return [
        'total'       => $total,
        'page'        => $page,
        'per_page'    => $perPage,
        'total_pages' => $totalPages,
        'offset'      => ($page - 1) * $perPage,
        'has_prev'    => $page > 1,
        'has_next'    => $page < $totalPages,
    ];
}
