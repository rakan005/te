<?php
// Run only in a protected command-line shell, never from the web.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$admin_email = getenv('ADMIN_EMAIL') ?: '';
$admin_name = getenv('ADMIN_NAME') ?: '';
$admin_password = getenv('ADMIN_PASSWORD') ?: '';
$admin_specialty = getenv('ADMIN_SPECIALTY') ?: 'Workshop Organizer';
if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL) ||
    $admin_name === '' || strlen($admin_password) < 12) {
    fwrite(STDERR, "Set ADMIN_EMAIL, ADMIN_NAME and ADMIN_PASSWORD (12+ characters).\n");
    exit(1);
}
require __DIR__ . '/../config.php';
$hash = password_hash($admin_password, PASSWORD_DEFAULT);
$sql = 'INSERT INTO instructors (full_name,email,specialty,password_hash)
 VALUES (?, ?, ?, ?)
 ON DUPLICATE KEY UPDATE full_name=VALUES(full_name), specialty=VALUES(specialty), password_hash=VALUES(password_hash)';
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    fwrite(STDERR, "Failed to prepare statement.\n");
    exit(1);
}
mysqli_stmt_bind_param($stmt, 'ssss', $admin_name, $admin_email, $admin_specialty, $hash);
if (!mysqli_stmt_execute($stmt)) {
    fwrite(STDERR, "Could not create organizer.\n");
    exit(1);
}
echo "Organizer account created or updated. Remove ADMIN_PASSWORD from service variables.\n";
