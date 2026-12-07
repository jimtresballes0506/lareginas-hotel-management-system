<?php
// Include necessary files and initialize the session
session_start();
require_once "../db/db.php";
require_once "../db/config.php";
require_once __DIR__ . "/auth.php";
require_login_json();

// Assuming you have a function to get data from the temp_purchase table
$sql = "SELECT SUM(quantity) AS qty, price, addon_name, addon_id FROM temp_purchase GROUP BY addon_id";
$data = $crud->read($sql);

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($data);
?>
