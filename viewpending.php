<?php
session_start();

error_reporting(E_ERROR | E_PARSE);

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";
require_once 'config/crud.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!empty($id)) {
$sql = "SELECT * FROM tbl_booking WHERE booking_id = $id";

$records = $crud->read($sql);
}

if ($records !== false) {
foreach($records as $record) {

$booking_id = $record['booking_id'];
$room_id = $record['room_id'];
$room_price = $record['total_price'];

$sql = "SELECT SUM(quantity) AS qty, price, addon_name, addon_id FROM tbl_purchase WHERE room_id = '$room_id' GROUP BY addon_id";
$addons = $crud->read($sql);

$totalPrice = 0;

foreach ($addons as $addon) {
    $quantity = $addon['qty'];
    $addon_price = $addon['price'];

    $total = $quantity * $addon_price;
    $totalPrice += $total;
}

$totalPriceWithRoom = $room_price + $totalPrice;

$vatTax = $totalPriceWithRoom * 0.12;

$totalPriceWithRoom =  $totalPriceWithRoom + $vatTax;

$client_name = $record['name'];
$client_c_in_date = $record['c_in_date'];
$client_time_in = $record['c_in_time'];
$client_c_out_date = $record['c_out_date'];
$client_email = $record['email'];
$guest_count = $record['guest_count'];


    }
}

$condition = 'status = "Pending"';
$bookings = $crud->getAllRecords('tbl_booking', $condition);

// Check if the Confirm button is clicked
if(isset($_GET['submit'])) {
    
    $id = isset($_GET['id']) ? $_GET['id'] : null;

    // Find the specific booking record
    $selectedBooking = null;
    foreach ($bookings as $booking) {
        if ($booking['booking_id'] == $id) {
            $selectedBooking = $booking;
            break;
        }
    }

    if ($selectedBooking) {

        $room_id = $selectedBooking['room_id'];

        $data = array('status' => 'Confirmed');
        $data1 = array('status' => 'Occupied');

        $tableName = "tbl_booking";
        $table = 'tbl_room';
        
        $cond = "booking_id = $id";
        $cond1 = "room_id = $room_id";

        $crud->updateData($tableName, $cond, $data);
        $crud->updateData($table, $cond1, $data1);
        
        // Redirect or perform other actions after updating status
        echo '<script type="text/javascript">window.location.href = "viewpending.php?success=true&id=' . $id . '";</script>';
    }
}

// Check if other actions are performed based on 'id'
if(isset($_GET['id'])){
    $action = $_GET['action'];
    $id     = $_GET['id'];

    if($action == "remove"){
        $delete = $crud->delete_one("tbl_booking", 'booking_id', $id);
    }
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
                                    <li class="breadcrumb-item active">Pending Bookings</li>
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
                                                    <th>Check Out Date</th>
                                                    <th>Booking Type</th>
                                                    <th>Reference Number</th>
                                                    <th>Status</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            
                                            <tbody id="searchResults">
                                            <?php

                                            $sql = "SELECT * FROM tbl_booking WHERE status = 'Pending'";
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
                                                    <td style="text-align:center;"><?php echo $record['c_out_date']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['category']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['reference_num']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['status']; ?></td>
                                                    <td>

                                                    <form action="" method="get">
                                                        <input type="hidden" name="id" value="<?php echo $booking_id; ?>">
                                                        <input type="submit" name="submit" class="btn btn-success btn-sm m-b-10 m-l-5" value="Confirm">
                                                        <a href="viewpending.php?id=<?php echo $booking_id?>&action=remove" data-delete-url="viewpending.php?id=<?php echo $booking_id?>&action=remove" onclick="confirmDelete(event)">
                                                        <button type="button" class="btn btn-danger btn-sm m-b-10 m-l-5">Decline</button>
                                                        </a>
                                                    </form>
                                                    </td>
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
    <script src="https://cdn.emailjs.com/dist/email.min.js"></script>
    <script>
    emailjs.init("zz7zDUE6wfpegK3e0");
    </script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>

const urlParams = new URLSearchParams(window.location.search);
const successParam = urlParams.get('success');

if (successParam === 'true') {
    // Show success message using SweetAlert
    Swal.fire({
        title: 'Success!',
        text: 'Form submitted successfully.',
        icon: 'success'
    });

    sendMail();
}

const templateId = "template_5xio602";

const templateParams = {
            to_name: "<?php echo $client_name; ?>",
            from_name: "La' Reginas Place",
            from_email: "hotel-email@example.com",
            to_email: "<?php echo $client_email; ?>",  // Set the "to_email" dynamically
            message: "Your booking details\n Name: <?php echo $client_name;?>\n Check-in-date: <?php echo $client_c_in_date;?>\n Check-out-date: <?php echo $client_c_out_date;?>\n Guest Count: <?php echo $guest_count;?>\n Room Price: <?php echo $room_price;?>\n Total Price (12% VAT Tax Included): <?php echo $totalPriceWithRoom;?>",
        };

function sendMail(){
    emailjs.send("service_10exqoc", templateId, templateParams);
}

event.preventDefault(); // Prevent the default behavior of the anchor link

const deleteUrl = event.currentTarget.getAttribute('data-delete-url');

// Show the SweetAlert confirmation
Swal.fire({
    title: 'Are you sure?',
    text: 'You won\'t be able to revert this!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Yes, delete it!',
    reverseButtons: true
}).then((result) => {
   // If the user clicks "Yes, delete it!", proceed with the deletion
    if (result.isConfirmed) {

        const deletionSuccessful = true;

        if (deletionSuccessful) {
            Swal.fire({
                title: 'Deleted!',
                text: 'The record has been deleted.',
                icon: 'success'
            });

            setTimeout(() => {
                // Redirect to the specified URL
                window.location.replace(deleteUrl);
            }, 2000);

        } else {
            Swal.fire({
                title: 'Error!',
                text: 'Failed to delete the record.',
                icon: 'error'
            });
        }
    }
});

</script>

<?php
require_once "includes/footer.php";
?>