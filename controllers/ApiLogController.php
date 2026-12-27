<?php
declare(strict_types=1);

final class ApiLogController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function index(): array
    {
        $errorsOnly = ($_GET['errors'] ?? '') === '1';
        $sql = 'SELECT id, method, endpoint, path, status_code, error_message, requested_at
                FROM api_request_logs';
        if ($errorsOnly) {
            $sql .= ' WHERE status_code >= 400';
        }
        $sql .= ' ORDER BY requested_at DESC, id DESC LIMIT 200';

        try {
            $rows = $this->db->query($sql)->fetchAll();
        } catch (Throwable $exception) {
            error_log('Failed to load API logs: ' . $exception->getMessage());
            throw new ApiException(
                'API logs are unavailable. Make sure migrations/007_create_api_request_logs.sql has been applied.',
                503
            );
        }

        foreach ($rows as &$row) {
            $row['id'] = (int) $row['id'];
            $row['status_code'] = (int) $row['status_code'];
        }
        unset($row);

        return $rows;
    }
}
