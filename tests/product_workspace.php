<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/ResourceController.php';
require_once __DIR__ . '/../models/ProductResource.php';

$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$db->exec('CREATE TABLE audit_logs (user_id INTEGER, action TEXT, resource TEXT, resource_id TEXT);
    CREATE TABLE product_categories (category_slug TEXT PRIMARY KEY, category_name TEXT, scene TEXT, sort_order INTEGER);
    CREATE TABLE product_items (product_code TEXT PRIMARY KEY, product_name TEXT, category_slug TEXT,
        product_type TEXT, tagline TEXT, accent TEXT, description TEXT, surfaces TEXT, features TEXT);
    CREATE TABLE product_guides (product_code TEXT PRIMARY KEY, instructions TEXT, caution TEXT, first_aid TEXT, storage TEXT);
    CREATE TABLE product_variants (slug TEXT PRIMARY KEY, product_code TEXT, size_label TEXT, sort_order INTEGER);
    CREATE TABLE product_price (variant_slug TEXT PRIMARY KEY, price DECIMAL, currency TEXT);
    CREATE VIEW product_catalog AS SELECT product_code, product_name, slug AS variant_slug, price
        FROM product_items JOIN product_variants USING(product_code) JOIN product_price ON variant_slug = slug');

$cases = [
    'product-categories' => [
        ['category_slug' => 'demo', 'category_name' => 'Example', 'scene' => 'demo', 'sort_order' => 1],
        ['category_name' => 'Demo'],
    ],
    'product-items' => [
        ['product_code' => 'C-1', 'product_name' => 'Item', 'category_slug' => 'demo', 'product_type' => 'Demo',
            'tagline' => 'Example', 'accent' => '#123456', 'description' => '[]', 'surfaces' => '[]', 'features' => '[]'],
        ['product_name' => 'Updated'],
    ],
    'product-guides' => [
        ['product_code' => 'C-1', 'instructions' => '{}', 'first_aid' => '[]', 'caution' => 'Example', 'storage' => 'Example'],
        ['storage' => 'Demo'],
    ],
    'product-variants' => [
        ['slug' => 'demo-small', 'product_code' => 'C-1', 'size_label' => 'Small', 'sort_order' => 1],
        ['size_label' => 'Medium'],
    ],
    'product-price' => [
        ['variant_slug' => 'demo-small', 'price' => null, 'currency' => 'PHP'],
        ['price' => 149.5],
    ],
];

foreach ($cases as $resource => [$create, $update]) {
    $model = new ProductResource($db, $resource);
    $controller = new ResourceController($db, $model, $resource, $resource, 1);
    $id = $create[ProductResource::TABLES[$resource]['key']];
    $controller->store($create);
    $controller->update($id, $update);
    if (array_diff_assoc($update, $controller->show($id)) !== []) {
        throw new RuntimeException('Update failed for ' . $resource);
    }
    $log = $db->prepare('SELECT COUNT(*) FROM audit_logs WHERE resource = ? AND resource_id = ?');
    $log->execute([$resource, $id]);
    if ((int) $log->fetchColumn() !== 2) {
        throw new RuntimeException('Unexpected audit ID for ' . $resource);
    }
}
$catalog = new ProductResource($db, 'product-catalog');
if (count($catalog->all()) !== 1 || $catalog->find('demo-small')['price'] !== 149.5) {
    throw new RuntimeException('Catalog did not reflect updated product data.');
}
echo "Product reads, inserts, updates and audit IDs passed.\n";
