<?php
declare(strict_types=1);

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AuditLogController.php';
require_once __DIR__ . '/../controllers/PublicContentController.php';
require_once __DIR__ . '/../controllers/ResourceController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../models/Employee.php';
require_once __DIR__ . '/../models/ContentSection.php';
require_once __DIR__ . '/../models/GalleryImage.php';
require_once __DIR__ . '/../models/ServiceImage.php';
require_once __DIR__ . '/../models/SocialReel.php';
require_once __DIR__ . '/../models/VisitorEvent.php';
require_once __DIR__ . '/../models/VisitorSession.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? rtrim($path, '/') : '';
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$isLoginRoute = $path === '/api/login';
$isLogoutRoute = $path === '/api/logout';
$isRootRoute = $path === '' || $path === '/api';
$publicMatches = [];
$isPublicContentRoute = preg_match(
    '#^/api/public/(services|service-images|gallery-images|social-reels|employees)(?:/([^/]+))?$#',
    $path,
    $publicMatches
) === 1;

if ($isPublicContentRoute) {
    if ($method !== 'GET') {
        throw new ApiException('Public content endpoints are read-only.', 405);
    }

    $db = require __DIR__ . '/../config/database.php';
    $controller = new PublicContentController($db);
    $resource = $publicMatches[1];
    $id = isset($publicMatches[2]) ? rawurldecode($publicMatches[2]) : null;

    if ($resource === 'services') {
        $data = $controller->services($id);
        respond(
            ['data' => $data],
            200,
            $id === null ? 'Public services fetched successfully' : 'Public service fetched successfully'
        );
    }

    if ($resource === 'service-images') {
        $data = $controller->serviceImages($id);
        respond(['data' => $data], 200, 'Public service images fetched successfully');
    }

    if ($resource === 'gallery-images') {
        $data = $controller->galleryImages($id);
        respond(['data' => $data], 200, 'Public gallery images fetched successfully');
    }

    if ($resource === 'social-reels') {
        if ($id !== null) {
            throw new ApiException('This public endpoint only supports listing reels.', 404);
        }

        respond(['data' => $controller->socialReels()], 200, 'Public social reels fetched successfully');
    }

    $data = $controller->employees($id);
    respond(
        ['data' => $data],
        200,
        $id === null ? 'Public employees fetched successfully' : 'Public employee fetched successfully'
    );
}

$resourceModels = [
    'services' => ['class' => Service::class, 'name' => 'Service'],
    'employees' => ['class' => Employee::class, 'name' => 'Employee'],
    'content-sections' => ['class' => ContentSection::class, 'name' => 'Content section'],
    'gallery-images' => ['class' => GalleryImage::class, 'name' => 'Gallery image'],
    'service-images' => ['class' => ServiceImage::class, 'name' => 'Service image'],
    'social-reels' => ['class' => SocialReel::class, 'name' => 'Social reel'],
    'visitor-events' => ['class' => VisitorEvent::class, 'name' => 'Visitor event'],
    'visitor-sessions' => ['class' => VisitorSession::class, 'name' => 'Visitor session'],
];
$matches = [];
$isResourceRoute = preg_match(
    '#^/api/([a-z-]+)(?:/([^/]+))?$#',
    $path,
    $matches
) === 1;
$resource = $isResourceRoute ? $matches[1] : '';
$isUserRoute = $isResourceRoute && $resource === 'users';
$isKnownResource = $isResourceRoute
    && (isset($resourceModels[$resource]) || $isUserRoute || $resource === 'audit-logs');

if (!$isLoginRoute && !$isLogoutRoute && !$isRootRoute && !$isKnownResource) {
    throw new ApiException('Route not found.', 404);
}

if ($isLoginRoute && $method !== 'POST') {
    throw new ApiException('Method not allowed for this route.', 405);
}

if (!$isLoginRoute && AuthMiddleware::bearerToken() === null) {
    throw new ApiException('Unauthorized. Bearer token is required.', 401);
}

$db = require __DIR__ . '/../config/database.php';
$auth = new AuthController($db);

if ($isLoginRoute) {
    respond(['data' => $auth->login(requestJson())], 200, 'Login successful');
}

$user = AuthMiddleware::requireUser($db);

if ($isRootRoute) {
    respond(
        [
            'data' => [
                'message' => 'Authenticated API access.',
                'endpoints' => array_merge(
                    array_map(
                        static fn (string $resource): string => '/api/' . $resource,
                        array_keys($resourceModels)
                    ),
                    ['/api/users', '/api/audit-logs']
                ),
            ],
        ],
        200,
        'API access authorized'
    );
}

if ($isLogoutRoute && $method === 'POST') {
    $auth->logout(AuthMiddleware::bearerToken());
    respond(['message' => 'Logged out.'], 200, 'Logout successful');
}

if ($isLogoutRoute) {
    throw new ApiException('Method not allowed for this route.', 405);
}

$id = $matches[2] ?? null;
$adminOnlyResources = ['users', 'visitor-events', 'visitor-sessions', 'audit-logs'];
if (in_array($resource, $adminOnlyResources, true) && $user['role'] !== 'admin') {
    throw new ApiException('Admin role is required for this resource.', 403);
}

if ($isUserRoute) {
    $controller = new UserController($db);
    if ($method === 'POST' && $id === null) {
        respond(
            ['data' => $controller->create(requestJson(), (int) $user['id'])],
            201,
            'User created successfully'
        );
    }

    if ($method !== 'GET') {
        throw new ApiException('Users can only be created and read through this API.', 405);
    }

    if ($id === null) {
        respond(['data' => $controller->index()], 200, 'User data fetched successfully');
    }

    respond(
        ['data' => $controller->show(rawurldecode($id))],
        200,
        'User fetched successfully'
    );
}

$isAuditLogRoute = $resource === 'audit-logs';
if ($isAuditLogRoute) {
    if ($method !== 'GET') {
        throw new ApiException('Audit logs are read-only through this API.', 405);
    }

    $controller = new AuditLogController($db);
    if ($id === null) {
        respond(['data' => $controller->index()], 200, 'Audit logs fetched successfully');
    }

    respond(
        ['data' => $controller->show(rawurldecode($id))],
        200,
        'Audit log fetched successfully'
    );
}

$modelClass = $resourceModels[$resource]['class'];
$controller = new ResourceController(
    $db,
    new $modelClass($db),
    $resourceModels[$resource]['name'],
    $resource,
    (int) $user['id']
);

if (in_array($resource, ['visitor-events', 'visitor-sessions'], true)) {
    if ($method !== 'GET') {
        throw new ApiException('Visitor analytics are read-only through this API.', 405);
    }

    if ($id === null) {
        respond(['data' => $controller->index()], 200, $resourceModels[$resource]['name'] . ' data fetched successfully');
    }

    respond(
        ['data' => $controller->show(rawurldecode($id))],
        200,
        $resourceModels[$resource]['name'] . ' fetched successfully'
    );
}

if ($id === null && $method === 'GET') {
    respond(['data' => $controller->index()], 200, $resourceModels[$resource]['name'] . ' data fetched successfully');
}

if ($id !== null && $method === 'GET') {
    respond(
        ['data' => $controller->show(rawurldecode($id))],
        200,
        $resourceModels[$resource]['name'] . ' fetched successfully'
    );
}

if ($id === null && $method === 'POST') {
    respond(
        ['data' => $controller->store(requestJson())],
        201,
        $resourceModels[$resource]['name'] . ' created successfully'
    );
}

if ($id !== null && ($method === 'PUT' || $method === 'PATCH')) {
    respond(
        ['data' => $controller->update(rawurldecode($id), requestJson())],
        200,
        $resourceModels[$resource]['name'] . ' updated successfully'
    );
}

if ($id !== null && $method === 'DELETE') {
    $controller->destroy(rawurldecode($id));
    respond(
        ['message' => $resourceModels[$resource]['name'] . ' deleted.'],
        200,
        $resourceModels[$resource]['name'] . ' deleted successfully'
    );
}

throw new ApiException('Method not allowed for this route.', 405);
