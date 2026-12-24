<?php
declare(strict_types=1);

require_once __DIR__ . '/ResourceModel.php';

final class GalleryImage extends ResourceModel
{
    public function __construct(PDO $db)
    {
        parent::__construct(
            $db,
            'gallery_images',
            'id',
            ['id', 'title', 'location', 'image_url', 'alt_text', 'sort_order', 'is_featured', 'is_hero', 'is_published'],
            ['id', 'title', 'image_url']
        );
    }

    public function create(array $data): array
    {
        if (!isset($data['id']) || $data['id'] === '') {
            $data['id'] = 'gallery-' . bin2hex(random_bytes(12));
        }
        if (!array_key_exists('sort_order', $data)) {
            $statement = $this->db->query(
                'SELECT COALESCE(MAX(sort_order), 0) + 1 FROM gallery_images'
            );
            $data['sort_order'] = (int)$statement->fetchColumn();
        }

        return parent::create($data);
    }
}
