<?php
declare(strict_types=1);

require_once __DIR__ . '/ResourceModel.php';

final class ContentSection extends ResourceModel
{
    public function __construct(PDO $db)
    {
        parent::__construct(
            $db,
            'content_sections',
            'id',
            ['section_key', 'title', 'body_json', 'body_text'],
            ['section_key', 'title']
        );
    }
}
