<?php
declare(strict_types=1);

$localPasswordFile = 'C:/ProgramData/CrimeReporting/db_password.txt';
$localPassword = is_readable($localPasswordFile)
    ? trim((string) file_get_contents($localPasswordFile))
    : '';

return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_NAME') ?: 'crime_reporting',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : $localPassword,
];
