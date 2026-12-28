<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../models/ProductResource.php';

function expectStatus(int $expected, callable $action): void
{
    try {
        $action();
    } catch (ApiException $error) {
        if ($error->statusCode === $expected) {
            return;
        }
        throw $error;
    }
    throw new RuntimeException("Expected HTTP $expected");
}

$actions = [
    'list' => ['GET', null], 'view' => ['GET', '1'], 'add' => ['POST', null],
    'replace' => ['POST', '1'], 'edit' => ['PUT', '1'], 'patch' => ['PATCH', '1'],
    'delete' => ['DELETE', '1'],
];
$permissions = [
    'superadmin' => array_keys($actions),
    'admin' => array_keys($actions),
    'editor' => array_keys($actions),
    'product_manager' => [],
    'product_encoder' => ['list', 'view', 'add'],
    'viewer' => ['list', 'view'],
    'unknown' => [],
];
foreach ($permissions as $role => $allowed) {
    foreach ($actions as $action => [$method, $id]) {
        $products = static fn () => AuthMiddleware::requireWorkspaceAccess($role, true, $method);
        $website = static fn () => AuthMiddleware::requireWorkspaceAccess($role, false, $method);
        if ($role === 'product_manager') {
            $products();
            expectStatus(403, $website);
        } elseif ($role === 'superadmin' && $method === 'GET') {
            $products();
            $website();
        } else {
            expectStatus(403, $products);
        }
        $check = static fn () => AuthMiddleware::requireContentAccess($role, $method, $id);
        if (in_array($action, $allowed, true)) {
            $check();
        } else {
            expectStatus(403, $check);
        }
    }
}

foreach (ProductResource::TABLES as $resource => $table) {
    foreach ($actions as $action => [$method, $id]) {
        $check = static fn () => ProductResource::requireAction($resource, $method, $id);
        if ($method === 'GET' || ($resource !== 'product-catalog' && in_array($action, ['add', 'edit', 'patch'], true))) {
            $check();
        } else {
            expectStatus(403, $check);
        }
    }
}

// Keep test accounts and sessions entirely in memory.
$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$db->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, email TEXT UNIQUE, name TEXT,
    password_hash TEXT, role TEXT, created_at TEXT, updated_at TEXT)');
$db->exec('CREATE TABLE audit_logs (user_id INTEGER, action TEXT, resource TEXT, resource_id TEXT)');
$db->exec('CREATE TABLE sessions (user_id INTEGER, token_hash TEXT, remember_me INTEGER, expires_at TEXT)');
$users = new UserController($db);
$auth = new AuthController($db);
$password = 'Test!5' . bin2hex(random_bytes(12));
foreach (['admin', 'editor', 'product_manager', 'product_encoder', 'viewer'] as $role) {
    $credentials = ['email' => "$role@example.test", 'password' => $password];
    $user = $users->create($credentials + ['role' => $role], 1);
    $login = $auth->login($credentials);
    if ($user['role'] !== $role || $login['user']['role'] !== $role
        || isset($user['password_hash']) || isset($user['password'])) {
        throw new RuntimeException("Unexpected user response for $role");
    }
    expectStatus(403, fn () => $auth->login($credentials + ['administrator_portal' => true]));
}
foreach (['superadmin', 'unknown', null] as $role) {
    expectStatus(400, fn () => $users->create(['email' => 'invalid@example.test', 'password' => $password, 'role' => $role], 1));
}
if ((int) $db->query("SELECT COUNT(*) FROM audit_logs WHERE action = 'created' AND resource = 'users'")->fetchColumn() !== 5) {
    throw new RuntimeException('Unexpected user audit log count');
}
echo "User creation, login and content permissions passed.\n";
