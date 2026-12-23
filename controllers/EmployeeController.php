<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Employee.php';

final class EmployeeController
{
    private Employee $employees;

    public function __construct(PDO $db)
    {
        $this->employees = new Employee($db);
    }

    public function index(): array
    {
        return $this->employees->all();
    }

    public function show(string $id): array
    {
        $employee = $this->employees->find($id);
        if ($employee === null) {
            throw new ApiException('Employee not found.', 404);
        }

        return $employee;
    }

    public function store(array $data): array
    {
        return $this->employees->create($data);
    }

    public function update(string $id, array $data): array
    {
        $employee = $this->employees->update($id, $data);
        if ($employee === null) {
            throw new ApiException('Employee not found.', 404);
        }

        return $employee;
    }

    public function destroy(string $id): void
    {
        if (!$this->employees->delete($id)) {
            throw new ApiException('Employee not found.', 404);
        }
    }
}
