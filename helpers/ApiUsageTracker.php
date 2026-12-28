<?php
declare(strict_types=1);

final class ApiUsageTracker
{
    private const LOG_RETENTION_DAYS = 7;
    private const MAX_ERROR_MESSAGE_LENGTH = 500;

    private static ?string $errorMessage = null;

    public static function setErrorMessage(string $message): void
    {
        $message = trim($message);
        if (function_exists('mb_substr')) {
            $message = mb_substr($message, 0, self::MAX_ERROR_MESSAGE_LENGTH);
        } else {
            $message = substr($message, 0, self::MAX_ERROR_MESSAGE_LENGTH);
        }
        self::$errorMessage = $message;
    }

    public static function normalizeEndpoint(string $path): ?string
    {
        if ($path === '' || $path === '/api') {
            return null;
        }

        if (preg_match(
            '#^/api/public/(services|service-images|gallery-images|social-reels|employees)(?:/.*)?$#',
            $path,
            $matches
        ) === 1) {
            return '/api/public/' . $matches[1];
        }

        if (preg_match('#^/api/([a-z-]+)(?:/.*)?$#', $path, $matches) === 1) {
            return '/api/' . $matches[1];
        }

        return null;
    }

    public static function record(string $method, string $path, int $statusCode = 200): void
    {
        $method = strtoupper($method);
        $endpoint = self::normalizeEndpoint($path);
        $isRoot = $path === '' || $path === '/api';

        if ($endpoint === null && !$isRoot) {
            return;
        }

        $shouldCount = $endpoint !== null && $statusCode < 400;
        $shouldLog = !($isRoot && $statusCode < 400);
        if (!$shouldCount && !$shouldLog) {
            return;
        }

        try {
            $db = require __DIR__ . '/../config/database.php';

            if ($shouldCount) {
                $upsert = $db->prepare(
                    'INSERT INTO api_request_stats (method, endpoint, hit_count, last_requested_at)
                     VALUES (:method, :endpoint, 1, NOW())
                     ON DUPLICATE KEY UPDATE
                        hit_count = hit_count + 1,
                        last_requested_at = NOW()'
                );
                $upsert->execute([
                    'method' => $method,
                    'endpoint' => $endpoint,
                ]);
            }

            if ($shouldLog) {
                $insert = $db->prepare(
                    'INSERT INTO api_request_logs
                        (method, endpoint, path, status_code, error_message, requested_at)
                     VALUES (:method, :endpoint, :path, :status_code, :error_message, NOW())'
                );
                $insert->execute([
                    'method' => $method,
                    'endpoint' => $endpoint ?? '/api',
                    'path' => substr($path === '' ? '/' : $path, 0, 255),
                    'status_code' => $statusCode,
                    'error_message' => $statusCode >= 400 ? self::$errorMessage : null,
                ]);

                if (random_int(1, 100) === 1) {
                    $retentionDays = self::LOG_RETENTION_DAYS;
                    $db->exec(
                        "DELETE FROM api_request_logs
                         WHERE requested_at < NOW() - INTERVAL {$retentionDays} DAY"
                    );
                }
            }
        } catch (Throwable $exception) {
            error_log('Failed to record API usage: ' . $exception->getMessage());
        }
    }
}
