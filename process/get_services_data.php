<?php
require_once "../db/db.php";
require_once "../db/config.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $get = "SELECT * FROM tbl_services WHERE services_id ='$id'";
    $services_info = $crud->getSingleRow($get);

    $return = '<form id="editForm" action="" method="post">
                    <div class="form-group">
                        <input type="hidden" name="services_id" id="services_id" value="' . $services_info['services_id'] . '">
                        <label for="services_name">Service Name:</label>
                        <input type="text" class="form-control input-default" name="services_name" value="' . $services_info['services_name'] . '" required>
                        <br>
                        <label for="service_price">Service Price:</label>
                        <input type="text" class="form-control input-default" name="services_price" value="' . $services_info['services_price'] . '" required>
                        <br>
                        <input type="hidden" name="services_desc" id="services_desc" value="' . $services_info['services_desc'] . '">
                        <label for="services_desc">Service Description:</label>
                        <input type="text" class="form-control input-default" name="services_desc" value="' . $services_info['services_desc'] . '" required>
                        <br>
                        <label for="services_status">Service Status:</label>
                        <div class="col-sm-12">
                            <select class="form-control" name="services_status">
                                <option selected hidden>'. $services_info['status'] .'</option>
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