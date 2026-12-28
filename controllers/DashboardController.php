<?php
declare(strict_types=1);

final class DashboardController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function summary(array $user): array
    {
        $counts = [
            'services' => $this->scalarCount('SELECT COUNT(*) FROM service_pages'),
            'employees' => $this->scalarCount(
                'SELECT COUNT(*) FROM employees WHERE deleted_at IS NULL'
            ),
            'active_employees' => $this->scalarCount(
                "SELECT COUNT(*) FROM employees WHERE deleted_at IS NULL AND status = 'active'"
            ),
            'content_sections' => $this->scalarCount('SELECT COUNT(*) FROM content_sections'),
            'gallery_images' => $this->scalarCount('SELECT COUNT(*) FROM gallery_images'),
            'published_gallery_images' => $this->scalarCount(
                'SELECT COUNT(*) FROM gallery_images WHERE is_published = 1'
            ),
            'service_images' => $this->scalarCount('SELECT COUNT(*) FROM service_images'),
            'social_reels' => $this->scalarCount('SELECT COUNT(*) FROM social_reels'),
            'published_social_reels' => $this->scalarCount(
                'SELECT COUNT(*) FROM social_reels WHERE is_published = 1'
            ),
        ];

        $summary = [
            'user' => [
                'id' => (int) $user['id'],
                'name' => $user['name'] ?? null,
                'email' => $user['email'],
                'role' => $user['role'],
            ],
            'counts' => $counts,
        ];

        if (!in_array($user['role'], ['admin', 'superadmin'], true)) {
            return $summary;
        }

        $summary['counts']['users'] = $this->scalarCount(
            $user['role'] === 'superadmin'
                ? 'SELECT COUNT(*) FROM users'
                : "SELECT COUNT(*) FROM users WHERE role <> 'superadmin'"
        );
        $summary['counts']['visitor_sessions'] = $this->scalarCount(
            'SELECT COUNT(*) FROM visitor_sessions'
        );
        $summary['counts']['visitor_events'] = $this->scalarCount(
            'SELECT COUNT(*) FROM visitor_events'
        );
        $summary['counts']['audit_logs'] = $this->scalarCount(
            'SELECT COUNT(*) FROM audit_logs'
        );

        $summary['analytics'] = [
            'last_30_days' => [
                'visitor_events' => $this->scalarCount(
                    "SELECT COUNT(*) FROM visitor_events WHERE occurred_at >= NOW() - INTERVAL 30 DAY"
                ),
                'page_views' => $this->scalarCount(
                    "SELECT COUNT(*) FROM visitor_events
                     WHERE event_type = 'page_view'
                       AND occurred_at >= NOW() - INTERVAL 30 DAY"
                ),
                'heartbeats' => $this->scalarCount(
                    "SELECT COUNT(*) FROM visitor_events
                     WHERE event_type = 'heartbeat'
                       AND occurred_at >= NOW() - INTERVAL 30 DAY"
                ),
            ],
        ];

        $summary['api_usage'] = $this->apiUsage();

        $statement = $this->db->query(
            'SELECT audit_logs.id, audit_logs.action, audit_logs.resource,
                    audit_logs.resource_id, audit_logs.created_at, users.email
             FROM audit_logs
             INNER JOIN users ON users.id = audit_logs.user_id
             ORDER BY audit_logs.created_at DESC, audit_logs.id DESC
             LIMIT 10'
        );
        $summary['recent_activity'] = $statement->fetchAll();

        return $summary;
    }

    private function apiUsage(): array
    {
        $knownEndpoints = [
            '/api/login',
            '/api/logout',
            '/api/dashboard',
            '/api/services',
            '/api/employees',
            '/api/content-sections',
            '/api/gallery-images',
            '/api/service-images',
            '/api/social-reels',
            '/api/users',
            '/api/audit-logs',
            '/api/visitor-events',
            '/api/visitor-sessions',
            '/api/public/services',
            '/api/public/service-images',
            '/api/public/gallery-images',
            '/api/public/social-reels',
            '/api/public/employees',
        ];

        $totalRequests = 0;
        $rows = [];
        try {
            $totalRequests = $this->scalarCount(
                'SELECT COALESCE(SUM(hit_count), 0) FROM api_request_stats'
            );
            $rows = $this->db->query(
                'SELECT endpoint, SUM(hit_count) AS hit_count,
                        MAX(last_requested_at) AS last_requested_at
                 FROM api_request_stats
                 GROUP BY endpoint'
            )->fetchAll();
        } catch (Throwable $exception) {
            error_log('Failed to load API usage: ' . $exception->getMessage());
        }

        $usageByEndpoint = [];
        foreach ($rows as $row) {
            $usageByEndpoint[$row['endpoint']] = [
                'endpoint' => $row['endpoint'],
                'hit_count' => (int) $row['hit_count'],
                'last_requested_at' => $row['last_requested_at'],
            ];
        }

        $endpoints = [];
        foreach ($knownEndpoints as $endpoint) {
            $endpoints[] = $usageByEndpoint[$endpoint]
                ?? ['endpoint' => $endpoint, 'hit_count' => 0, 'last_requested_at' => null];
            unset($usageByEndpoint[$endpoint]);
        }
        foreach ($usageByEndpoint as $extra) {
            $endpoints[] = $extra;
        }

        usort($endpoints, static function (array $a, array $b): int {
            $difference = $b['hit_count'] <=> $a['hit_count'];
            return $difference !== 0 ? $difference : strcmp($a['endpoint'], $b['endpoint']);
        });

        return [
            'total_requests' => $totalRequests,
            'endpoints' => $endpoints,
        ];
    }

    private function scalarCount(string $sql): int
    {
        $value = $this->db->query($sql)->fetchColumn();
        return (int) $value;
    }
}
