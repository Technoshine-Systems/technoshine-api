<?php
declare(strict_types=1);

require_once __DIR__ . '/ResourceModel.php';

final class VisitorEvent extends ResourceModel
{
    public function __construct(PDO $db)
    {
        parent::__construct(
            $db,
            'visitor_events',
            'id',
            ['visitor_id', 'visit_id', 'event_type', 'path', 'device_type', 'user_agent_hash'],
            ['visitor_id', 'visit_id']
        );
    }
}
