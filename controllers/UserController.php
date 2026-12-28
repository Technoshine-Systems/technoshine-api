<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AuditLogModel.php';

final class UserController
{
    public const CREATABLE_ROLES = [
        'admin' => 'Admin',
        'editor' => 'Editor',
        'product_manager' => 'Product Manager',
        'product_encoder' => 'Product Encoder',
        'viewer' => 'Viewer',
    ];

    private PDO $db;
    private UserModel $users;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->users = new UserModel($db);
    }

    public function index(string $requesterRole): array
    {
        return $this->users->all($requesterRole === 'superadmin');
    }

    public function show(string $id, string $requesterRole): array
    {
        $user = $this->users->find($id);
        if ($user === null
            || ($user['role'] === 'superadmin' && $requesterRole !== 'superadmin')) {
            throw new ApiException('User not found.', 404);
        }

        return $user;
    }

    public function create(array $data, int $actorUserId): array
    {
        $unknownFields = array_diff(array_keys($data), ['name', 'email', 'password', 'role']);
        if ($unknownFields !== []) {
            throw new ApiException(
                'Unsupported field(s): ' . implode(', ', $unknownFields),
                400
            );
        }

        $name = $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        $role = array_key_exists('role', $data) ? $data['role'] : 'editor';

        if ($name !== null) {
            if (!is_string($name)) {
                throw new ApiException('Name must be a string of up to 120 characters.', 400);
            }
            $name = trim($name);
            $nameLength = function_exists('mb_strlen') ? mb_strlen($name) : strlen($name);
            if ($nameLength > 120) {
                throw new ApiException('Name must be a string of up to 120 characters.', 400);
            }
            $name = $name === '' ? null : $name;
        }

        if (!is_string($email) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)
            || strlen(trim($email)) > 190) {
            throw new ApiException('A valid email address is required.', 400);
        }
        if (!is_string($password) || strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")
            || preg_match('/[a-z]/', $password) !== 1
            || preg_match('/[A-Z]/', $password) !== 1
            || preg_match('/\d/', $password) !== 1
            || preg_match('/[^A-Za-z0-9]/', $password) !== 1) {
            throw new ApiException(
                'Password must be 12-72 bytes and contain lowercase, uppercase, number, and special characters.',
                400
            );
        }
        if (!is_string($role) || !isset(self::CREATABLE_ROLES[$role])) {
            throw new ApiException('Role must be one of: ' . implode(', ', array_keys(self::CREATABLE_ROLES)) . '.', 400);
        }

        $this->db->beginTransaction();
        try {
            $user = $this->users->create(trim($email), $password, $role, $name);
            (new AuditLogModel($this->db))->record(
                $actorUserId,
                'created',
                'users',
                (string) $user['id']
            );
            $this->db->commit();

            return $user;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}
