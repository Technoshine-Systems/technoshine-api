<?php
declare(strict_types=1);

final class AuthController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function login(array $data, ?callable $beforeSession = null): array
    {
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !is_string($password) || $password === '') {
            throw new ApiException('A valid email and password are required.', 400);
        }

        $statement = $this->db->prepare(
            'SELECT id, email, name, password_hash, role FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        if ($user === false || !password_verify($password, $user['password_hash'])) {
            throw new ApiException('Invalid email or password.', 401);
        }

        if (($data['administrator_portal'] ?? false) === true && $user['role'] !== 'superadmin') {
            throw new ApiException('Superadmin role is required to access the administrator portal.', 403);
        }

        if ($beforeSession !== null) {
            $beforeSession($user);
        }

        $rememberMe = ($data['remember_me'] ?? false) === true;
        $permanent = $rememberMe && in_array($user['role'], ['admin', 'superadmin'], true);
        $token = bin2hex(random_bytes(32));
        $expiresAt = $permanent
            ? null
            : new DateTimeImmutable($rememberMe ? '+30 days' : '+12 hours');
        $insert = $this->db->prepare(
            'INSERT INTO sessions (user_id, token_hash, remember_me, expires_at)
             VALUES (:user_id, :token_hash, :remember_me, :expires_at)'
        );
        $insert->execute([
            'user_id' => $user['id'],
            'token_hash' => hash('sha256', $token),
            'remember_me' => $rememberMe ? 1 : 0,
            'expires_at' => $expiresAt?->format('Y-m-d H:i:s'),
        ]);

        return [
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt?->format(DateTimeInterface::ATOM),
            'permanent' => $permanent,
            'user' => [
                'id' => (int) $user['id'],
                'name' => $user['name'] ?? null,
                'email' => $user['email'],
                'role' => $user['role'],
            ],
        ];
    }

    public function logout(?string $token): void
    {
        if ($token === null) {
            throw new ApiException('Bearer token is required.', 401);
        }

        $tokenHash = hash('sha256', $token);
        $statement = $this->db->prepare(
            'SELECT user_id FROM sessions WHERE token_hash = :token_hash LIMIT 1'
        );
        $statement->execute(['token_hash' => $tokenHash]);
        $userId = $statement->fetchColumn();
        if ($userId === false) {
            throw new ApiException('Unauthorized. Bearer token is invalid or expired.', 401);
        }

        $delete = $this->db->prepare('DELETE FROM sessions WHERE user_id = :user_id');
        $delete->execute(['user_id' => $userId]);
    }
}
