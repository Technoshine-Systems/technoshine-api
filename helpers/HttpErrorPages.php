<?php
declare(strict_types=1);

function httpErrorPageCatalog(): array
{
    static $catalog = null;
    if ($catalog !== null) {
        return $catalog;
    }

    $catalog = [
        400 => [
            'title' => 'Bad Request',
            'description' => 'The request could not be understood by the server.',
            'hint' => 'Check the URL, query string, and request body. For POST, PUT, or PATCH requests, make sure the JSON is valid and sent with Content-Type: application/json.',
        ],
        401 => [
            'title' => 'Unauthorized',
            'description' => 'Authentication is required to access this resource.',
            'hint' => 'Send a valid bearer token in the Authorization header, or sign in again at /administrator/login.',
        ],
        402 => [
            'title' => 'Payment Required',
            'description' => 'Payment is required to access this resource.',
            'hint' => 'This status code is reserved for payment-related access. Check the billing or subscription setup of this deployment.',
        ],
        403 => [
            'title' => 'Forbidden',
            'description' => 'You do not have permission to access this resource.',
            'hint' => 'Check the account role. Admin-only resources need the admin or superadmin role, and the administrator dashboard needs superadmin.',
        ],
        404 => [
            'title' => 'Not Found',
            'description' => 'The requested URL or record does not exist.',
            'hint' => 'Check the URL spelling, the API route, and the record ID. Uploaded files must exist inside /uploads/.',
        ],
        405 => [
            'title' => 'Method Not Allowed',
            'description' => 'This URL does not support the HTTP method that was used.',
            'hint' => 'Check the allowed methods for this endpoint. For example, /api/login only accepts POST.',
        ],
        406 => [
            'title' => 'Not Acceptable',
            'description' => 'The server cannot produce a response that matches the Accept header.',
            'hint' => 'Send Accept: application/json for API requests or Accept: text/html for browser pages.',
        ],
        407 => [
            'title' => 'Proxy Authentication Required',
            'description' => 'Authentication with a proxy server is required.',
            'hint' => 'Check the proxy settings between the client and the server.',
        ],
        408 => [
            'title' => 'Request Timeout',
            'description' => 'The server timed out waiting for the request.',
            'hint' => 'Check the network connection and try sending the request again.',
        ],
        409 => [
            'title' => 'Conflict',
            'description' => 'The request conflicts with existing data.',
            'hint' => 'Check for duplicate unique values, such as an email address that is already registered.',
        ],
        410 => [
            'title' => 'Gone',
            'description' => 'The requested resource is no longer available.',
            'hint' => 'The resource was permanently removed. Use a current endpoint or record.',
        ],
        411 => [
            'title' => 'Length Required',
            'description' => 'The server requires a Content-Length header.',
            'hint' => 'Send a Content-Length header together with the request body.',
        ],
        412 => [
            'title' => 'Precondition Failed',
            'description' => 'A condition in the request was not met.',
            'hint' => 'Check the conditional headers sent with the request, such as If-Match or If-None-Match.',
        ],
        413 => [
            'title' => 'Payload Too Large',
            'description' => 'The request body or uploaded file is too large.',
            'hint' => 'Uploaded images must not exceed 10 MB. Also check upload_max_filesize and post_max_size in php.ini.',
        ],
        414 => [
            'title' => 'URI Too Long',
            'description' => 'The requested URL is too long for the server.',
            'hint' => 'Shorten the URL or query string and try again.',
        ],
        415 => [
            'title' => 'Unsupported Media Type',
            'description' => 'The format of the request body is not supported.',
            'hint' => 'Send JSON with Content-Type: application/json, or use multipart/form-data for file uploads.',
        ],
        416 => [
            'title' => 'Range Not Satisfiable',
            'description' => 'The requested byte range cannot be satisfied.',
            'hint' => 'Check the Range header sent with the request.',
        ],
        417 => [
            'title' => 'Expectation Failed',
            'description' => 'The server cannot meet the requirement in the Expect header.',
            'hint' => 'Remove or adjust the Expect header and retry the request.',
        ],
        418 => [
            'title' => "I'm a Teapot",
            'description' => 'The server refuses to brew coffee because it is a teapot.',
            'hint' => 'This is an April Fools status code from RFC 2324. It is not used by this API.',
        ],
        421 => [
            'title' => 'Misdirected Request',
            'description' => 'The request was sent to a server that cannot produce a response.',
            'hint' => 'Check the domain, protocol (HTTPS), and virtual host configuration of the deployment.',
        ],
        422 => [
            'title' => 'Unprocessable Entity',
            'description' => 'The request is well-formed but contains invalid data.',
            'hint' => 'Check the field names and values in the request body.',
        ],
        423 => [
            'title' => 'Locked',
            'description' => 'The requested resource is locked.',
            'hint' => 'Try again after the resource is unlocked.',
        ],
        424 => [
            'title' => 'Failed Dependency',
            'description' => 'The request failed because a previous request failed.',
            'hint' => 'Check the dependent request and retry the whole operation.',
        ],
        425 => [
            'title' => 'Too Early',
            'description' => 'The server is not willing to process the request yet.',
            'hint' => 'Retry the request after a short delay.',
        ],
        426 => [
            'title' => 'Upgrade Required',
            'description' => 'The client must switch to a different protocol.',
            'hint' => 'Use HTTPS or the protocol version required by the server.',
        ],
        428 => [
            'title' => 'Precondition Required',
            'description' => 'The server requires the request to be conditional.',
            'hint' => 'Send a conditional header such as If-Match.',
        ],
        429 => [
            'title' => 'Too Many Requests',
            'description' => 'Too many requests were sent in a short time.',
            'hint' => 'Wait a moment and try again.',
        ],
        431 => [
            'title' => 'Request Header Fields Too Large',
            'description' => 'The request headers are too large.',
            'hint' => 'Reduce the size of cookies or headers sent with the request.',
        ],
        451 => [
            'title' => 'Unavailable For Legal Reasons',
            'description' => 'The requested resource is unavailable for legal reasons.',
            'hint' => 'Check regional or legal restrictions for this resource.',
        ],
    ];

    return $catalog;
}

function httpErrorPageInfo(int $statusCode): array
{
    $catalog = httpErrorPageCatalog();
    if (isset($catalog[$statusCode])) {
        return $catalog[$statusCode];
    }

    return [
        'title' => 'Client Error',
        'description' => 'The request could not be completed because of a client-side error.',
        'hint' => 'Check the request details and try again.',
    ];
}

function shouldRenderHtmlErrorPage(): bool
{
    $accept = (string) ($_SERVER['HTTP_ACCEPT'] ?? '');

    return stripos($accept, 'text/html') !== false
        && stripos($accept, 'application/json') === false;
}

function renderErrorPage(int $statusCode, string $message = ''): void
{
    if (!headers_sent()) {
        http_response_code($statusCode);
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store');
    }

    $info = httpErrorPageInfo($statusCode);
    $error = [
        'code' => $statusCode,
        'status_text' => $statusCode . ' ' . $info['title'],
        'title' => $info['title'],
        'description' => $info['description'],
        'hint' => $info['hint'],
        'message' => $message !== '' ? $message : $info['description'],
        'method' => strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')),
        'url' => (string) ($_SERVER['REQUEST_URI'] ?? '/'),
        'time' => date('Y-m-d H:i:s T'),
    ];

    require __DIR__ . '/../views/error.php';
    exit;
}
