<?php
// Diagnóstico rápido del sistema de logging — eliminar en producción
declare(strict_types=1);
require_once __DIR__ . '/../src/config/app.php';

header('Content-Type: text/plain; charset=utf-8');

$logsPath = rtrim((string)(
    trim($_ENV['LOG_PATH'] ?? '') !== '' ? $_ENV['LOG_PATH'] : dirname(__DIR__) . '/logs'
), '/\\');

$tmpPath = sys_get_temp_dir() . '/gym-manager-logs';

echo "=== Logger Diagnostic ===\n\n";
echo "PHP user running:       " . trim(shell_exec('whoami') ?? 'unknown') . "\n";
echo "LOG_PATH env:           '" . ($_ENV['LOG_PATH'] ?? '(not set)') . "'\n";
echo "LOG_LEVEL env:          " . ($_ENV['LOG_LEVEL'] ?? 'INFO') . "\n\n";

echo "--- Configured path: $logsPath ---\n";
echo "exists:    " . (file_exists($logsPath) ? 'YES' : 'NO') . "\n";
echo "is_dir:    " . (is_dir($logsPath)      ? 'YES' : 'NO') . "\n";
echo "writable:  " . (is_writable($logsPath) ? 'YES' : 'NO') . "\n";
$perms = @fileperms($logsPath);
echo "perms:     " . ($perms !== false ? substr(sprintf('%o', $perms), -4) : 'n/a') . "\n";
$stat = @stat($logsPath);
echo "owner uid: " . ($stat !== false ? $stat['uid'] : 'n/a') . "\n\n";

echo "--- Tmp fallback: $tmpPath ---\n";
echo "exists:    " . (file_exists($tmpPath) ? 'YES' : 'NO') . "\n";
echo "writable:  " . (is_writable($tmpPath) ? 'YES' : 'NO (will try to create)') . "\n\n";

echo "--- Write test ---\n";

// Test 1: configured path
$testFile1 = $logsPath . '/write-test.tmp';
$ok1 = @file_put_contents($testFile1, 'test') !== false;
echo "Write to $testFile1: " . ($ok1 ? 'OK' : 'FAILED') . "\n";
if ($ok1) @unlink($testFile1);

// Test 2: chmod attempt
if (!is_writable($logsPath)) {
    $chmod = @chmod($logsPath, 0777);
    echo "chmod 777 on logs/:  " . ($chmod ? 'OK' : 'FAILED') . "\n";
    $ok1b = @file_put_contents($testFile1, 'test') !== false;
    echo "Write after chmod:   " . ($ok1b ? 'OK' : 'FAILED') . "\n";
    if ($ok1b) @unlink($testFile1);
}

// Test 3: tmp fallback
@mkdir($tmpPath, 0777, true);
$testFile2 = $tmpPath . '/write-test.tmp';
$ok2 = @file_put_contents($testFile2, 'test') !== false;
echo "Write to $testFile2: " . ($ok2 ? 'OK' : 'FAILED') . "\n";
if ($ok2) @unlink($testFile2);

echo "\n--- Trigger real log entry ---\n";
Logger::info(Logger::CH_APP, 'LOG_CHECK_TEST', ['from' => 'log-check.php']);

// Scan both paths for log files
echo "\n--- Existing log files ---\n";
foreach ([$logsPath, $tmpPath] as $dir) {
    if (!is_dir($dir)) continue;
    $files = glob($dir . '/*.log') ?: [];
    if (empty($files)) {
        echo "$dir: (none)\n";
    } else {
        foreach ($files as $f) {
            echo $f . ' (' . filesize($f) . " bytes)\n";
        }
    }
}
