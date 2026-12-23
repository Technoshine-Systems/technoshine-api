<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/UserModel.php';

final class UserController
{
    private UserModel $users;

    public function __construct(PDO $db)
    {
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
}
