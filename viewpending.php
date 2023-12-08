<?php
session_start();

error_reporting(E_ERROR | E_PARSE);

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";
require_once 'config/crud.php';

// Include the Composer autoload file
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

$successParam = isset($_GET['success']) ? $_GET['success'] : null;

if ($successParam === 'true') {
    try {
        // Create a new PHPMailer instance
        $mail = new PHPMailer(true);

        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.office365.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hotel-email@example.com';
        $mail->Password   = 'YOUR_SMTP_PASSWORD';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('hotel-email@example.com', 'La Reginas Place');

        // Content
        $mail->isHTML(false);

        $id = isset($_GET['id']) ? $_GET['id'] : null;

        $sql = "SELECT b.*, f.food_price, r.room_price, r.room_category, amenities_price, i.price
                                        FROM tbl_booking b
                                        LEFT JOIN tbl_foods f ON b.foods = f.food_name
                                        LEFT JOIN tbl_room r ON b.room_id = r.room_id
                                        LEFT JOIN tbl_amenities a ON b.amenities = a.amenities_name
                                        LEFT JOIN tbl_items i ON b.items = i.name
                                        WHERE b.booking_id = $id";

                                        $records = $crud->read($sql);

                                        if ($records !== false) {
                                        foreach($records as $record) {

                                            $booking_id = $record['booking_id'];
                                            $amenities_price = $record['amenities_price'];
                                            $food_price = $record['food_price'];
                                            $item_price = $record['price'];
                                            $room_price = $record['room_price'];

        $client_name = $record['name'];
        $client_c_in_date = $record['c_in_date'];
        $client_time_in = $record['c_in_time'];
        $client_c_out_date = $record['c_out_date'];
        $client_email = $record['email'];
        $guest_count = $record['guest_count'];
        $amenities = $record['amenities'];
        $foods = $record['foods'];
        $items = $record['items'];
        $amenities_price = $record['amenities_price'];
        $food_price = $record['food_price'];
        $item_price = $record['price'];
        $room_price = $record['room_price'];

        $totalPrice = $amenities_price+$food_price+$item_price+$room_price;

        $minusVat = $totalPrice * 0.12;

        $totalPrices = $totalPrices - $minusVat;

        $mail->addAddress($client_email, $client_name);

        $mail->Subject = 'Hello: ' . $client_name . ' this is from La Reginas Place';
        $mail->Body =
        
        "
        Your booking has been confirmed at La-Reginas Place Located at Hinugtan Buruanga Aklan!!\n
        Contact number: 0968-726-9077\n
        Your booking has been confirmed!\n
        Your booking details:\n
        Name: $client_name\n
        Check-in Date: $client_c_in_date\n
        Time in: $client_c_in_date\n
        Check-out Date: $client_c_out_date\n
        Guest Count: $guest_count\n
        Room Price: $room_price - ₱$room_price\n
        Amenities: $amenities - ₱$amenities_price\n
        Foods: $foods - ₱$food_price\n
        Items: $items - ₱$item_price\n
        Total Price (12% VAT tax included): ₱$totalPrices";

        // Send the email
        $mail->send();
            }
        }

    } catch (Exception $e) {
        echo "Error sending email: {$mail->ErrorInfo}";
    }

} elseif ($successParam === 'false') {
    // Form submission failed
    echo 'Form submission failed!';
}

$condition = 'status = "Pending"';
$bookings = $crud->getAllRecords('tbl_booking', $condition);

// Check if the Confirm button is clicked
if(isset($_GET['submit'])) {
    $id = isset($_GET['id']) ? $_GET['id'] : null;

    if ($id) {
        $data = array(
            'status' => "Confirmed"
        );

        $tableName = "tbl_booking";
        $cond = "booking_id = $id";

        $crud->updateData($tableName, $cond, $data);
        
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
                                                    <th>Amenities</th>
                                                    <th>Food</th>
                                                    <th>Extra Item</th>
                                                    <th>Category</th>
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
                                                    <td style="text-align:center;"><?php echo $record['amenities']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['foods']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['items']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['category']; ?></td>
                                                    <td style="text-align:center;"><?php echo $record['status']; ?></td>
                                                    <td>

                                                    <form action="" method="get">
                                                        <input type="hidden" name="id" value="<?php echo $booking_id; ?>">
                                                        <input type="submit" name="submit" class="btn btn-success btn-sm m-b-10 m-l-5" value="Confirm">
                                                        <a href="viewpending.php?id=<?php echo $booking_id?>&action=remove" data-delete-url="viewpending.php?id=<?php echo $booking_id?>&action=remove" onclick="confirmDelete(event)">
                                                        <button type="button" class="btn btn-danger btn-sm m-b-10 m-l-5">Delete</button>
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

    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/promise-polyfill@8.2.0/dist/promise.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.8/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>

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

const urlParams = new URLSearchParams(window.location.search);
    const successParam = urlParams.get('success');

    if (successParam === 'true') {
        // Show success message using SweetAlert
        Swal.fire({
            title: 'Success!',
            text: 'Form submitted successfully.',
            icon: 'success'
        });

        setTimeout(function () {
            window.location.href = "viewpending.php";
            }, 2000);
    }
</script>

<?php
require_once "includes/footer.php";
?>