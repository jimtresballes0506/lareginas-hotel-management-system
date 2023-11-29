<?php
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $get = "SELECT * FROM tbl_items WHERE item_id ='$id'";
    $item_info = $crud->getSingleRow($get);

    $return = '<form id="editForm" action="" method="post">
                    <div class="form-group">
                        <input type="hidden" name="item_id" id="item_id" value="' . $item_info['item_id'] . '">
                        <label for="food_name">Item Name:</label>
                        <input type="text" class="form-control input-default" name="item_name" value="' . $item_info['name'] . '" required>
                        <br>
                        <label for="food_price">Item Price:</label>
                        <input type="text" class="form-control input-default" name="item_price" value="' . $item_info['price'] . '" required>
                        <br>
                        <button type="submit" name="saveBtn" class="btn btn-success btn-sm m-b-10 m-l-5">Save Changes</button>
                    </div>
                </form>';

    echo json_encode($return);
}
?>