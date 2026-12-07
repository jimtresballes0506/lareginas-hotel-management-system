<?php
// Access checks for AJAX endpoints: reply 403 instead of returning data.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function require_login_json() {
    if (empty($_SESSION['user_id'])) {
        http_response_code(403);
        header('Content-Type: application/json');
        exit(json_encode(['success' => false, 'message' => 'Please log in first.']));
    }
}

function require_admin_json() {
    require_login_json();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        exit(json_encode(['success' => false, 'message' => 'Admins only.']));
    }
}

/** Escape a value for safe output inside HTML. */
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
