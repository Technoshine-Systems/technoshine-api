<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AuditLogModel.php';

final class UserController
{
    private PDO $db;
    private UserModel $users;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->users = new UserModel($db);
    }

    public function index(): array
    {
        return $this->users->all();
    }

    public function show(string $id): array
    {
        $user = $this->users->find($id);
        if ($user === null) {
            throw new ApiException('User not found.', 404);
        }

        return $user;
    }

    public function create(array $data, int $actorUserId): array
    {
        $unknownFields = array_diff(array_keys($data), ['email', 'password', 'role']);
        if ($unknownFields !== []) {
            throw new ApiException(
                'Unsupported field(s): ' . implode(', ', $unknownFields),
                400
            );
        }

        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        $role = $data['role'] ?? 'editor';

        if (!is_string($email) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)
            || strlen(trim($email)) > 190) {
            throw new ApiException('A valid email address is required.', 400);
        }
        if (!is_string($password) || strlen($password) < 12 || strlen($password) > 72
            || preg_match('/[a-z]/', $password) !== 1
            || preg_match('/[A-Z]/', $password) !== 1
            || preg_match('/\d/', $password) !== 1
            || preg_match('/[^A-Za-z0-9]/', $password) !== 1) {
            throw new ApiException(
                'Password must be 12-72 bytes and contain lowercase, uppercase, number, and special characters.',
                400
            );
        }
        if (!is_string($role) || !in_array($role, ['admin', 'editor'], true)) {
            throw new ApiException('Role must be admin or editor.', 400);
        }

        $this->db->beginTransaction();
        try {
            $user = $this->users->create(trim($email), $password, $role);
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
