<?php
declare(strict_types=1);

$databaseName = getenv('DB_NAME');
$databaseUser = getenv('DB_USER');

$databaseName = $databaseName === false || $databaseName === ''
    ? 'technosh_data_ojt'
    : $databaseName;
$databaseUser = $databaseUser === false || $databaseUser === ''
    ? 'root'
    : $databaseUser;

$databaseHost = getenv('DB_HOST') ?: '127.0.0.1';
$databasePort = getenv('DB_PORT') ?: '3306';
$databasePassword = getenv('DB_PASSWORD');

try {
    return new PDO(
        sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $databaseHost,
            $databasePort,
            $databaseName
        ),
        $databaseUser,
        $databasePassword === false ? '' : $databasePassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Connection failed: ' . $exception->getMessage());
    throw new ApiException('Connection failed', 503);
}
