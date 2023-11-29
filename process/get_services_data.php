<?php
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $get = "SELECT * FROM tbl_services WHERE services_id ='$id'";
    $services_info = $crud->getSingleRow($get);

    $return = '<form id="editForm" action="" method="post">
                    <div class="form-group">
                        <input type="hidden" name="services_id" id="services_id" value="' . $services_info['services_id'] . '">
                        <label for="food_name">Service Name:</label>
                        <input type="text" class="form-control input-default" name="services_name" value="' . $services_info['services_name'] . '" required>
                        <br>
                        <label for="food_price">Service Price:</label>
                        <input type="text" class="form-control input-default" name="services_price" value="' . $services_info['services_price'] . '" required>
                        <br>
                        <button type="submit" name="saveBtn" class="btn btn-success btn-sm m-b-10 m-l-5">Save Changes</button>
                    </div>
                </form>';

    echo json_encode($return);
}
?>