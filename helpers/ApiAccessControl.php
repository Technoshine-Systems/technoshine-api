<?php
declare(strict_types=1);

final class ApiAccessControl
{
    public const SIDE_ADMIN = 'admin';
    public const SIDE_PUBLIC = 'public';
    public const MAX_MESSAGE_LENGTH = 500;

    public static function definitions(): array
    {
        $adminResource = static fn (string $resource, string $label, string $description): array => [
            'side' => self::SIDE_ADMIN,
            'label' => $label,
            'path' => '/api/' . $resource,
            'description' => $description,
            'default_message' => $label . ' API is temporarily blocked by the superadmin.',
        ];
        $publicResource = static fn (string $resource, string $label, string $description): array => [
            'side' => self::SIDE_PUBLIC,
            'label' => 'Public ' . $label,
            'path' => '/api/public/' . $resource,
            'description' => $description,
            'default_message' => 'Public API is under maintenance. Please try again later.',
        ];

        return [
            'admin' => [
                'side' => self::SIDE_ADMIN,
                'label' => 'All Admin API',
                'path' => '/api/*',
                'description' => 'Master switch for every protected admin endpoint: CRUD resources, dashboard, users, logs, and the /api root. Login, logout, and API Controls stay exempt; use the Login card to block login explicitly.',
                'default_message' => 'Admin API is temporarily blocked by the superadmin.',
            ],
            'admin:login' => [
                'side' => self::SIDE_ADMIN,
                'label' => 'Login',
                'path' => '/api/login',
                'description' => 'Blocks sign-in through the API and administrator portal for all accounts except superadmins.',
                'default_message' => 'Admin login is temporarily blocked by the superadmin.',
            ],
            'admin:dashboard' => [
                'side' => self::SIDE_ADMIN,
                'label' => 'Dashboard',
                'path' => '/api/dashboard',
                'description' => 'Dashboard summary, metrics, and visitor analytics.',
                'default_message' => 'Dashboard API is temporarily blocked by the superadmin.',
            ],
            'admin:services' => $adminResource('services', 'Services', 'Service pages CRUD, including single-service records.'),
            'admin:products' => $adminResource('product-*', 'Products', 'Product Manager tables and read-only catalog.'),
            'admin:content-sections' => $adminResource('content-sections', 'Content Sections', 'Website content sections CRUD.'),
            'admin:employees' => $adminResource('employees', 'Employees', 'Employee records CRUD, including photo uploads.'),
            'admin:gallery-images' => $adminResource('gallery-images', 'Gallery Images', 'Gallery images CRUD, including image uploads.'),
            'admin:service-images' => $adminResource('service-images', 'Service Images', 'Service images CRUD, including image uploads.'),
            'admin:social-reels' => $adminResource('social-reels', 'Social Reels', 'Social reels CRUD.'),
            'admin:visitor-events' => $adminResource('visitor-events', 'Visitor Events', 'Read-only visitor event analytics.'),
            'admin:visitor-sessions' => $adminResource('visitor-sessions', 'Visitor Sessions', 'Read-only visitor session analytics.'),
            'admin:users' => $adminResource('users', 'Users', 'Administrator account listing and creation.'),
            'admin:audit-logs' => $adminResource('audit-logs', 'Audit Logs', 'Read-only audit log records.'),
            'admin:api-logs' => $adminResource('api-logs', 'API Logs', 'Read-only API request and error logs.'),
            'public' => [
                'side' => self::SIDE_PUBLIC,
                'label' => 'All Public API',
                'path' => '/api/public/*',
                'description' => 'Master switch for every public endpoint used by the website and frontend. Blocked browsers show the maintenance page; API clients get a 503 response with your message.',
                'default_message' => 'Public API is under maintenance. Please try again later.',
            ],
            'public:services' => $publicResource('services', 'Services', 'Public services list and single-service pages.'),
            'public:service-images' => $publicResource('service-images', 'Service Images', 'Public service images list and single-image pages.'),
            'public:gallery-images' => $publicResource('gallery-images', 'Gallery Images', 'Public gallery images list and single-image pages.'),
            'public:social-reels' => $publicResource('social-reels', 'Social Reels', 'Public social reels list.'),
            'public:employees' => $publicResource('employees', 'Employees', 'Public employee/org-chart list and single-employee pages.'),
        ];
    }

    private static function loadRows(PDO $db): array
    {
        $rows = [];
        $result = $db->query('SELECT control_key, is_blocked, message FROM api_controls');
        foreach ($result->fetchAll() as $row) {
            $key = (string) ($row['control_key'] ?? '');
            if ($key === '') {
                continue;
            }
            $rows[$key] = [
                'blocked' => (int) ($row['is_blocked'] ?? 0) === 1,
                'message' => (string) ($row['message'] ?? ''),
            ];
        }

        return $rows;
    }

    private static function customMessage(array $rows, string $side, string $key): ?string
    {
        $keyMessage = trim((string) ($rows[$key]['message'] ?? ''));
        if ($keyMessage !== '') {
            return $keyMessage;
        }
        $masterMessage = trim((string) ($rows[$side]['message'] ?? ''));
        if ($masterMessage !== '') {
            return $masterMessage;
        }

        return null;
    }

    private static function effectiveMessage(array $rows, string $side, string $key, array $definitions): string
    {
        $custom = self::customMessage($rows, $side, $key);
        if ($custom !== null) {
            return $custom;
        }
        $default = trim((string) ($definitions[$key]['default_message'] ?? ''));
        if ($default !== '') {
            return $default;
        }

        return trim((string) ($definitions[$side]['default_message'] ?? 'API is temporarily unavailable.'));
    }

    public static function isBlocked(PDO $db, string $key): bool
    {
        try {
            $rows = self::loadRows($db);
            return $rows[$key]['blocked'] ?? false;
        } catch (Throwable $exception) {
            error_log('Failed to read API controls: ' . $exception->getMessage());
            return false;
        }
    }

    public static function blockInfo(PDO $db, string $side, string $key, bool $useMaster = true): ?array
    {
        try {
            $definitions = self::definitions();
            if (!isset($definitions[$key]) || $definitions[$key]['side'] !== $side) {
                return null;
            }

            $rows = self::loadRows($db);
            $masterBlocked = $useMaster && ($rows[$side]['blocked'] ?? false);
            $ownBlocked = $rows[$key]['blocked'] ?? false;
            if (!$masterBlocked && !$ownBlocked) {
                return null;
            }

            $custom = self::customMessage($rows, $side, $key);

            return [
                'key' => $ownBlocked ? $key : $side,
                'message' => $custom ?? self::effectiveMessage($rows, $side, $key, $definitions),
                'custom' => $custom !== null,
            ];
        } catch (Throwable $exception) {
            error_log('Failed to read API controls: ' . $exception->getMessage());
            return null;
        }
    }

    public static function states(PDO $db): array
    {
        $definitions = self::definitions();
        $rows = self::loadRows($db);
        $states = [];

        foreach ($definitions as $key => $definition) {
            $side = $definition['side'];
            $isMaster = $key === $side;
            $ownBlocked = $rows[$key]['blocked'] ?? false;
            $masterBlocked = $rows[$side]['blocked'] ?? false;
            $blockedByMaster = !$isMaster && $masterBlocked;

            $states[$key] = [
                'key' => $key,
                'side' => $side,
                'label' => $definition['label'],
                'path' => $definition['path'],
                'description' => $definition['description'],
                'is_master' => $isMaster,
                'blocked' => $ownBlocked,
                'effective_blocked' => $ownBlocked || $blockedByMaster,
                'blocked_by_master' => $blockedByMaster && !$ownBlocked,
                'message' => (string) ($rows[$key]['message'] ?? ''),
                'default_message' => $definition['default_message'],
                'effective_message' => self::effectiveMessage($rows, $side, $key, $definitions),
            ];
        }

        return $states;
    }

    public static function normalizeMessage(string $message): string
    {
        $message = trim($message);
        if (function_exists('mb_substr')) {
            return mb_substr($message, 0, self::MAX_MESSAGE_LENGTH);
        }

        return substr($message, 0, self::MAX_MESSAGE_LENGTH);
    }

    public static function setControl(PDO $db, string $key, ?bool $blocked, ?string $message = null): void
    {
        if (!isset(self::definitions()[$key])) {
            throw new InvalidArgumentException('Unknown API control key: ' . $key);
        }
        if ($blocked === null && $message === null) {
            return;
        }
        $message = $message === null ? null : self::normalizeMessage($message);

        if ($blocked !== null && $message !== null) {
            $statement = $db->prepare(
                'INSERT INTO api_controls (control_key, is_blocked, message, updated_at)
                 VALUES (:key, :blocked, :message, NOW())
                 ON DUPLICATE KEY UPDATE
                    is_blocked = VALUES(is_blocked),
                    message = VALUES(message),
                    updated_at = NOW()'
            );
            $statement->execute([
                'key' => $key,
                'blocked' => $blocked ? 1 : 0,
                'message' => $message,
            ]);
            return;
        }

        if ($blocked !== null) {
            $statement = $db->prepare(
                'INSERT INTO api_controls (control_key, is_blocked, message, updated_at)
                 VALUES (:key, :blocked, \'\', NOW())
                 ON DUPLICATE KEY UPDATE
                    is_blocked = VALUES(is_blocked),
                    updated_at = NOW()'
            );
            $statement->execute([
                'key' => $key,
                'blocked' => $blocked ? 1 : 0,
            ]);
            return;
        }

        $statement = $db->prepare(
            'INSERT INTO api_controls (control_key, is_blocked, message, updated_at)
             VALUES (:key, 0, :message, NOW())
             ON DUPLICATE KEY UPDATE
                message = VALUES(message),
                updated_at = NOW()'
        );
        $statement->execute([
            'key' => $key,
            'message' => (string) $message,
        ]);
    }

    public static function setBlocked(PDO $db, string $key, bool $blocked): void
    {
        self::setControl($db, $key, $blocked, null);
    }
}
