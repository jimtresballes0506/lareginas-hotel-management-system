<?php
require_once "../db/db.php";
require_once "../db/config.php";
require_once __DIR__ . "/auth.php";
require_login_json();

// Get room_id from the AJAX request
$room_id = (int) ($_POST['room_id'] ?? 0);

// Fetch room details from the database
$room = $crud->getOneRecord('tbl_room', 'room_id', $room_id);

// Send room price as a JSON response
echo json_encode(['price' => $room ? $room['room_price'] : null]);
?>
