<?php
declare(strict_types=1);

require_once __DIR__ . '/ResourceModel.php';

final class SocialReel extends ResourceModel
{
    public function __construct(PDO $db)
    {
        parent::__construct(
            $db,
            'social_reels',
            'id',
            ['id', 'title', 'href', 'sort_order', 'is_published'],
            ['id', 'title', 'href']
        );
    }
}
