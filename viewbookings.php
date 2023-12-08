<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";
require_once 'config/crud.php';

$condition = 'status NOT IN ("Pending", "Unavailable", "Checked Out")';
$bookings = $crud->getAllRecords('tbl_booking', $condition);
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
                                    <li class="breadcrumb-item active">View All Booking</li>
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
                        <div class="col-lg-12">
                        <div class ="row" style="margin-bottom:10px; margin-left:130vh;">
                            <input type="text" class="txtbox form-control" autocomplete="off" id="searchInput" style="width:288px;height:40px;font-size:11pt;" placeholder="Search Booking Records" autofocus>
                        </div>
                            <div class="card">
                                <div class="card-title">
                                    <h4>Booking Information</h4>
                                    
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Customer No.</th>
                                                    <th>Name</th>
                                                    <th>Address</th>
                                                    <th>Contact No.</th>
                                                    <th>Guest Count</th>
                                                    <th>Check In Date</th>
                                                    <th>Check In Time</th>
                                                    <th>Check Out Date</th>
                                                    <th>Amenities</th>
                                                    <th>Food</th>
                                                    <th>Extra Item</th>
                                                    <th>Additional Amenities</th>
                                                    <th>Additional Food</th>
                                                    <th>Additional Item</th>
                                                    <th>Category</th>
                                                </tr>
                                            </thead>
                                            
                                            <tbody id="searchResults">
                                            <?php

                                            $sql = "SELECT * FROM tbl_booking WHERE status NOT IN ('Pending', 'Unavailable', 'Checked Out')";
                                            $records = $crud->read($sql);

                                            if ($records !== false) {
                                            foreach($records as $record) {

                                                $booking_id = $record['booking_id'];

                                            ?>
                                                <tr>
                                                    <td style="text-align:left;"><?php echo $booking_id ?></td>
                                                    <td style="text-align:left;"><?php echo $record['name']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['address']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['cp']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['guest_count']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['c_in_date']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['c_in_time']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['c_out_date']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['amenities']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['foods']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['items']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['additional_amenities']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['additional_foods']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['additional_items']; ?></td>
                                                     <td style="text-align:center;"><?php echo $record['category']; ?></td>
                                                </tr>
                                            <?php 
                                                }
                                            }
                                            ?>

                                            </tbody>

                                        </table>
                                    </div>
                                    <br>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

<script src="js/jquery-3.7.1.min.js"></script>
<script>
    
    $(document).ready(function() {
            $("#searchInput").keyup(function() {
                var query = $(this).val();

                if (query !== "") {
                    $.ajax({
                        url: "search_booking.php",
                        method: "GET",
                        data: { query: query},
                        success: function(data) {
                            console.log(data);
                            $("#searchResults").html(data);
                        }
                    });
                }else {
                  location.reload();
                }
            });
        });


</script>

<?php
require_once "includes/footer.php";
?>