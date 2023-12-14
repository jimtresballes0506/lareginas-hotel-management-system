<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";
$condition = "status = 'Confirmed'";
$bookings = $crud->getAllRecords('tbl_booking', $condition);

date_default_timezone_set("Australia/Perth");

$time = date("h:i:sa");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $tableName = 'tbl_booking';

    $dataToUpdate = array(
        'c_out_time' => $time,
    );

    $cond = "booking_id = '{$id}'";

    $insertedId = $crud->update($tableName, $cond, $dataToUpdate);

}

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
                                    <li class="breadcrumb-item active">View Client</li>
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
                        <div class="col-lg-10">
                            <div class="card">
                                <div class="card-title">
                                    <h4>Customer Data</h4>        
                                </div>
                                <div class="bootstrap-data-table-panel">
                                    <div class="table-responsive">
                                        <table id="row-select-view" class="display table table-borderd table-hover">
                                            <thead>
                                               <tr>
                                                    <th>Customer No.</th>
                                                    <th>Name</th>
                                                    <th>Adress</th>
                                                    <th>Phone No.</th>
                                                    <th>Check-in Date</th>
                                                    <th>Check-in Time</th>
                                                    <th>Check-out Date</th>
                                                    <th>Check-out Time</th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>    
                                            <?php foreach ($bookings as $booking) { 
                                                $booking_id = $booking['booking_id'];
                                                $room_id = $booking['room_id'];
                                                ?>
                                                    <tr>
                                                        <td><?php echo $booking['booking_id']; ?></td>
                                                        <td><?php echo $booking['name']; ?></td>
                                                        <td><?php echo $booking['address']; ?></td>
                                                        <td><?php echo $booking['cp']; ?></td>
                                                        <td><?php echo $booking['c_in_date']; ?></td>
                                                        <td><?php echo $booking['c_in_time']; ?></td>
                                                        <td><?php echo $booking['c_out_date']; ?></td>
                                                        <td><?php echo $booking['c_out_time']; ?></td>
                                                        <td>
                                                            <a href="availaddons.php?id=<?php echo $room_id;?>">
                                                                <button type="button" class="btn btn-primary m-b-10 m-l-5"><i class="ti-shopping-cart"></i>Addons</button>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a href="statementofaccount.php?id=<?php echo $booking_id;?>">
                                                                <button type="button" class="btn btn-danger m-b-10 m-l-5"><i class="ti-shopping-cart"></i>Check-out</button>
                                                            </a>
                                                        </td>
                                                    </tr>
                                            <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /# card -->
                        </div>
                        <!-- /# column -->
                    </div>
                    <!-- /# row -->
                </section>
            </div>
        </div>
    </div>
<?php

require_once "includes/footer.php";
?>