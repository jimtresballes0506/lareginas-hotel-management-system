<?php
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $get = "SELECT * FROM tbl_beverages WHERE beverage_id ='$id'";
    $beverage_info = $crud->getSingleRow($get);

    $return = '<form id="editForm" action="" method="post">
                    <div class="form-group">
                        <input type="hidden" name="beverage_id" id="beverage_id" value="' . $beverage_info['beverage_id'] . '">
                        <label for="beverage_name">Beverage Name:</label>
                        <input type="text" class="form-control input-default" name="beverage_name" value="' . $beverage_info['beverage_name'] . '" required>
                        <br>
                        <label for="beverage_price">Beverage Price:</label>
                        <input type="text" class="form-control input-default" name="beverage_price" value="' . $beverage_info['beverage_price'] . '" required>
                        <br>
                        <input type="hidden" name="beverage_desc" id="beverage_desc" value="' . $beverage_info['beverage_desc'] . '">
                        <label for="beverage_desc">Beverages Description:</label>
                        <input type="text" class="form-control input-default" name="beverage_desc" value="' . $beverage_info['beverage_desc'] . '" required>
                        <br>
                        <label for="Beverages_status">Beverage Status:</label>
                        <div class="col-sm-12">
                            <select class="form-control" name="status">
                                <option selected hidden>'. $beverage_info['status'] .'</option>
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