<?php
declare(strict_types=1);

abstract class ResourceModel
{
    protected PDO $db;
    private string $table;
    private string $primaryKey;
    private array $fields;
    private array $requiredFields;

    protected function __construct(
        PDO $db,
        string $table,
        string $primaryKey,
        array $fields,
        array $requiredFields
    ) {
        $this->db = $db;
        $this->table = $table;
        $this->primaryKey = $primaryKey;
        $this->fields = $fields;
        $this->requiredFields = $requiredFields;
    }

    public function recordId(array $record): string
    {
        return (string) $record[$this->primaryKey];
    }

    public function all(): array
    {
        $statement = $this->db->query(
            sprintf('SELECT * FROM `%s` ORDER BY `%s` DESC', $this->table, $this->primaryKey)
        );

        return $statement->fetchAll();
    }

    public function find(string $id): ?array
    {
        $statement = $this->db->prepare(
            sprintf('SELECT * FROM `%s` WHERE `%s` = :id LIMIT 1', $this->table, $this->primaryKey)
        );
        $statement->execute(['id' => $id]);
        $record = $statement->fetch();

        return $record === false ? null : $record;
    }

    public function create(array $data): array
    {
        $data = $this->filterAndValidate($data, true);
        $columns = array_keys($data);
        $quotedColumns = array_map(static fn (string $column): string => '`' . $column . '`', $columns);
        $placeholders = array_map(static fn (string $column): string => ':' . $column, $columns);
        $statement = $this->db->prepare(
            sprintf(
                'INSERT INTO `%s` (%s) VALUES (%s)',
                $this->table,
                implode(', ', $quotedColumns),
                implode(', ', $placeholders)
            )
        );
        $statement->execute($data);

        $id = $data[$this->primaryKey] ?? $this->db->lastInsertId();
        $record = $this->find((string) $id);
        if ($record === null) {
            throw new RuntimeException('The created record could not be loaded.');
        }

        return $record;
    }

    public function update(string $id, array $data): ?array
    {
        $data = $this->filterAndValidate($data, false);
        $assignments = [];
        foreach (array_keys($data) as $column) {
            $assignments[] = sprintf('`%s` = :%s', $column, $column);
        }
        $data['__id'] = $id;

        $statement = $this->db->prepare(
            sprintf(
                'UPDATE `%s` SET %s WHERE `%s` = :__id',
                $this->table,
                implode(', ', $assignments),
                $this->primaryKey
            )
        );
        $statement->execute($data);

        return $this->find($id);
    }

    public function delete(string $id): bool
    {
        $statement = $this->db->prepare(
            sprintf('DELETE FROM `%s` WHERE `%s` = :id', $this->table, $this->primaryKey)
        );
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    private function filterAndValidate(array $data, bool $creating): array
    {
        $unknownFields = array_diff(array_keys($data), $this->fields);
        if ($unknownFields !== []) {
            throw new ApiException(
                'Unsupported field(s): ' . implode(', ', $unknownFields),
                400
            );
        }

        if ($data === []) {
            throw new ApiException('Request body must contain at least one supported field.', 400);
        }

        if (!$creating && in_array($this->primaryKey, $this->fields, true)
            && array_key_exists($this->primaryKey, $data)) {
            throw new ApiException('The primary key cannot be changed.', 400);
        }

        if ($creating) {
            $missingFields = array_diff($this->requiredFields, array_keys($data));
            if ($missingFields !== []) {
                throw new ApiException(
                    'Missing required field(s): ' . implode(', ', $missingFields),
                    400
                );
            }
        }

        foreach ($this->requiredFields as $field) {
            if (array_key_exists($field, $data) && ($data[$field] === '' || $data[$field] === null)) {
                throw new ApiException(sprintf('%s cannot be empty.', $field), 400);
            }
        }

        return $data;
    }
}
