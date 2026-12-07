<?php
// Include necessary files and initialize the session
session_start();
require_once "../db/db.php";
require_once "../db/config.php";
require_once __DIR__ . "/auth.php";
require_login_json();

// Check if the AJAX request is sent
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $addon_id = (int) $_GET['id'];

    $deleted = $crud->delete('temp_purchase', 'addon_id', $addon_id);

    if ($deleted) {
        echo json_encode(['success' => true, 'message' => 'Addon removed from the cart successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to remove addon from the cart']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
