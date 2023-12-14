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
                        <label for="item_name">Item Name:</label>
                        <input type="text" class="form-control input-default" name="item_name" value="' . $item_info['name'] . '" required>
                        <br>
                        <label for="item_price">Item Price:</label>
                        <input type="text" class="form-control input-default" name="item_price" value="' . $item_info['price'] . '" required>
                        <br>
                        <input type="hidden" name="item_desc" id="item_desc" value="' . $item_info['item_desc'] . '">
                        <label for="item_desc">Item Name:</label>
                        <input type="text" class="form-control input-default" name="item_desc" value="' . $item_info['item_desc'] . '" required>
                        <br>
                        <label for="item_status">Service Status:</label>
                        <div class="col-sm-12">
                            <select class="form-control" name="item_status">
                                <option selected hidden>'. $item_info['status'] .'</option>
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