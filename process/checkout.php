<?php
// Include necessary files and initialize the session
session_start();
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])){

    $room_id = $_GET['id'];

function copyRecord($sourceTable, $targetTable) {
    global $crud;

    $sourceData = $crud->getAllRecords($sourceTable);

    if ($sourceData) {
        // Loop through the source data and insert into the target table
        foreach ($sourceData as $data) {
            
            $targetData = array(
                'room_id' => $data['room_id'], // Replace with actual column names
                'addon_id' => $data['addon_id'],
                'addon_name' => $data['addon_name'],
                'quantity' => $data['quantity'],
                'price' => $data['price'],
                // Add more columns as needed
            );

            // Insert into the target table
            $crud->createRecord($targetTable, $targetData);
        }
}
}
// Usage: Call the function with source and target table names
copyRecord('temp_purchase', 'tbl_purchase');

$crud->delete('temp_purchase', 'room_id', $room_id);

echo 1;


}

?>
