<?php
declare(strict_types=1);

require_once __DIR__ . '/ResourceModel.php';

final class Service extends ResourceModel
{
    public function __construct(PDO $db)
    {
        parent::__construct(
            $db,
            'service_pages',
            'id',
            ['slug', 'title', 'summary', 'hero_image_url'],
            ['slug', 'title', 'summary', 'hero_image_url']
        );
    }
}
