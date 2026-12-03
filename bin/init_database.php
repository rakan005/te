<?php
// Railway startup: initialize the five tables if they are missing.
// CLI only; the SQL has CREATE TABLE IF NOT EXISTS and no demo user passwords.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../config.php';
$path = __DIR__ . '/../database/production_schema.sql';
$sql = file_get_contents($path);
if (!$sql || !mysqli_multi_query($conn, $sql)) {
    fwrite(STDERR, "Database schema initialization failed.\n");
    exit(1);
}
do {
    $result = mysqli_store_result($conn);
    if ($result) {
        mysqli_free_result($result);
    }
} while (mysqli_next_result($conn));
if (mysqli_errno($conn)) {
    fwrite(STDERR, "Database migration error: " . mysqli_error($conn) . "\n");
    exit(1);
}
echo "Database tables verified.\n";

// Optional first-time admin bootstrap, with credentials held in Railway variables.
// Existing organizer passwords are deliberately NOT overwritten on restart.
$adminEmail = getenv('INITIAL_ADMIN_EMAIL') ?: '';
$adminPassword = getenv('INITIAL_ADMIN_PASSWORD') ?: '';
if ($adminEmail !== '' || $adminPassword !== '') {
    $adminName = getenv('INITIAL_ADMIN_NAME') ?: 'Campus Organizer';
    if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL) || strlen($adminPassword) < 12) {
        fwrite(STDERR, "Initial admin email or password is invalid.\n");
        exit(1);
    }
    $lookup = mysqli_prepare($conn, 'SELECT instructor_id FROM instructors WHERE email = ?');
    mysqli_stmt_bind_param($lookup, 's', $adminEmail);
    mysqli_stmt_execute($lookup);
    mysqli_stmt_store_result($lookup);
    $exists = mysqli_stmt_num_rows($lookup) > 0;
    mysqli_stmt_close($lookup);
    if (!$exists) {
        $hash = password_hash($adminPassword, PASSWORD_DEFAULT);
        $specialty = 'Workshop Organizer';
        $create = mysqli_prepare($conn,
            'INSERT INTO instructors (full_name,email,specialty,password_hash) VALUES (?,?,?,?)');
        mysqli_stmt_bind_param($create, 'ssss', $adminName, $adminEmail, $specialty, $hash);
        if (!mysqli_stmt_execute($create)) {
            fwrite(STDERR, "Failed to create the first organizer.\n");
            exit(1);
        }
        mysqli_stmt_close($create);
        echo "Initial organizer created. Remove INITIAL_ADMIN_PASSWORD after the first deploy.\n";
    }
}
