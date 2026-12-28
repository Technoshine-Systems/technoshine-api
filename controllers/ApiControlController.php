<?php
declare(strict_types=1);

require_once __DIR__ . '/../helpers/ApiAccessControl.php';

final class ApiControlController
{
    private const MIGRATION_MESSAGE = 'API controls are unavailable. Make sure migrations/008_create_api_controls.sql and migrations/009_expand_api_controls.sql have been applied.';

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function index(): array
    {
        try {
            $states = ApiAccessControl::states($this->db);
        } catch (Throwable $exception) {
            error_log('Failed to load API controls: ' . $exception->getMessage());
            throw new ApiException(self::MIGRATION_MESSAGE, 503);
        }

        return [
            'admin_blocked' => (bool) ($states[ApiAccessControl::SIDE_ADMIN]['blocked'] ?? false),
            'public_blocked' => (bool) ($states[ApiAccessControl::SIDE_PUBLIC]['blocked'] ?? false),
            'controls' => array_values($states),
        ];
    }

    public function update(array $data): array
    {
        if ($data === []) {
            throw new ApiException('Request body must contain key with blocked/message, or admin_blocked/public_blocked.', 400);
        }

        if (array_key_exists('key', $data)) {
            return $this->updateSingleControl($data);
        }

        return $this->updateLegacyFlags($data);
    }

    private function updateSingleControl(array $data): array
    {
        $unknownFields = array_diff(array_keys($data), ['key', 'blocked', 'message']);
        if ($unknownFields !== []) {
            throw new ApiException('Unsupported field(s): ' . implode(', ', $unknownFields), 400);
        }

        $definitions = ApiAccessControl::definitions();
        $key = $data['key'];
        if (!is_string($key) || !isset($definitions[$key])) {
            throw new ApiException(
                'Unknown control key. Use one of: ' . implode(', ', array_keys($definitions)) . '.',
                400
            );
        }

        $hasBlocked = array_key_exists('blocked', $data);
        $hasMessage = array_key_exists('message', $data);
        if (!$hasBlocked && !$hasMessage) {
            throw new ApiException('Request body must include blocked or message.', 400);
        }

        $blocked = $hasBlocked ? $this->normalizeBoolean($data['blocked'], 'blocked') : null;
        $message = null;
        if ($hasMessage) {
            $rawMessage = $data['message'] === null ? '' : $data['message'];
            if (!is_string($rawMessage)) {
                throw new ApiException('message must be a string.', 400);
            }
            $trimmed = trim($rawMessage);
            $length = function_exists('mb_strlen') ? mb_strlen($trimmed) : strlen($trimmed);
            if ($length > ApiAccessControl::MAX_MESSAGE_LENGTH) {
                throw new ApiException(
                    sprintf('message must be %d characters or fewer.', ApiAccessControl::MAX_MESSAGE_LENGTH),
                    400
                );
            }
            $message = $trimmed;
        }

        try {
            ApiAccessControl::setControl($this->db, $key, $blocked, $message);
        } catch (Throwable $exception) {
            error_log('Failed to update API controls: ' . $exception->getMessage());
            throw new ApiException(self::MIGRATION_MESSAGE, 503);
        }

        return $this->index();
    }

    private function updateLegacyFlags(array $data): array
    {
        $unknownFields = array_diff(array_keys($data), ['admin_blocked', 'public_blocked']);
        if ($unknownFields !== []) {
            throw new ApiException('Unsupported field(s): ' . implode(', ', $unknownFields), 400);
        }

        $updates = [];
        foreach (['admin_blocked' => ApiAccessControl::SIDE_ADMIN, 'public_blocked' => ApiAccessControl::SIDE_PUBLIC] as $field => $key) {
            if (!array_key_exists($field, $data)) {
                continue;
            }
            $updates[$key] = $this->normalizeBoolean($data[$field], $field);
        }
        if ($updates === []) {
            throw new ApiException('Request body must contain admin_blocked or public_blocked.', 400);
        }

        try {
            foreach ($updates as $key => $blocked) {
                ApiAccessControl::setControl($this->db, $key, $blocked, null);
            }
        } catch (Throwable $exception) {
            error_log('Failed to update API controls: ' . $exception->getMessage());
            throw new ApiException(self::MIGRATION_MESSAGE, 503);
        }

        return $this->index();
    }

    private function normalizeBoolean($value, string $field): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if ($value === 1 || $value === '1') {
            return true;
        }
        if ($value === 0 || $value === '0') {
            return false;
        }

        throw new ApiException(sprintf('%s must be true or false.', $field), 400);
    }
}
