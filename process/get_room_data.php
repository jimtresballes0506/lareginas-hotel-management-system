<?php
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $get = "SELECT * FROM tbl_room WHERE room_id ='$id'";
    $room_info = $crud->getSingleRow($get);

    $return = '<form id="editForm" action="" method="post">
                    <div class="form-group">
                        <input type="hidden" name="room_category" id="room_category" value="' . $room_info['room_category'] . '">
                        <label for="room_category">Type of Room:</label>
                        <input type="text" class="form-control input-default" name="room_category" value="' . $room_info['room_category'] . '" required>
                        <br>
                        <input type="hidden" name="room_id" id="room_id" value="' . $room_info['room_id'] . '">
                        <label for="room_num">Room Number:</label>
                        <input type="text" class="form-control input-default" name="room_num" value="' . $room_info['room_num'] . '" required>
                        <br>
                        <input type="hidden" name="room_id" id="room_id" value="' . $room_info['room_id'] . '">
                        <label for="room_price">Room Price:</label>
                        <input type="text" class="form-control input-default" name="room_price" value="' . $room_info['room_price'] . '" required>
                        <br>
                        <input type="hidden" name="room_guestcount" id="room_guestcount" value="' . $room_info['room_guestcount'] . '">
                        <label for="room_guestcount">Guest Count:</label>
                        <input type="number" class="form-control input-default" name="room_guestcount" value="' . $room_info['room_guestcount'] . '" required>
                         <br>
                        <label for="room_status">Room Status:</label>
                        <div class="col-sm-12">
                            <select class="form-control" name="room_status">
                                <option selected hidden>'. $room_info['status'] .'</option>
                                <option>Available</option>
                                <option>Unavailable</option>
                            </select>
                        </div>
                        <br>
                        <input type="hidden" name="room_desc" id="room_desc" value="' . $room_info['room_desc'] . '">
                        <label for="room_desc">Room Description:</label>
                        <input type="text" class="form-control input-default" name="room_desc" value="' . $room_info['room_desc'] . '" required>
                         <br>
                        <button type="submit" name="saveBtn" class="btn btn-success btn-sm m-b-10 m-l-5">Save Changes</button>
                    </div>
                </form>';

    echo json_encode($return);
}
?>