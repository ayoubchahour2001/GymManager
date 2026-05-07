<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/config/app.php';

// ─── HTTP logging middleware ─────────────────────────────
// Runs after the response is sent so the real status code is captured
register_shutdown_function(static function (): void {
    Logger::logRequest(http_response_code() ?: 200);
    Logger::fatalShutdown();
});

// ─── Router simple ──────────────────────────────────────
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Eliminar base URL si aplica
$basePath = rtrim(parse_url($_ENV['APP_URL'] ?? '', PHP_URL_PATH) ?? '', '/');
if ($basePath && str_starts_with($uri, $basePath)) {
    $uri = substr($uri, strlen($basePath));
}
$uri = '/' . trim($uri, '/');
if ($uri === '') $uri = '/';

// ─── Rutas ──────────────────────────────────────────────
$routes = [
    'GET' => [
        '/'                  => fn() => require __DIR__ . '/landing.php',
        '/auth/login'        => fn() => (new AuthController())->showLogin(),
        '/auth/register'     => fn() => (new AuthController())->showRegister(),
        '/auth/logout'       => fn() => (new AuthController())->logout(),
        '/dashboard'         => fn() => (new DashboardController())->index(),
        '/classes'           => fn() => (new ClassController())->index(),
        '/classes/create'    => fn() => (new ClassController())->create(),
        '/classes/edit'      => fn() => (new ClassController())->edit((int)($_GET['id'] ?? 0)),
        '/reservations'      => fn() => (new ReservationController())->index(),
        '/users'             => fn() => (new UserController())->index(),
        '/users/edit'        => fn() => (new UserController())->edit((int)($_GET['id'] ?? 0)),
        '/users/profile'     => fn() => (new UserController())->profile(),
        '/payments'          => fn() => (new PaymentController())->index(),
        '/checkout'          => fn() => (new CheckoutController())->show(),
        '/trainers'          => fn() => (new TrainerController())->index(),
        '/trainers/create'   => fn() => (new TrainerController())->create(),
        '/trainers/edit'     => fn() => (new TrainerController())->edit((int)($_GET['id'] ?? 0)),
    ],
    'POST' => [
        '/auth/login'             => fn() => (new AuthController())->login(),
        '/auth/register'          => fn() => (new AuthController())->register(),
        '/classes/store'          => fn() => (new ClassController())->store(),
        '/classes/update'         => fn() => (new ClassController())->update((int)($_POST['id'] ?? 0)),
        '/classes/delete'         => fn() => (new ClassController())->delete((int)($_POST['id'] ?? 0)),
        '/reservations/store'     => fn() => (new ReservationController())->store(),
        '/reservations/cancel'    => fn() => (new ReservationController())->cancel((int)($_POST['id'] ?? 0)),
        '/users/update'           => fn() => (new UserController())->update((int)($_POST['id'] ?? 0)),
        '/users/delete'           => fn() => (new UserController())->delete((int)($_POST['id'] ?? 0)),
        '/payments/store'         => fn() => (new PaymentController())->store(),
        '/checkout/process'       => fn() => (new CheckoutController())->process(),
        '/trainers/store'         => fn() => (new TrainerController())->store(),
        '/trainers/update'        => fn() => (new TrainerController())->update((int)($_POST['id'] ?? 0)),
        '/trainers/delete'        => fn() => (new TrainerController())->delete((int)($_POST['id'] ?? 0)),
    ],
];

$handler = $routes[$method][$uri] ?? null;
if ($handler) {
    $handler();
} else {
    http_response_code(404);
    view('errors/404');
}
