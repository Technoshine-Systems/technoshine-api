<?php
declare(strict_types=1);

function renderMaintenancePage(?string $customMessage = null): void
{
    if (!headers_sent()) {
        http_response_code(503);
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        header('Retry-After: 300');
    }

    $time = date('Y-m-d H:i:s T');
    $maintenanceMessage = $customMessage !== null ? trim($customMessage) : '';
    require __DIR__ . '/../views/maintenance.php';
    exit;
}
