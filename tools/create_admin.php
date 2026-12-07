<?php
// Create or reset an admin account from the command line:
//   php tools/create_admin.php <username>
// You will be asked for the password; it is stored only as a hash.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}

require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../db/config.php';

$username = $argv[1] ?? '';
if ($username === '') {
    fwrite(STDERR, "Usage: php tools/create_admin.php <username>\n");
    exit(1);
}

echo "Password for '$username' (min 8 chars): ";
$password = trim((string) fgets(STDIN));
if (strlen($password) < 8) {
    fwrite(STDERR, "Password must be at least 8 characters.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'admin';
$stmt = $conn->prepare(
    "INSERT INTO tbl_users (username, password, role) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE password = VALUES(password), role = VALUES(role)"
);
$stmt->bind_param("sss", $username, $hash, $role);
$stmt->execute();
echo "Admin '$username' saved.\n";
