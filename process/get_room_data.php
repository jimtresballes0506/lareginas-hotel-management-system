<?php
require_once "../db/db.php";
require_once "../db/config.php";
require_once __DIR__ . "/auth.php";
require_admin_json();

if(isset($_GET['id'])) {
    $room_info = $crud->getSingleRow("SELECT * FROM tbl_room WHERE room_id = ?", [(int) $_GET['id']]);
    if (!$room_info) {
        http_response_code(404);
        exit(json_encode('Not found'));
    }
    $room_info = array_map('e', $room_info);

    $return = '<form id="editForm" action="" method="post" enctype="multipart/form-data">

                    <div class="form-group">
                        <input type="hidden" name="room_category" id="room_category" value="' . $room_info['room_category'] . '">
                        <label for="room_category">Type of Room:</label>
                        <input type="text" class="form-control input-default" name="room_category" value="' . $room_info['room_category'] . '" oninput="capitalizeFirstLetter(this)"required>
                        <br>
                        <input type="hidden" name="hidden_room" id="hidden_room" value="' . $room_info['room_num'] . '">
                        <label for="room_num">Room Number:</label>
                        <input type="number" class="form-control input-default" name="room_num" id="room_num" onblur="check_room()" value="' . $room_info['room_num'] . '" required>
                        <br>
                        <input type="hidden" name="room_id" id="room_id" value="' . $room_info['room_id'] . '">
                        <label for="room_price">Room Price:</label>
                        <input type="number" class="form-control input-default" name="room_price" value="' . $room_info['room_price'] . '" required>
                        <br>
                        <input type="hidden" name="room_guestcount" id="room_guestcount" value="' . $room_info['room_guestcount'] . '">
                        <label for="room_guestcount">Guest Count:</label>
                        <input type="number" class="form-control input-default" name="room_guestcount" value="' . $room_info['room_guestcount'] . '" required>
                        <br>
                        <input type="hidden" name="room_desc" id="room_desc" value="' . $room_info['room_desc'] . '">
                        <label for="room_desc">Room Description:</label>
                        <input type="text" class="form-control input-default" name="room_desc" value="' . $room_info['room_desc'] . '" oninput="capitalizeFirstLetter(this)" required>
                         <br>
                        <label for="room_category">Image</label>
                        <input type="hidden" id="room_image" name="old_image" value="' . $room_info['room_image'] . '">
                        <input type="file" id="room_image" name="room_image" accept="image/*">
                        <button type="submit" name="saveBtn" class="btn btn-success btn-sm m-b-10 m-l-5">Save Changes</button>
                    </div>
                </form>';

    echo json_encode($return);
}

?>
