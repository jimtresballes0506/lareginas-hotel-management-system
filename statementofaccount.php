<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "db/config.php";
require_once 'config/crud.php';

date_default_timezone_set("Australia/Perth");

$time = date("h:i:s");

$id = $_GET['id'];

$sql = "SELECT * FROM tbl_booking WHERE `booking_id` = $id";
$records = $crud->getSingleRow($sql);
$room_id = $records['room_id'];

$sql = "SELECT SUM(quantity) AS qty, price, addon_name, addon_id FROM tbl_purchase GROUP BY addon_id";
$addons = $crud->read($sql);



if(isset($_POST['submit'])){

    $tableName = 'tbl_booking';
    
    $dataToUpdate = array(
        'status'     => "Checked Out",
    );

    $cond = "booking_id = '{$id}'";

    $insertedId = $crud->update($tableName, $cond, $dataToUpdate);
    echo '<script type="text/javascript">window.location.href = "viewclient.php?id=' . $id . '";</script>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>La' Reginas Place: Invoice</title>

    <!-- Styles -->
    <link href="assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/lib/helper.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<style>

    @media print {

        #printDiv, #printDiv * {
            visibility: visible;
        }

        #printButton {
            display: none;
        }
    }

    .invoice-logo{
        background:white;
    }

</style>

<body class="bg-primary">

    <div class="unix-invoice">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-13">
                    <div id="invoice" class="effect2 m-t-120">

                        <div id="invoice-top">
                            <div class="invoice-logo">
                                <span><img src="assets/images/lglogo.png" alt=""/><span>
                            </div>
                                <div class="invoice-info">
                                    <h2>La'Reginas Place</h2>
                                    <p>hotel-email@example.com<br>+63 900 000 0000
                                    </p>
                                </div>
                            <!--End Info-->
                            <div class="title">
                                <h4>Statement of Account</h4>
                        </div>

                        <div id="invoice-bot">

                            <div id="invoice-table">
                                <div class="table-responsive">
                                    <table class="table">
                                            <tr class="tabletitle">
                                                <td>Customer No.</td>
                                                <td>Name</td>
                                                <td>Address</td>
                                                <td>Contact No.</td>
                                                <td>Guest Count</td>
                                                <td>Check In Date</td>
                                                <td>Check In Time</td>
                                                <td>Check Out Date</td>
                                                <td>Check Out Time</td>
                                                <td>Room Type</td>
                                            </tr>

                                            <tr>
                                                <td style="text-align:left;"><?php echo $records['booking_id'] ?></td>
                                                <td style="text-align:left;"><?php echo $records['name']; ?></td>
                                                <td style="text-align:center;"><?php echo $records['address']; ?></td>
                                                <td style="text-align:center;"><?php echo $records['cp']; ?></td>
                                                <td style="text-align:center;"><?php echo $records['guest_count']; ?></td>
                                                <td style="text-align:center;"><?php echo $records['c_in_date']; ?></td>
                                                <td style="text-align:center;"><?php echo $records['c_in_time']; ?></td>
                                                <td style="text-align:center;"><?php echo $records['c_out_date']; ?></td>
                                                <td style="text-align:center;"><?php echo $time; ?></td>
                                                <td style="text-align:center;"><?php echo $records['category']; ?> - ₱<?php echo $records['total_price']; ?></td>
                                            </tr>
                                    </table>
                                    <table class="table">
                                            <tr class="tabletitle">
                                                <td>Addon Name</td>
                                                <td>Quantity</td>
                                                <td>Price</td>
                                            </tr>

                                            <?php
                                            if (!empty($addons)) {
                                                foreach ($addons as $addon) {

                                                    $quantity = $addon['qty'];
                                                    $price =  $addon['price'];

                                                    $total = $quantity * $price;
                                                    $totalPrice += $total;
                                            ?>
                                                    <tr>
                                                        <td style="text-align:left;"><?php echo $addon['addon_name']; ?></td>
                                                        <td style="text-align:left;"><?php echo $addon['qty']; ?></td>
                                                        <td style="text-align:right;">₱<?php echo $total; ?></td>
                                                    </tr>
                                            <?php
                                                }
                                            }

                                            $vatTax = $totalPrice * 0.12; // 12% VAT
                                            $grandTotal = $totalPrice + $vatTax;

                                            ?>
                                        <td class="tabletitle payment text-left">
                                            <h2>Total: ₱<?php echo $totalPrice; ?></h2>
                                            <h2>Vat Tax (12%): ₱<?php echo $vatTax; ?></h2>
                                            <h2>Grand Total: ₱<?php echo $grandTotal; ?></h2>
                                        </td>
                                        <td class="text-right"><br><br>___________________________<br>Customer's Signature</td>
                                    </table>
                                </div>
                            </div>
                            <!--End Table-->
                            <div id="legalcopy">
                                <p class="legal"><strong>Thank you!</strong> Come Again.
                                </p>
                                <button id="printButton" class="btn btn-primary btn-sm m-b-10 m-l-5" onclick="printPage()">Print</button>
                                <a href = "viewclient.php" id="printButton" class="btn btn-danger btn-sm m-b-10 m-l-5" href="#">Cancel</a>
                                <form action="" method="post">
                                    <input id="printButton" type="submit" name="submit" class="btn btn-success btn-sm m-b-10 m-l-5" value="Done Check-out">
                                </form>
                            </div>
                        </div>

                        <!--End InvoiceBot-->
                    </div>
                    <!--End Invoice-->
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    function printPage() {
        window.print();
    }
</script>

</html>