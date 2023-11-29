<?php
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $get = "SELECT * FROM tbl_amenities WHERE amenities_id ='$id'";
    $amenities_info = $crud->getSingleRow($get);

    $return = '<form id="editForm" action="" method="post">
                    <div class="form-group">
                        <input type="hidden" name="amenities_id" id="amenities_id" value="' . $amenities_info['amenities_id'] . '">
                        <label for="food_name">Amenities Name:</label>
                        <input type="text" class="form-control input-default" name="amenities_name" value="' . $amenities_info['amenities_name'] . '" required>
                        <br>
                        <label for="food_price">Amenities Price:</label>
                        <input type="text" class="form-control input-default" name="amenities_price" value="' . $amenities_info['amenities_price'] . '" required>
                        <br>
                        <button type="submit" name="saveBtn" class="btn btn-success btn-sm m-b-10 m-l-5">Save Changes</button>
                    </div>
                </form>';

    echo json_encode($return);
}
?>