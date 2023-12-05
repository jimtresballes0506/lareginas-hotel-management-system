<?php
require_once "includesclient/headerclient.php";
require_once "includesclient/sidebarclient.php";


// Include the Composer autoload file
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

$successParam = isset($_GET['success']) ? $_GET['success'] : null;

if ($successParam === 'true') {
    // try {
    //     // Create a new PHPMailer instance
    //     $mail = new PHPMailer(true);

    //     // Server settings
    //     $mail->isSMTP();
    //     $mail->Host       = 'smtp.office365.com';
    //     $mail->SMTPAuth   = true;
    //     $mail->Username   = 'hotel-email@example.com';
    //     $mail->Password   = 'YOUR_SMTP_PASSWORD';
    //     $mail->SMTPSecure = 'tls';
    //     $mail->Port       = 587;

    //     // Recipients
    //     $mail->setFrom('hotel-email@example.com', 'La Reginas Place');
    //     $mail->addAddress('guest@example.com', 'Jim');

    //     // Content
    //     $mail->isHTML(false);

    //     // Retrieve session values
    //     $client_name = isset($_SESSION['booking_name']) ? $_SESSION['booking_name'] : '';
    //     $client_c_in_date = isset($_SESSION['booking_c_in_date']) ? $_SESSION['booking_c_in_date'] : '';
    //     $client_c_out_date = isset($_SESSION['booking_c_out_date']) ? $_SESSION['booking_c_out_date'] : '';

    //     $mail->Subject = 'Hello: ' . $client_name . ' this is from La Reginas Place';
    //     $mail->Body = "Your booking details:\nName: $client_name\nCheck-in Date: $client_c_in_date\nCheck-out Date: $client_c_out_date";

    //     // Send the email
    //     $mail->send();

    // } catch (Exception $e) {
    //     echo "Error sending email: {$mail->ErrorInfo}";
    // }

} elseif ($successParam === 'false') {
    // Form submission failed
    echo 'Form submission failed!';
}


?>
    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Hello, <span>Welcome to La'Reginas Place</span></h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                    <li class="breadcrumb-item ">Home</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                  <?php
                    require_once "includesclient/dashboardclient.php";
                  ?>
                <!-- /# row -->
                <!-- Main section below! -->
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

        const urlParams = new URLSearchParams(window.location.search);
        const successParam = urlParams.get('success');

        if (successParam === 'true') {
            // Show success message using SweetAlert
            Swal.fire({
                title: 'Success!',
                text: 'Form submitted successfully.',
                icon: 'success'
            });
        }

    </script>
    <?php
require_once "includesclient/footerclient.php";
?>