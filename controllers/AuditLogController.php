<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/AuditLogModel.php';

final class AuditLogController
{
    private AuditLogModel $logs;

    public function __construct(PDO $db)
    {
        $this->logs = new AuditLogModel($db);
    }

    public function index(): array
    {
        return $this->logs->all();
    }

    public function show(string $id): array
    {
        $log = $this->logs->find($id);
        if ($log === null) {
            throw new ApiException('Audit log not found.', 404);
        }

        return $log;
    }
}
