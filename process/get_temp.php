<?php
// Include necessary files and initialize the session
session_start();
require_once "../db/db.php";
require_once "../db/config.php";

// Assuming you have a function to get data from the temp_purchase table
$data = $crud->getAllRecords('temp_purchase');

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($data);
?>
