<?php
declare(strict_types=1);

require_once __DIR__ . '/ResourceModel.php';

final class ServiceImage extends ResourceModel
{
    public function __construct(PDO $db)
    {
        parent::__construct(
            $db,
            'service_images',
            'id',
            ['service_slug', 'image_url', 'alt_text', 'caption', 'sort_order'],
            ['service_slug', 'image_url']
        );
    }

    public function create(array $data): array
    {
        $serviceSlug = $data['service_slug'] ?? null;
        $this->validateServiceSlug($serviceSlug);
        $statement = $this->db->prepare(
            'SELECT COALESCE(MAX(sort_order), 0) + 1
             FROM service_images
             WHERE service_slug = :service_slug'
        );
        $statement->execute(['service_slug' => $serviceSlug]);
        $data['sort_order'] = (int)$statement->fetchColumn();

        return parent::create($data);
    }

    public function update(string $id, array $data): ?array
    {
        if (array_key_exists('service_slug', $data)) {
            $this->validateServiceSlug($data['service_slug']);
        }

        return parent::update($id, $data);
    }

    private function validateServiceSlug($slug): void
    {
        if (!is_string($slug) || $slug === '') {
            throw new ApiException('service_slug must match an existing service slug.', 400);
        }

        $statement = $this->db->prepare(
            'SELECT 1 FROM service_pages WHERE slug = :slug LIMIT 1 FOR UPDATE'
        );
        $statement->execute(['slug' => $slug]);

        if ($statement->fetchColumn() === false) {
            throw new ApiException(
                'service_slug must match an existing service slug. Create the service first or use its exact slug.',
                400
            );
        }
    }
}
