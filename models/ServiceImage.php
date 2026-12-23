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
}
