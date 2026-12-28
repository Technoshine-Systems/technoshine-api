<?php
declare(strict_types=1);

require_once __DIR__ . '/ResourceModel.php';

final class ProductResource extends ResourceModel
{
    // Only these resources may be used to construct a product query.
    public const TABLES = [
        'product-catalog' => [
            'name' => 'Product catalog', 'key' => 'variant_slug',
            'required' => [], 'optional' => [],
        ],
        'product-categories' => [
            'name' => 'Product category', 'key' => 'category_slug',
            'required' => ['category_slug', 'category_name', 'scene', 'sort_order'],
            'optional' => [],
        ],
        'product-items' => [
            'name' => 'Product item', 'key' => 'product_code',
            'required' => ['product_code', 'product_name', 'category_slug', 'product_type', 'tagline',
                'accent', 'description', 'surfaces', 'features'],
            'optional' => ['form', 'photo'],
        ],
        'product-guides' => [
            'name' => 'Product guide', 'key' => 'product_code',
            'required' => ['product_code', 'instructions', 'caution', 'first_aid', 'storage'],
            'optional' => ['specifications'],
        ],
        'product-variants' => [
            'name' => 'Product variant', 'key' => 'slug',
            'required' => ['slug', 'product_code', 'size_label', 'sort_order'],
            'optional' => ['manufactured_on', 'expires_on'],
        ],
        'product-price' => [
            'name' => 'Product price', 'key' => 'variant_slug',
            'required' => ['variant_slug'], 'optional' => ['price', 'currency'],
        ],
    ];

    public function __construct(PDO $db, string $resource)
    {
        $table = self::TABLES[$resource] ?? throw new ApiException('Unknown product table.', 404);
        parent::__construct(
            $db,
            str_replace('-', '_', $resource),
            $table['key'],
            array_merge($table['required'], $table['optional']),
            $table['required']
        );
    }

    public static function requireAction(string $resource, string $method, ?string $id): void
    {
        if ($method === 'GET') {
            return;
        }
        if ($resource !== 'product-catalog' && (
            ($method === 'POST' && $id === null)
            || (in_array($method, ['PUT', 'PATCH'], true) && $id !== null)
        )) {
            return;
        }
        throw new ApiException('This product action is not allowed.', 403);
    }

    public function create(array $data): array
    {
        return parent::create($this->validateProduct($data));
    }

    public function update(string $id, array $data): ?array
    {
        return parent::update($id, $this->validateProduct($data));
    }

    private function validateProduct(array $data): array
    {
        $patterns = [
            'category_slug' => '/^[a-z0-9][a-z0-9_-]{0,63}$/D',
            'slug' => '/^[a-z0-9][a-z0-9.-]{0,149}$/D',
            'variant_slug' => '/^[a-z0-9][a-z0-9.-]{0,149}$/D',
            'product_code' => '/^[A-Za-z0-9][A-Za-z0-9._-]{0,31}$/D',
            'scene' => '/^[A-Za-z0-9_-]{1,120}$/D',
            'photo' => '/^[A-Za-z0-9_-]{1,120}$/D',
            'accent' => '/^#[a-fA-F0-9]{6}$/D',
            'currency' => '/^[A-Z]{3}$/D',
            'price' => '/^\d{1,10}(?:\.\d{1,2})?$/D',
            'sort_order' => '/^\d{1,5}$/D',
        ];
        foreach ($data as $key => $value) {
            if ($value === null && in_array($key, ['form', 'photo', 'specifications', 'price', 'manufactured_on', 'expires_on'], true)) {
                continue;
            }
            if (in_array($key, ['description', 'surfaces', 'features', 'instructions', 'specifications', 'first_aid'], true)) {
                $json = is_string($value) ? json_decode($value) : $value;
                if ($key === 'instructions' ? !is_object($json) && !(is_array($json) && !array_is_list($json))
                    : !is_array($json) || !array_is_list($json)) {
                    throw new ApiException('Invalid JSON structure for ' . $key . '.', 400);
                }
                $data[$key] = json_encode($json, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                continue;
            }
            if (!is_string($value) && !is_int($value) && !is_float($value)) {
                throw new ApiException('Invalid value for ' . $key . '.', 400);
            }
            if (isset($patterns[$key]) && !preg_match($patterns[$key], (string) $value)) {
                throw new ApiException('Invalid value for ' . $key . '.', 400);
            }
            if ($key === 'sort_order' && (int) $value > 65535) {
                throw new ApiException('Sort order must be between 0 and 65535.', 400);
            }
            if (in_array($key, ['manufactured_on', 'expires_on'], true)) {
                $date = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $value);
                if (!$date || $date->format('Y-m-d') !== $value) {
                    throw new ApiException('Invalid date for ' . $key . '.', 400);
                }
            }
        }
        return $data;
    }
}
