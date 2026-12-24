<?php
declare(strict_types=1);

require_once __DIR__ . '/ResourceModel.php';

final class Employee extends ResourceModel
{
    public function __construct(PDO $db)
    {
        parent::__construct(
            $db,
            'employees',
            'id',
            [
                'employee_id',
                'name',
                'position',
                'department',
                'org_group',
                'reports_to_employee_id',
                'address',
                'emergency_contact_name',
                'emergency_contact_number',
                'photo_url',
                'signature_url',
                'status',
            ],
            ['employee_id', 'name', 'position']
        );
    }

    public function create(array $data): array
    {
        $data = $this->normalizeReportsTo($data);

        return parent::create($data);
    }

    public function update(string $id, array $data): ?array
    {
        $data = $this->normalizeReportsTo($data);

        return parent::update($id, $data);
    }

    private function normalizeReportsTo(array $data): array
    {
        if (array_key_exists('reports_to_employee_id', $data)) {
            $reportsTo = trim((string)($data['reports_to_employee_id'] ?? ''));
            $data['reports_to_employee_id'] = $reportsTo === '' ? null : $reportsTo;
        }

        return $data;
    }
}
