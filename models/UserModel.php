<?php
declare(strict_types=1);

final class UserModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $statement = $this->db->query(
            'SELECT id, email, role, created_at, updated_at FROM users ORDER BY id DESC'
        );

        return $statement->fetchAll();
    }

    public function find(string $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, email, role, created_at, updated_at FROM users WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }
}
