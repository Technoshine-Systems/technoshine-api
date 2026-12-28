<?php
declare(strict_types=1);

final class ApiException extends RuntimeException
{
    public int $statusCode;
    public array $details;

    public function __construct(string $message, int $statusCode, array $details = [])
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
        $this->details = $details;
    }
}

final class AuthMiddleware
{
    public static function requireUser(PDO $db): array
    {
        $token = self::bearerToken();
        if ($token === null) {
            throw new ApiException('Unauthorized. Bearer token is required.', 401);
        }

        $statement = $db->prepare(
            'SELECT users.id, users.email, users.name, users.role
             FROM sessions
             INNER JOIN users ON users.id = sessions.user_id
             WHERE sessions.token_hash = :token_hash
               AND (sessions.expires_at IS NULL OR sessions.expires_at > NOW())
             LIMIT 1'
        );
        $statement->execute(['token_hash' => hash('sha256', $token)]);
        $user = $statement->fetch();

        if ($user === false) {
            throw new ApiException('Unauthorized. Bearer token is invalid or expired.', 401);
        }

        return $user;
    }

    public static function bearerToken(): ?string
    {
        $authorization = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if ($authorization === '' && function_exists('getallheaders')) {
            $headers = getallheaders();
            if (is_array($headers)) {
                foreach ($headers as $name => $value) {
                    if (strcasecmp((string) $name, 'Authorization') === 0) {
                        $authorization = (string) $value;
                        break;
                    }
                }
            }
        }

        if (preg_match('/^Bearer\s+([a-f0-9]{64})$/i', trim($authorization), $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }
}
