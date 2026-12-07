<?php
// Include necessary files and initialize the session
session_start();
require_once "../db/db.php";
require_once "../db/config.php";
require_once __DIR__ . "/auth.php";
require_login_json();

// Check if the AJAX request is sent
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addon_id'])) {
    // Assuming you have an 'addon_id' parameter in the AJAX request
    $addon_id = (int) $_POST['addon_id'];
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
    $room_id  = (int) ($_POST['room_id'] ?? 0);


        // Fetch the addon details from the database
        $addon = $crud->getOneRecord('tbl_addons', 'addon_id', $addon_id);

        if ($addon) {
            // Add a new record to temp_purchase

            if($addon['quantity'] >= $quantity){

                $newQuantity = $addon['quantity'] - $quantity;

                // Update the quantity in the database
                $updateData = array('quantity' => $newQuantity);
                $crud->update('tbl_addons', 'addon_id = ?', $updateData, [$addon_id]);
                
            }

            $addonData = array(
                'addon_id' => $addon['addon_id'],
                'room_id' => $room_id,
                'addon_name' => $addon['addon_name'],
                'price' => $addon['addon_price'],
                'quantity' => $quantity
            );

            $crud->createRecord('temp_purchase', $addonData);

            // Return a response (You can customize this based on your needs)
            echo json_encode(['success' => true, 'message' => 'Addon added to the cart successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Addon not found']);
        }
    }
?>
