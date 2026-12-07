<?php
require_once "../db/db.php";
require_once "../db/config.php";
require_once __DIR__ . "/auth.php";
require_admin_json();

if(isset($_GET['id'])) {
    $addon_info = $crud->getSingleRow("SELECT * FROM tbl_addons WHERE addon_id = ?", [(int) $_GET['id']]);
    if (!$addon_info) {
        http_response_code(404);
        exit(json_encode('Not found'));
    }
    $addon_info = array_map('e', $addon_info);

    $return = '<form id="editForm" action="" method="post" enctype="multipart/form-data">
    
    <div class="form-group">
        <select name="category" class="form-control" required>
            <option value="" selected disabled>Please Choose Category</option>
            <option value="Beverage">Beverage</option>
            <option value="Foods">Foods</option>
            <option value="Amenities">Amenities</option>
            <option value="Services">Services</option>
            <option value="Items">Items</option>
        </select>

        <input type="hidden" name="addon_id" id="addon_id" value="' . $addon_info['addon_id'] . '">

        <label for="addon_name">Name:</label>
        <input type="text" class="form-control input-default" name="addon_name" value="' . $addon_info['addon_name'] . '" oninput="capitalizeFirstLetter(this)" required>
        <br>

        <label for="addon_price">Price:</label>
        <input type="number" class="form-control input-default" name="addon_price" value="' . $addon_info['addon_price'] . '" required>
        <br>

        <label for="quantity">Quantity:</label>
        <input type="number" class="form-control input-default" name="quantity" value="' . $addon_info['quantity'] . '" required>
        <br>

        <label for="addon_desc">Description:</label>
        <input type="text" class="form-control input-default" name="addon_desc" value="' . $addon_info['addon_desc'] . '" oninput="capitalizeFirstLetter(this)" required>
        <br>
        <label for="addon_img">Image</label>
        <input type="hidden" id="addon_img" name="addon_img" value="' . $addon_info['addon_img'] . '">
        <input type="file" id="addon_img" name="addon_img" accept="image/*">
        <button type="submit" name="saveBtn" class="btn btn-success btn-sm m-b-10 m-l-5">Save Changes</button>
    </div>
</form>';

    echo json_encode($return);
}
?>