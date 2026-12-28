<?php
declare(strict_types=1);

final class VisitorTrackingController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function record(array $data, string $userAgent = ''): array
    {
        $visitorId = $this->identifier($data['visitor_id'] ?? null, 'visitor_id');
        $visitId = $this->identifier($data['visit_id'] ?? null, 'visit_id');
        $eventType = $data['event_type'] ?? 'page_view';
        if (!is_string($eventType) || !in_array($eventType, ['page_view', 'heartbeat'], true)) {
            throw new ApiException('event_type must be page_view or heartbeat.', 400);
        }

        $path = $data['path'] ?? '/';
        if (!is_string($path)) {
            throw new ApiException('path must be a string.', 400);
        }
        $path = preg_replace('/[\x00-\x1F\x7F]/', '', trim($path)) ?? '/';
        if ($path === '') {
            $path = '/';
        }
        if ($path[0] !== '/') {
            $path = '/' . $path;
        }
        if (strlen($path) > 500) {
            $path = function_exists('mb_strcut') ? mb_strcut($path, 0, 500, 'UTF-8') : substr($path, 0, 500);
        }

        $userAgent = trim($userAgent);
        $userAgentHash = $userAgent === '' ? null : hash('sha256', $userAgent);
        $deviceType = $this->deviceType($userAgent);

        $this->db->beginTransaction();
        try {
            $sessionStatement = $this->db->prepare(
                'INSERT INTO visitor_sessions (visitor_id, last_path, user_agent_hash, created_at, last_seen_at)
                 VALUES (:visitor_id, :last_path, :user_agent_hash, NOW(), NOW())
                 ON DUPLICATE KEY UPDATE
                    last_path = VALUES(last_path),
                    user_agent_hash = VALUES(user_agent_hash),
                    last_seen_at = NOW()'
            );
            $sessionStatement->execute([
                'visitor_id' => $visitorId,
                'last_path' => $path,
                'user_agent_hash' => $userAgentHash,
            ]);

            $eventStatement = $this->db->prepare(
                'INSERT INTO visitor_events
                    (visitor_id, visit_id, event_type, path, device_type, user_agent_hash, occurred_at)
                 VALUES
                    (:visitor_id, :visit_id, :event_type, :path, :device_type, :user_agent_hash, NOW())'
            );
            $eventStatement->execute([
                'visitor_id' => $visitorId,
                'visit_id' => $visitId,
                'event_type' => $eventType,
                'path' => $path,
                'device_type' => $deviceType,
                'user_agent_hash' => $userAgentHash,
            ]);
            $eventId = (int) $this->db->lastInsertId();
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }

        $statement = $this->db->prepare(
            'SELECT id, visitor_id, visit_id, event_type, path, device_type, occurred_at
             FROM visitor_events
             WHERE id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $eventId]);
        $record = $statement->fetch();
        if ($record === false) {
            throw new RuntimeException('The recorded visitor event could not be loaded.');
        }

        return $record;
    }

    private function identifier($value, string $field): string
    {
        if (!is_string($value)) {
            throw new ApiException($field . ' is required.', 400);
        }
        $value = trim($value);
        if ($value === '' || strlen($value) > 80 || preg_match('/^[A-Za-z0-9_-]+$/', $value) !== 1) {
            throw new ApiException(
                $field . ' must be 1-80 characters using letters, numbers, hyphens, or underscores.',
                400
            );
        }

        return $value;
    }

    private function deviceType(string $userAgent): string
    {
        if ($userAgent === '') {
            return 'unknown';
        }
        if (preg_match('/tablet|ipad|playbook|silk/i', $userAgent) === 1
            || (stripos($userAgent, 'android') !== false && stripos($userAgent, 'mobile') === false)) {
            return 'tablet';
        }
        if (preg_match('/mobile|iphone|ipod|android|windows phone/i', $userAgent) === 1) {
            return 'mobile';
        }

        return 'desktop';
    }
}
