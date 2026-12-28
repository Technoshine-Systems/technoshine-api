<?php
declare(strict_types=1);

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/ApiControlController.php';
require_once __DIR__ . '/../controllers/ApiLogController.php';
require_once __DIR__ . '/../controllers/AuditLogController.php';
require_once __DIR__ . '/../controllers/DashboardController.php';
require_once __DIR__ . '/../controllers/PublicContentController.php';
require_once __DIR__ . '/../controllers/ResourceController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/VisitorTrackingController.php';
require_once __DIR__ . '/../helpers/ApiAccessControl.php';
require_once __DIR__ . '/../helpers/ApiUsageTracker.php';
require_once __DIR__ . '/../helpers/MaintenancePage.php';
require_once __DIR__ . '/../helpers/ServiceImageUpload.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../models/Employee.php';
require_once __DIR__ . '/../models/ContentSection.php';
require_once __DIR__ . '/../models/ProductResource.php';
require_once __DIR__ . '/../models/GalleryImage.php';
require_once __DIR__ . '/../models/ServiceImage.php';
require_once __DIR__ . '/../models/SocialReel.php';
require_once __DIR__ . '/../models/VisitorEvent.php';
require_once __DIR__ . '/../models/VisitorSession.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? $path : '';
$requestPath = $path;
$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$basePath = $scriptDirectory === '/' || $scriptDirectory === '.'
    ? ''
    : rtrim($scriptDirectory, '/');
if ($basePath !== ''
    && ($path === $basePath || strncmp($path, $basePath . '/', strlen($basePath) + 1) === 0)) {
    $path = substr($path, strlen($basePath));
}
$path = rtrim($path, '/');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if (in_array($path, ['/icon.png', '/favicon.ico'], true) && in_array($method, ['GET', 'HEAD'], true)) {
    $iconPath = __DIR__ . '/../icon.png';
    if (!is_readable($iconPath)) {
        throw new ApiException('Icon not found.', 404);
    }

    header('Content-Type: image/png');
    header('Content-Length: ' . filesize($iconPath));
    if ($method === 'GET') {
        readfile($iconPath);
    }
    exit;
}

register_shutdown_function(static function () use ($method, $path): void {
    $status = http_response_code();
    ApiUsageTracker::record($method, $path, is_int($status) ? $status : 200);
});

$isAdministratorLoginRoute = $path === '/administrator/login';
$isAdministratorDashboardRoute = preg_match(
    '#^/administrator/dashboard(?:/(?:services|content-sections|employees|gallery-images|service-images|social-reels|audit-logs|users|api-logs|api-controls))?$#',
    $path
) === 1 || (str_starts_with($path, '/administrator/dashboard/')
    && isset(ProductResource::TABLES[substr($path, strlen('/administrator/dashboard/'))]));
if ($isAdministratorLoginRoute || $isAdministratorDashboardRoute) {
    header('Content-Type: text/html; charset=utf-8');
    require __DIR__ . '/../views/administrator.php';
    exit;
}
$serviceImageTypes = [
    'jpg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
];
$serviceImageMatches = [];
if (in_array($method, ['GET', 'HEAD'], true)
    && preg_match('#(?:^|/)uploads/(services|gallery|employees)/([a-f0-9]{32})\.(jpg|png|gif|webp)$#', $requestPath, $serviceImageMatches) === 1) {
    $collection = $serviceImageMatches[1];
    $fileName = $serviceImageMatches[2] . '.' . $serviceImageMatches[3];
    $imagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads'
        . DIRECTORY_SEPARATOR . $collection . DIRECTORY_SEPARATOR . $fileName;
    if (!is_file($imagePath) || !is_readable($imagePath)) {
        throw new ApiException('Uploaded image not found.', 404);
    }

    header('Content-Type: ' . $serviceImageTypes[$serviceImageMatches[3]]);
    header('Content-Length: ' . filesize($imagePath));
    header('X-Content-Type-Options: nosniff');
    if ($method === 'GET') {
        readfile($imagePath);
    }
    exit;
}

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
    $publicBlock = ApiAccessControl::blockInfo(
        $db,
        ApiAccessControl::SIDE_PUBLIC,
        'public:' . $publicMatches[1]
    );
    if ($publicBlock !== null) {
        ApiUsageTracker::setErrorMessage($publicBlock['message']);
        if (shouldRenderHtmlErrorPage()) {
            renderMaintenancePage($publicBlock['custom'] ? $publicBlock['message'] : null);
        }
        if (!headers_sent()) {
            header('Retry-After: 300');
        }
        throw new ApiException(
            $publicBlock['message'],
            503,
            ['maintenance' => true, 'control' => $publicBlock['key']]
        );
    }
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

$isPublicTrackingRoute = $path === '/api/public/visitor-events';
if ($isPublicTrackingRoute) {
    if ($method !== 'POST') {
        throw new ApiException('Visitor tracking endpoint only supports POST.', 405);
    }

    $db = require __DIR__ . '/../config/database.php';
    $publicBlock = ApiAccessControl::blockInfo($db, ApiAccessControl::SIDE_PUBLIC, ApiAccessControl::SIDE_PUBLIC);
    if ($publicBlock !== null) {
        ApiUsageTracker::setErrorMessage($publicBlock['message']);
        throw new ApiException(
            $publicBlock['message'],
            503,
            ['maintenance' => true, 'control' => $publicBlock['key']]
        );
    }

    $tracking = new VisitorTrackingController($db);
    $record = $tracking->record(requestJson(), (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
    respond(['data' => $record], 201, 'Visitor event recorded successfully');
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
$isProductRoute = isset(ProductResource::TABLES[$resource]);
$isSessionRoute = $path === '/api/me';
$isUserRoute = $isResourceRoute && $resource === 'users';
$isKnownResource = $isResourceRoute
    && (isset($resourceModels[$resource]) || $isProductRoute || $isSessionRoute || $isUserRoute
        || $resource === 'audit-logs' || $resource === 'api-logs');
$isDashboardRoute = $path === '/api/dashboard';
$isSystemControlsRoute = $path === '/api/system-controls';

$adminControlKey = null;
if ($isDashboardRoute) {
    $adminControlKey = 'admin:dashboard';
} elseif ($isUserRoute) {
    $adminControlKey = 'admin:users';
} elseif ($resource === 'audit-logs') {
    $adminControlKey = 'admin:audit-logs';
} elseif ($resource === 'api-logs') {
    $adminControlKey = 'admin:api-logs';
} elseif ($isProductRoute) {
    $adminControlKey = 'admin:products';
} elseif ($isResourceRoute && isset($resourceModels[$resource])) {
    $adminControlKey = 'admin:' . $resource;
}

if (!$isLoginRoute && !$isLogoutRoute && !$isRootRoute && !$isKnownResource && !$isDashboardRoute && !$isSystemControlsRoute) {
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
    $loginBlock = ApiAccessControl::blockInfo($db, ApiAccessControl::SIDE_ADMIN, 'admin:login', false);
    $loginGuard = null;
    if ($loginBlock !== null) {
        $loginGuard = static function (array $user) use ($loginBlock): void {
            if (($user['role'] ?? '') === 'superadmin') {
                return;
            }
            ApiUsageTracker::setErrorMessage($loginBlock['message']);
            throw new ApiException(
                $loginBlock['message'],
                503,
                ['blocked' => true, 'control' => $loginBlock['key']]
            );
        };
    }

    respond(['data' => $auth->login(requestJson(), $loginGuard)], 200, 'Login successful');
}

if (($path === '/api' || str_starts_with($path, '/api/'))
    && !$isLogoutRoute
    && !$isSystemControlsRoute) {
    $adminMasterBlock = ApiAccessControl::blockInfo($db, ApiAccessControl::SIDE_ADMIN, ApiAccessControl::SIDE_ADMIN);
    if ($adminMasterBlock !== null) {
        ApiUsageTracker::setErrorMessage($adminMasterBlock['message']);
        throw new ApiException(
            $adminMasterBlock['message'],
            503,
            ['blocked' => true, 'control' => $adminMasterBlock['key']]
        );
    }
}

if ($adminControlKey !== null) {
    $endpointBlock = ApiAccessControl::blockInfo($db, ApiAccessControl::SIDE_ADMIN, $adminControlKey);
    if ($endpointBlock !== null) {
        ApiUsageTracker::setErrorMessage($endpointBlock['message']);
        throw new ApiException(
            $endpointBlock['message'],
            503,
            ['blocked' => true, 'control' => $endpointBlock['key']]
        );
    }
}

$user = AuthMiddleware::requireUser($db);

if ($isSessionRoute) {
    if ($method !== 'GET') {
        throw new ApiException('Method not allowed.', 405);
    }
    respond(['data' => $user], 200, 'Current account fetched successfully');
}

if (!$isLogoutRoute) {
    AuthMiddleware::requireWorkspaceAccess($user['role'], $isProductRoute, $method);
}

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
                    ['/api/users', '/api/audit-logs', '/api/api-logs', '/api/system-controls', '/api/dashboard']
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

if ($isSystemControlsRoute) {
    if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH'], true)) {
        throw new ApiException('Method not allowed for this route.', 405);
    }
    if ($user['role'] !== 'superadmin') {
        throw new ApiException('Superadmin role is required to manage API controls.', 403);
    }

    $controller = new ApiControlController($db);
    if ($method === 'GET') {
        respond(['data' => $controller->index()], 200, 'API controls fetched successfully');
    }

    respond(['data' => $controller->update(requestJson())], 200, 'API controls updated successfully');
}

if ($isDashboardRoute) {
    if ($method !== 'GET') {
        throw new ApiException('Dashboard endpoint is read-only.', 405);
    }

    $controller = new DashboardController($db);
    respond(
        ['data' => $controller->summary($user)],
        200,
        'Dashboard data fetched successfully'
    );
}

$id = $matches[2] ?? null;
if ($isProductRoute) {
    ProductResource::requireAction($resource, $method, $id);
    $controller = new ResourceController(
        $db,
        new ProductResource($db, $resource),
        ProductResource::TABLES[$resource]['name'],
        $resource,
        (int) $user['id']
    );
    if ($method === 'GET') {
        respond(['data' => $id === null ? $controller->index() : $controller->show(rawurldecode($id))]);
    }
    try {
        if ($method === 'POST') {
            respond(['data' => $controller->store(requestJson())], 201, 'Product record created.');
        }
        respond(['data' => $controller->update(rawurldecode($id), requestJson())], 200, 'Product record updated.');
    } catch (PDOException $exception) {
        $code = $exception->errorInfo[1] ?? null;
        if ($code === 1062) {
            throw new ApiException('This product record already exists.', 409);
        }
        if ($code === 1452) {
            throw new ApiException('Choose an existing category, product code or variant slug.', 400);
        }
        if (in_array($code, [1048, 1264, 1292, 1406, 3819, 4025], true)) {
            throw new ApiException('Check the product values, dates and field lengths.', 400);
        }
        throw $exception;
    }
}

$adminOnlyResources = ['users', 'visitor-events', 'visitor-sessions', 'audit-logs', 'api-logs'];
if (in_array($resource, $adminOnlyResources, true)) {
    if (!in_array($user['role'], ['admin', 'superadmin'], true)) {
        throw new ApiException('Admin role is required for this resource.', 403);
    }
} else {
    AuthMiddleware::requireContentAccess($user['role'], $method, $id);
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
        respond(['data' => $controller->index($user['role'])], 200, 'User data fetched successfully');
    }

    respond(
        ['data' => $controller->show(rawurldecode($id), $user['role'])],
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

if ($resource === 'api-logs') {
    if ($method !== 'GET' || $id !== null) {
        throw new ApiException('API logs are read-only and only support listing.', 405);
    }

    $controller = new ApiLogController($db);
    respond(['data' => $controller->index()], 200, 'API logs fetched successfully');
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
    if ($resource === 'service-images') {
        $upload = ServiceImageUpload::store($_FILES['image'] ?? null);
        $data = $_POST;
        $data['image_url'] = $upload['image_url'];

        try {
            $record = $controller->store($data);
        } catch (Throwable $exception) {
            if (is_file($upload['absolute_path']) && !unlink($upload['absolute_path'])) {
                error_log('Failed to remove service image after database save failed: ' . $upload['absolute_path']);
            }
            throw $exception;
        }

        respond(['data' => $record], 201, 'Service image created successfully');
    }

    if ($resource === 'gallery-images') {
        $upload = ServiceImageUpload::store($_FILES['image'] ?? null, 'gallery');
        $data = $_POST;
        $data['image_url'] = $upload['image_url'];

        try {
            $record = $controller->store($data);
        } catch (Throwable $exception) {
            if (!ServiceImageUpload::removeManaged($upload['image_url'])) {
                error_log('Failed to remove gallery image after database save failed: ' . $upload['absolute_path']);
            }
            throw $exception;
        }

        respond(['data' => $record], 201, 'Gallery image created successfully');
    }

    if ($resource === 'employees' && isset($_FILES['image'])) {
        $upload = ServiceImageUpload::store($_FILES['image'], 'employees');
        $data = $_POST;
        $data['photo_url'] = $upload['image_url'];

        try {
            $record = $controller->store($data);
        } catch (Throwable $exception) {
            if (!ServiceImageUpload::removeManaged($upload['image_url'])) {
                error_log('Failed to remove employee photo after database save failed: ' . $upload['absolute_path']);
            }
            throw $exception;
        }

        respond(['data' => $record], 201, 'Employee created successfully');
    }

    respond(
        ['data' => $controller->store(requestJson())],
        201,
        $resourceModels[$resource]['name'] . ' created successfully'
    );
}

if ($resource === 'service-images' && $id !== null && $method === 'POST') {
    $recordId = rawurldecode($id);
    $existingRecord = $controller->show($recordId);
    $upload = ServiceImageUpload::store($_FILES['image'] ?? null);
    $data = $_POST;
    $data['image_url'] = $upload['image_url'];

    try {
        $record = $controller->update($recordId, $data);
    } catch (Throwable $exception) {
        if (is_file($upload['absolute_path']) && !unlink($upload['absolute_path'])) {
            error_log('Failed to remove replacement service image after database update failed: ' . $upload['absolute_path']);
        }
        throw $exception;
    }

    if (!ServiceImageUpload::removeManaged((string)($existingRecord['image_url'] ?? ''))) {
        error_log('Failed to remove replaced service image: ' . (string)$existingRecord['image_url']);
    }

    respond(['data' => $record], 200, 'Service image updated successfully');
}

if ($resource === 'gallery-images' && $id !== null && $method === 'POST') {
    $recordId = rawurldecode($id);
    $existingRecord = $controller->show($recordId);
    $upload = ServiceImageUpload::store($_FILES['image'] ?? null, 'gallery');
    $data = $_POST;
    $data['image_url'] = $upload['image_url'];

    try {
        $record = $controller->update($recordId, $data);
    } catch (Throwable $exception) {
        if (!ServiceImageUpload::removeManaged($upload['image_url'])) {
            error_log('Failed to remove replacement gallery image after database update failed: ' . $upload['absolute_path']);
        }
        throw $exception;
    }

    if (!ServiceImageUpload::removeManaged((string)($existingRecord['image_url'] ?? ''))) {
        error_log('Failed to remove replaced gallery image: ' . (string)$existingRecord['image_url']);
    }

    respond(['data' => $record], 200, 'Gallery image updated successfully');
}

if ($resource === 'employees' && $id !== null && $method === 'POST') {
    $recordId = rawurldecode($id);
    $existingRecord = $controller->show($recordId);
    $upload = ServiceImageUpload::store($_FILES['image'] ?? null, 'employees');
    $data = $_POST;
    $data['photo_url'] = $upload['image_url'];

    try {
        $record = $controller->update($recordId, $data);
    } catch (Throwable $exception) {
        if (!ServiceImageUpload::removeManaged($upload['image_url'])) {
            error_log('Failed to remove replacement employee photo after database update failed: ' . $upload['absolute_path']);
        }
        throw $exception;
    }

    if (!ServiceImageUpload::removeManaged((string)($existingRecord['photo_url'] ?? ''))) {
        error_log('Failed to remove replaced employee photo: ' . (string)$existingRecord['photo_url']);
    }

    respond(['data' => $record], 200, 'Employee updated successfully');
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
