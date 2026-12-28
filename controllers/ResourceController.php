<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/ResourceModel.php';
require_once __DIR__ . '/../models/AuditLogModel.php';

final class ResourceController
{
    private PDO $db;
    private ResourceModel $model;
    private string $resourceName;
    private string $resourceKey;
    private int $actorUserId;
    private AuditLogModel $auditLogs;

    public function __construct(
        PDO $db,
        ResourceModel $model,
        string $resourceName,
        string $resourceKey,
        int $actorUserId
    ) {
        $this->db = $db;
        $this->model = $model;
        $this->resourceName = $resourceName;
        $this->resourceKey = $resourceKey;
        $this->actorUserId = $actorUserId;
        $this->auditLogs = new AuditLogModel($db);
    }

    public function index(): array
    {
        return $this->model->all();
    }

    public function show(string $id): array
    {
        $record = $this->model->find($id);
        if ($record === null) {
            throw new ApiException($this->resourceName . ' not found.', 404);
        }

        return $record;
    }

    public function store(array $data): array
    {
        return $this->withAuditTransaction(function () use ($data): array {
            $record = $this->model->create($data);
            $this->auditLogs->record(
                $this->actorUserId,
                'created',
                $this->resourceKey,
                $this->model->recordId($record)
            );

            return $record;
        });
    }

    public function update(string $id, array $data): array
    {
        return $this->withAuditTransaction(function () use ($id, $data): array {
            $record = $this->model->update($id, $data);
            if ($record === null) {
                throw new ApiException($this->resourceName . ' not found.', 404);
            }

            $this->auditLogs->record(
                $this->actorUserId,
                'updated',
                $this->resourceKey,
                $this->model->recordId($record)
            );

            return $record;
        });
    }

    public function destroy(string $id): void
    {
        $this->withAuditTransaction(function () use ($id): void {
            if (!$this->model->delete($id)) {
                throw new ApiException($this->resourceName . ' not found.', 404);
            }

            $this->auditLogs->record(
                $this->actorUserId,
                'deleted',
                $this->resourceKey,
                $id
            );
        });
    }

    private function withAuditTransaction(callable $operation)
    {
        $this->db->beginTransaction();

        try {
            $result = $operation();
            $this->db->commit();

            return $result;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $exception;
        }
    }
}
