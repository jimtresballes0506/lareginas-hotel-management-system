<?php
require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/../db/config.php';

if (isset($_GET['username'])) {
    $username = trim($_GET['username']);

    $stmt = $conn->prepare("SELECT 1 FROM tbl_users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $exists = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    echo $exists ? 1 : 0;
}
