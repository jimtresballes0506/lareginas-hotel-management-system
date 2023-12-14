<?php
require_once "db/db.php";
require_once "includesclient/headerclient.php";
require_once "includesclient/sidebarclient.php";
require_once "db/config.php";


$condition = 'status = "Available" ORDER BY room_category ASC';
$rooms = $crud->getAllRecords('tbl_room', $condition);
?>

    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Hello, <span>Welcome Here</span></h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                    <li class="breadcrumb-item active">View Room</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <!-- Main section below! -->
                <section id="main-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-title">
                                    <h4>Room Details</h4>
                                    
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Img</th>
                                                    <th>Type of Room</th>
                                                    <th>Room No.</th>
                                                    <th>Price</th>
                                                    <th>Guest Count</th>
                                                    <th>Status</th>
                                                    <th>Room Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>    
                                          <?php foreach ($rooms as $room) { ?>
    <tr>
        <td>
            <?php
            // Display room image if available
            if (!empty($room['room_image'])) {
                $imagePath = "../".$room['room_image'];
                echo '<img src="' . $imagePath . '" style="max-width: 150px;">';
            } else {
                echo 'No Image';
            }
            ?>
        </td>
        <td><strong><?php echo $room['room_category']; ?></strong></td>
        <td><strong><?php echo $room['room_num']; ?></strong></td>
        <td><strong><?php echo $room['room_price']; ?></strong></td>
        <td><strong><?php echo $room['room_guestcount']; ?></strong></td>
        <td><strong><?php echo $room['status']; ?></strong></td>
        <td><strong><?php echo $room['room_desc']; ?></strong></td>
    </tr>
<?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <img class="lglogo" src="assets/images/lglogo.png" alt=""/>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
<?php
require_once "includesclient/footerclient.php";
?>
