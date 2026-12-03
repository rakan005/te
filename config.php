<?php
// Database config for XAMPP or Railway. Keep passwords in environment variables.
$production = getenv('RAILWAY_ENVIRONMENT_NAME') !== false || getenv('APP_ENV') === 'production';
$host = getenv('MYSQLHOST') ?: (getenv('DB_HOST') ?: 'localhost');
$username = getenv('MYSQLUSER') ?: (getenv('DB_USER') ?: 'root');
$password = getenv('MYSQLPASSWORD');
if ($password === false) { $password = getenv('DB_PASSWORD'); }
if ($password === false) { $password = ''; }
$database = getenv('MYSQLDATABASE') ?: (getenv('DB_NAME') ?: 'campus_workshop_db');
$port = (int)(getenv('MYSQLPORT') ?: (getenv('DB_PORT') ?: 3306));

if ($production && !getenv('MYSQLHOST') && !getenv('DB_HOST')) {
    http_response_code(503);
    exit('Database connection is not configured.');
}
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect($host, $username, $password, $database, $port);
if (!$conn) {
    error_log('Campus Workshop: MySQL connection failed.');
    http_response_code(503);
    exit('Database temporarily unavailable.');
}
mysqli_set_charset($conn, 'utf8mb4');

$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $is_https,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
?>