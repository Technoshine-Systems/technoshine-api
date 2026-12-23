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
}
