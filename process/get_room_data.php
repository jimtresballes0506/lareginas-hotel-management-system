<?php
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $get = "SELECT * FROM tbl_room WHERE room_id ='$id'";
    $room_info = $crud->getSingleRow($get);

    $return = '<form id="editForm" action="" method="post">
                    <div class="form-group">
                        <input type="hidden" name="room_id" id="room_id" value="' . $room_info['room_id'] . '">
                        <label for="room_num">Room Number:</label>
                        <input type="text" class="form-control input-default" name="room_num" value="' . $room_info['room_num'] . '" required>
                        <br>
                        <label for="room_num">Room Category:</label>
                        <div class="col-sm-12">
                            <select class="form-control" name="room_category">
                                <option disabled selected hidden>'. $room_info['room_category'] .'</option>
                                <option>Standard</option>
                                <option>Silver</option>
                                <option>Gold</option>
                                <option>VIP</option>
                                <option>Suite</option>
                                <option>Deluxe</option>
                            </select>
                        </div>
                        <br>
                        <label for="room_num">Room Status:</label>
                        <div class="col-sm-12">
                            <select class="form-control" name="room_status">
                                <option disabled selected hidden>'. $room_info['status'] .'</option>
                                <option>Available</option>
                                <option>Unavailable</option>
                            </select>
                        </div>
                        <br>
                        <button type="submit" name="saveBtn" class="btn btn-success btn-sm m-b-10 m-l-5">Save Changes</button>
                    </div>
                </form>';

    echo json_encode($return);
}
?>