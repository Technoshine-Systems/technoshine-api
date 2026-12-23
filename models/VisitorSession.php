<?php
declare(strict_types=1);

require_once __DIR__ . '/ResourceModel.php';

final class VisitorSession extends ResourceModel
{
    public function __construct(PDO $db)
    {
        parent::__construct(
            $db,
            'visitor_sessions',
            'visitor_id',
            ['visitor_id', 'last_path', 'user_agent_hash'],
            ['visitor_id']
        );
    }
}
