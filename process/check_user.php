
<?php
require_once 'db/db.php'; 
require_once 'db/config.php'; 

$crud = new ProductCRUD($db_host, $db_username, $db_password, $db_name);

$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

if(isset($_GET['username'])) {

    $return = 0;
    $room_num = $_GET['username'];

    $sql = "SELECT * FROM tbl_users WHERE username = '$username'";
    $existingData = $crud->getSingleRow($sql);
    if($existingData){

        $return = 1;
    }
    

    echo $return;		
}				
?>