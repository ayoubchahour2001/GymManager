<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        redirect('/auth/login');
    }
}

function requireRole(string ...$roles): void
{
    requireLogin();
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        Logger::accessDenied($_SERVER['REQUEST_URI'] ?? '/', $roles);
        http_response_code(403);
        view('errors/403');
        exit;
    }
}

function isAdmin(): bool
{
    return ($_SESSION['role'] ?? '') === 'admin';
}

function isTrainer(): bool
{
    return ($_SESSION['role'] ?? '') === 'trainer';
}

function currentUserId(): int
{
    return (int)($_SESSION['user_id'] ?? 0);
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        Logger::csrfViolation($_SERVER['REQUEST_URI'] ?? '/');
        http_response_code(403);
        die('CSRF token inválido');
    }
}

function sanitizeInput(mixed $input): string
{
    return trim(strip_tags((string)$input));
}
