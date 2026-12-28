<?php
declare(strict_types=1);

final class UserModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(bool $includeSuperadmin = true): array
    {
        $sql = 'SELECT id, email, name, role, created_at, updated_at FROM users';
        if (!$includeSuperadmin) {
            $sql .= " WHERE role <> 'superadmin'";
        }
        $sql .= ' ORDER BY id DESC';

        return $this->db->query($sql)->fetchAll();
    }

    public function find(string $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, email, name, role, created_at, updated_at FROM users WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function create(string $email, string $password, string $role, ?string $name = null): array
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        if ($passwordHash === false) {
            throw new RuntimeException('The password could not be securely hashed.');
        }

        $statement = $this->db->prepare(
            'INSERT INTO users (name, email, password_hash, role)
             VALUES (:name, :email, :password_hash, :role)'
        );

        try {
            $statement->execute([
                'name' => $name,
                'email' => $email,
                'password_hash' => $passwordHash,
                'role' => $role,
            ]);
        } catch (PDOException $exception) {
            if (($exception->errorInfo[1] ?? null) === 1062) {
                throw new ApiException('A user with this email already exists.', 409);
            }
            throw $exception;
        }

        $user = $this->find((string) $this->db->lastInsertId());
        if ($user === null) {
            throw new RuntimeException('The created user could not be loaded.');
        }

        return $user;
    }
}
