<?php
require_once "../db/db.php";
require_once "../db/config.php";

// Get room_id from the AJAX request
$room_id = $_POST['room_id'];

// Fetch room details from the database
$room = $crud->getOneRecord('tbl_room', 'room_id', $room_id);

// Send room price as a JSON response
echo json_encode(['price' => $room['room_price']]);
?>
