<?php

declare(strict_types=1);

/**
 * Logger — multi-channel, daily-rotating, sensitive-data-masking
 *
 * Channels : app | http | auth | db | security
 * Levels   : DEBUG(10) < INFO(20) < WARNING(30) < ERROR(40)
 * Format   : [timestamp] [LEVEL] [channel ] req:id u:id(role) message {json_context}
 * Rotation : logs/YYYY-MM-DD/{channel}.log  (one dir per day, auto-created)
 * Config   : LOG_LEVEL, LOG_PATH  (env vars)
 */
final class Logger
{
    // ── Level constants ───────────────────────────────────────
    const DEBUG   = 10;
    const INFO    = 20;
    const WARNING = 30;
    const ERROR   = 40;

    const LEVEL_LABEL = [
        self::DEBUG   => 'DEBUG',
        self::INFO    => 'INFO ',
        self::WARNING => 'WARN ',
        self::ERROR   => 'ERROR',
    ];

    // ── Channel constants ─────────────────────────────────────
    const CH_APP      = 'app';
    const CH_HTTP     = 'http';
    const CH_AUTH     = 'auth';
    const CH_DB       = 'db';
    const CH_SECURITY = 'security';

    // ── State ─────────────────────────────────────────────────
    private static string $basePath  = '';
    private static int    $minLevel  = self::INFO;
    private static string $requestId = '';
    private static float  $bootTime  = 0.0;

    /** Keys whose values are redacted from context arrays */
    private static array $sensitiveKeys = [
        'password', 'password_hash', 'passwd', 'pass',
        'token', 'csrf_token', 'api_key', 'secret',
        'authorization', 'card_number', 'cvv', 'pin', 'ssn',
    ];

    // ── Initialization ────────────────────────────────────────

    public static function init(): void
    {
        // Use !empty() so LOG_PATH='' (empty in .env) falls back to the project /logs dir.
        // The ?? operator alone does NOT handle empty strings — only null.
        $envPath = trim((string)($_ENV['LOG_PATH'] ?? ''));
        $base    = $envPath !== '' ? $envPath : dirname(__DIR__, 2) . '/logs';
        self::$basePath  = rtrim($base, '/\\');
        self::$requestId = bin2hex(random_bytes(4));
        self::$bootTime  = $_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true);

        self::$minLevel = match (strtoupper((string)($_ENV['LOG_LEVEL'] ?? 'INFO'))) {
            'DEBUG'            => self::DEBUG,
            'WARNING', 'WARN'  => self::WARNING,
            'ERROR'            => self::ERROR,
            default            => self::INFO,
        };
    }

    // ── Generic logging API ───────────────────────────────────

    public static function debug(string $channel, string $message, array $ctx = []): void
    {
        self::write(self::DEBUG, $channel, $message, $ctx);
    }

    public static function info(string $channel, string $message, array $ctx = []): void
    {
        self::write(self::INFO, $channel, $message, $ctx);
    }

    public static function warning(string $channel, string $message, array $ctx = []): void
    {
        self::write(self::WARNING, $channel, $message, $ctx);
    }

    public static function error(string $channel, string $message, array $ctx = []): void
    {
        self::write(self::ERROR, $channel, $message, $ctx);
    }

    // ── HTTP request logging ──────────────────────────────────

    /**
     * Log the completed HTTP request. Call from a register_shutdown_function so the
     * real http_response_code() is available.
     */
    public static function logRequest(int $status): void
    {
        $ms      = round((microtime(true) - self::$bootTime) * 1000, 2);
        $method  = $_SERVER['REQUEST_METHOD'] ?? '-';
        $uri     = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
        $query   = $_SERVER['QUERY_STRING'] ?? '';
        $ip      = self::clientIp();
        $ua      = substr($_SERVER['HTTP_USER_AGENT'] ?? '-', 0, 150);
        $referer = $_SERVER['HTTP_REFERER'] ?? '-';

        $level = match (true) {
            $status >= 500 => self::ERROR,
            $status >= 400 => self::WARNING,
            default        => self::INFO,
        };

        self::write($level, self::CH_HTTP, sprintf(
            '%s %s%s %d %sms',
            $method,
            $uri,
            $query !== '' ? '?' . $query : '',
            $status,
            $ms
        ), [
            'ip'      => $ip,
            'ua'      => $ua,
            'referer' => $referer !== '-' ? $referer : null,
        ]);
    }

    // ── Auth event helpers ────────────────────────────────────

    public static function loginSuccess(int $userId, string $email, string $role): void
    {
        self::info(self::CH_AUTH, 'LOGIN_SUCCESS', [
            'user_id' => $userId,
            'email'   => self::maskEmail($email),
            'role'    => $role,
            'ip'      => self::clientIp(),
        ]);
    }

    public static function loginFailed(string $email): void
    {
        self::warning(self::CH_AUTH, 'LOGIN_FAILED', [
            'email' => self::maskEmail($email),
            'ip'    => self::clientIp(),
            'ua'    => substr($_SERVER['HTTP_USER_AGENT'] ?? '-', 0, 100),
        ]);
    }

    public static function logout(int $userId, string $role): void
    {
        self::info(self::CH_AUTH, 'LOGOUT', [
            'user_id' => $userId,
            'role'    => $role,
            'ip'      => self::clientIp(),
        ]);
    }

    public static function registered(int $userId, string $email, string $role): void
    {
        self::info(self::CH_AUTH, 'REGISTER', [
            'user_id' => $userId,
            'email'   => self::maskEmail($email),
            'role'    => $role,
            'ip'      => self::clientIp(),
        ]);
    }

    // ── Security event helpers ────────────────────────────────

    public static function csrfViolation(string $uri): void
    {
        self::warning(self::CH_SECURITY, 'CSRF_VIOLATION', [
            'uri'     => $uri,
            'ip'      => self::clientIp(),
            'user_id' => $_SESSION['user_id'] ?? null,
        ]);
    }

    public static function accessDenied(string $uri, array $requiredRoles): void
    {
        self::warning(self::CH_SECURITY, 'ACCESS_DENIED', [
            'uri'            => $uri,
            'required_roles' => $requiredRoles,
            'user_role'      => $_SESSION['role']    ?? 'guest',
            'user_id'        => $_SESSION['user_id'] ?? null,
            'ip'             => self::clientIp(),
        ]);
    }

    // ── Database event helpers ────────────────────────────────

    public static function dbConnectionFailed(string $error): void
    {
        self::error(self::CH_DB, 'DB_CONNECTION_FAILED', [
            'host'  => $_ENV['DB_HOST'] ?? 'unknown',
            'error' => $error,
        ]);
    }

    public static function dbQueryError(string $error, string $sql): void
    {
        self::error(self::CH_DB, 'DB_QUERY_ERROR', [
            'error' => $error,
            'sql'   => substr($sql, 0, 200),
        ]);
    }

    // ── Server lifecycle helpers ──────────────────────────────

    /**
     * Called once at application bootstrap (e.g. from CLI seeder or init script).
     * In HTTP context it fires once per worker process — log at DEBUG to avoid noise.
     */
    public static function serverStart(): void
    {
        self::info(self::CH_APP, 'SERVER_START', [
            'env' => $_ENV['APP_ENV']  ?? 'unknown',
            'app' => $_ENV['APP_NAME'] ?? 'App',
            'php' => PHP_VERSION,
        ]);
    }

    /**
     * Register as a shutdown function to catch fatal errors.
     * Normal request completion is captured by logRequest().
     */
    public static function fatalShutdown(): void
    {
        $e = error_get_last();
        if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
            self::error(self::CH_APP, 'FATAL_ERROR', [
                'message' => $e['message'],
                'file'    => $e['file'],
                'line'    => $e['line'],
            ]);
        }
    }

    // ── Accessors ─────────────────────────────────────────────

    public static function requestId(): string
    {
        return self::$requestId;
    }

    public static function elapsedMs(): float
    {
        return round((microtime(true) - self::$bootTime) * 1000, 2);
    }

    // ── Internal ──────────────────────────────────────────────

    private static function write(int $level, string $channel, string $message, array $ctx = []): void
    {
        if ($level < self::$minLevel) {
            return;
        }
        if (self::$basePath === '') {
            self::init();
        }

        // Resolve a writable base directory with automatic fallbacks:
        // 1. Configured path (LOG_PATH or project /logs)
        // 2. /tmp/gym-manager-logs  — always writable inside Docker
        $base = self::resolveWritableBase();

        // Flat layout: YYYY-MM-DD_channel.log  (no subdirectory needed)
        $file = $base . '/' . date('Y-m-d') . '_' . $channel . '.log';

        // Remove null values from context to keep lines compact
        $ctx = array_filter($ctx, static fn ($v) => $v !== null);

        $ms     = sprintf('%03d', (int)(fmod(microtime(true), 1) * 1000));
        $userId = $_SESSION['user_id'] ?? '-';
        $role   = $_SESSION['role']    ?? 'guest';
        $ctxStr = !empty($ctx)
            ? ' ' . json_encode(self::maskContext($ctx), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : '';

        $line = sprintf(
            "[%s.%s] [%s] [%-8s] req:%s u:%s(%s) %s%s\n",
            date('Y-m-d H:i:s'),
            $ms,
            self::LEVEL_LABEL[$level],
            $channel,
            self::$requestId,
            $userId,
            $role,
            $message,
            $ctxStr
        );

        // Exclusive lock prevents interleaved writes under concurrent requests
        $fp = fopen($file, 'ab');
        if ($fp !== false) {
            flock($fp, LOCK_EX);
            fwrite($fp, $line);
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }

    private static function resolveWritableBase(): string
    {
        $configured = self::$basePath;

        // Try configured path: fix permissions if dir exists but isn't writable
        if (is_dir($configured)) {
            if (!is_writable($configured)) {
                @chmod($configured, 0777);
            }
            if (is_writable($configured)) {
                return $configured;
            }
        }

        // Fallback: /tmp/gym-manager-logs (always writable inside any Docker container)
        $tmp = sys_get_temp_dir() . '/gym-manager-logs';
        if (!is_dir($tmp)) {
            @mkdir($tmp, 0777, true);
        }
        return $tmp;
    }

    private static function clientIp(): string
    {
        // Ordered by trust: Cloudflare > load-balancer forwarded > real IP > direct
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'] as $key) {
            if (!empty($_SERVER[$key])) {
                return trim(explode(',', $_SERVER[$key])[0]);
            }
        }
        return '0.0.0.0';
    }

    private static function maskEmail(string $email): string
    {
        $parts = explode('@', $email, 2);
        if (count($parts) !== 2) {
            return '***@***';
        }
        $local  = $parts[0];
        $masked = substr($local, 0, min(2, strlen($local))) . str_repeat('*', max(0, strlen($local) - 2));
        return $masked . '@' . $parts[1];
    }

    private static function maskContext(array $ctx): array
    {
        array_walk_recursive($ctx, static function (mixed &$value, int|string $key): void {
            if (is_string($key) && in_array(strtolower((string)$key), self::$sensitiveKeys, true)) {
                $value = '***REDACTED***';
            }
        });
        return $ctx;
    }
}
