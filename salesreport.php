<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";
require_once 'config/crud.php';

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
                                    <li class="breadcrumb-item active">Sales Report</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <!-- Main section below! -->
                <form action="" method="POST">
                <section id="main-content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-title">
                                    <h4>Booking Information</h4>
                                    <div class="form-control input-default">
                                        <input type="date" name="c_in_date">
                                        <input type="date" name="c_out_date">
                                        <input type = "submit" name="submit">
                                    </div>
                                </div>


                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Customer No.</th>
                                                    <th>Check In Date</th>
                                                    <th>Check In Time</th>
                                                    <th>Check Out Date</th>
                                                    <th>Check Out Time</th>
                                                    <th>Booking Type</th>
                                                    <th>Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $totalPrice = null;

                                                if (isset($_POST['submit'])){
                                                    $from = $_POST['c_in_date'];
                                                    $to = $_POST['c_out_date'];

                                                    // Assuming the table name is 'tbl_booking' and the date columns are 'c_in_date' and 'c_out_date'
                                                    $sql = "SELECT * FROM `tbl_booking` WHERE c_in_date >= '$from' AND c_out_date <= '$to' AND status IN('Checked Out','Confirmed')";
                                                    
                                                    // Assuming $crud->read() executes the query and fetches results, and it handles errors
                                                    $bookings = $crud->read($sql);

                                                    if ($bookings === false) {
                                                        echo "Error executing query.";
                                                    } else {

                                                foreach($bookings as $booking) {
                                                    $booking_id = $booking['booking_id'];

                                                    $price = $booking['total_price'];

                                                    $totalPrice += $price;
                                                ?>
                                                <tr>
                                                    <td style="text-align:left;"><?php echo $booking_id ?></td>
                                                    <td style="text-align:center;"><?php echo $booking['c_in_date']; ?></td>
                                                    <td style="text-align:center;"><?php echo $booking['c_in_time']; ?></td>
                                                    <td style="text-align:center;"><?php echo $booking['c_out_date']; ?></td>
                                                    <td style="text-align:center;"><?php echo $booking['c_out_time']; ?></td>
                                                    <td style="text-align:center;"><?php echo $booking['category']; ?></td>
                                                    <td style="text-align:center;"><?php echo $booking['total_price']; ?></td>
                                                </tr>
                                                <?php 
                                                    }
                                                }
                                            }
                                                ?>
                                            </tbody>
                                            <tfoot>
                                                    <td colspan="6" style="text-align: right;"><strong>Total Price:</strong></td>
                                                    <!-- Display the total price for all bookings -->
                                                    <td class="text-center"><strong>₱<?php echo $totalPrice; ?></strong></td>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                    </div>
                                    <br>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </form>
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