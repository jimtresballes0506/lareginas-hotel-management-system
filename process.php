<?php

require_once "db/db.php";

$db_host = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "regina_db";

$crud = new ProductCRUD($db_host, $db_username, $db_password, $db_name);

$tableName = "tbl_booking"; // Replace with your table name
$latestId = $crud->getLatestId($tableName);

if ($latestId !== false) {

    $cond = 'booking_id = '.$latestId;

        $data2 = [
            'foods' => 'Adobo'
        ];

        $crud->updateData($tableName, $cond, $data2);

} else {
    echo "Error fetching the latest ID.";
}
?>