<?php
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])) {

    $id = $_GET['id'];

    $get = "SELECT * FROM tbl_addons WHERE addon_id ='$id'";

    $addons = $crud->getSingleRow($get);

    $return = '<form id="editForm" action="" method="post">
                    <div class="form-group">
                    <div class="form-group">
                        <label for="image"></label>
                        <input type="file" id="image" name="image" accept="image/*" required>
                    </div>
                        <input type="hidden" name="addon_id" id="addon_id" value="' . $addons['addon_id'] . '">
                        <label for="addon_name">Addon Name:</label>
                        <input type="text" class="form-control input-default" name="addon_name" value="' . $addons['addon_name'] . '" required>
                        <br>
                        <label for="addon_price">Addon Price:</label>
                        <input type="text" class="form-control input-default" name="addon_price" value="' . $addons['addon_price'] . '" required>
                        <br>
                        <label for="category">Addon Category:</label>
                        <input type="text" class="form-control input-default" name="category" value="' . $addons['category'] . '" required>
                        <br>
                        <button type="submit" name="saveBtn" class="btn btn-success btn-sm m-b-10 m-l-5">Save Changes</button>
                    </div>
                </form>';

    echo json_encode($return);
}
?>