<?php
declare(strict_types=1);

final class AuditLogModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function record(int $userId, string $action, string $resource, string $resourceId): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO audit_logs (user_id, action, resource, resource_id)
             VALUES (:user_id, :action, :resource, :resource_id)'
        );
        $statement->execute([
            'user_id' => $userId,
            'action' => $action,
            'resource' => $resource,
            'resource_id' => $resourceId,
        ]);
    }

    public function all(): array
    {
        $statement = $this->db->query(
            'SELECT audit_logs.id, audit_logs.user_id, users.email AS user_email,
                    audit_logs.action, audit_logs.resource, audit_logs.resource_id,
                    audit_logs.created_at
             FROM audit_logs
             INNER JOIN users ON users.id = audit_logs.user_id
             ORDER BY audit_logs.id DESC
             LIMIT 200'
        );

        return $statement->fetchAll();
    }

    public function find(string $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT audit_logs.id, audit_logs.user_id, users.email AS user_email,
                    audit_logs.action, audit_logs.resource, audit_logs.resource_id,
                    audit_logs.created_at
             FROM audit_logs
             INNER JOIN users ON users.id = audit_logs.user_id
             WHERE audit_logs.id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $log = $statement->fetch();

        return $log === false ? null : $log;
    }
}
