<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Service.php';

final class ServiceController
{
    private Service $services;

    public function __construct(PDO $db)
    {
        $this->services = new Service($db);
    }

    public function index(): array
    {
        return $this->services->all();
    }

    public function show(string $id): array
    {
        $service = $this->services->find($id);
        if ($service === null) {
            throw new ApiException('Service not found.', 404);
        }

        return $service;
    }

    public function store(array $data): array
    {
        return $this->services->create($data);
    }

    public function update(string $id, array $data): array
    {
        $service = $this->services->update($id, $data);
        if ($service === null) {
            throw new ApiException('Service not found.', 404);
        }

        return $service;
    }

    public function destroy(string $id): void
    {
        if (!$this->services->delete($id)) {
            throw new ApiException('Service not found.', 404);
        }
    }
}
