<?php
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $get = "SELECT * FROM tbl_foods WHERE food_id ='$id'";
    $food_info = $crud->getSingleRow($get);

    $return = '<form id="editForm" action="" method="post">
                    <div class="form-group">
                        <input type="hidden" name="food_id" id="food_id" value="' . $food_info['food_id'] . '">
                        <label for="food_name">Food Name:</label>
                        <input type="text" class="form-control input-default" name="food_name" value="' . $food_info['food_name'] . '" required>
                        <br>
                        <label for="food_price">Food Price:</label>
                        <input type="text" class="form-control input-default" name="food_price" value="' . $food_info['food_price'] . '" required>
                        <br>
                        <input type="hidden" name="food_desc" id="food_desc" value="' . $food_info['food_desc'] . '">
                        <label for="food_desc">Food Description:</label>
                        <input type="text" class="form-control input-default" name="food_desc" value="' . $food_info['food_desc'] . '" required>
                        <br>
                        <label for="food_status">Food Status:</label>
                        <div class="col-sm-12">
                            <select class="form-control" name="food_status">
                                <option selected hidden>'. $food_info['status'] .'</option>
                                <option>Available</option>
                                <option>Unavailable</option>
                            </select>
                        </div>
                        <button type="submit" name="saveBtn" class="btn btn-success btn-sm m-b-10 m-l-5">Save Changes</button>
                    </div>
                </form>';

    echo json_encode($return);
}
?>