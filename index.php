<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers/ApiUsageTracker.php';
require_once __DIR__ . '/helpers/HttpErrorPages.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';

$configuredOrigins = getenv('CORS_ALLOWED_ORIGINS');
$allowedOrigins = $configuredOrigins === false
    ? [
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://localhost:5174',
        'http://127.0.0.1:5174',
        'http://localhost:5500',
        'http://127.0.0.1:5500',
    ]
    : array_values(array_filter(array_map('trim', explode(',', $configuredOrigins))));
$requestOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';

if ($requestOrigin !== '' && in_array($requestOrigin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $requestOrigin);
    header('Vary: Origin');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
}

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    header('Content-Length: 0');
    exit;
}

header('Content-Type: application/json; charset=utf-8');

function respond(
    $data,
    int $statusCode = 200,
    string $description = 'Request completed successfully',
    bool $includeMetadata = true
): void
{
    http_response_code($statusCode);

    $successful = $statusCode >= 200 && $statusCode < 400;
    $response = [];
    if (is_array($data) && !array_is_list($data)) {
        $response = $data;
    } elseif ($data !== null) {
        $response['data'] = $data;
    }

    if ($includeMetadata) {
        $response['description'] = $description;
        $response['status'] = $successful ? 'ok' : 'error';
        $response['status_text'] = $successful ? 'ok' : 'error';
    }

    $json = json_encode(
        $response,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );
    header('Content-Length: ' . strlen($json));
    echo $json;
    exit;
}

function requestJson(): array
{
    $rawBody = file_get_contents('php://input');
    if ($rawBody === false || trim($rawBody) === '') {
        throw new ApiException('A JSON request body is required.', 400);
    }

    try {
        $data = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new ApiException('Request body contains invalid JSON.', 400);
    }

    if (!is_array($data) || array_is_list($data)) {
        throw new ApiException('JSON request body must be an object.', 400);
    }

    return $data;
}

try {
    require __DIR__ . '/routes/api.php';
} catch (ApiException $exception) {
    $status = $exception->statusCode;
    ApiUsageTracker::setErrorMessage($exception->getMessage());
    if ($status >= 400 && $status < 500 && shouldRenderHtmlErrorPage()) {
        renderErrorPage($status, $exception->getMessage());
    }
    respond(
        ['error' => $exception->getMessage()] + $exception->details,
        $status,
        $exception->getMessage(),
        $status !== 401
    );
} catch (Throwable $exception) {
    error_log((string) $exception);
    ApiUsageTracker::setErrorMessage('Internal server error: ' . $exception->getMessage());
    respond(['error' => 'Internal server error.'], 500, 'Internal server error.');
}
