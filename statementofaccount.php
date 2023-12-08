<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "db/config.php";
require_once 'config/crud.php';

date_default_timezone_set("Australia/Perth");

$time = date("h:i:sa");

$id = $_GET['id'];

$sql = "SELECT * FROM tbl_booking WHERE `booking_id` = $id";
$records = $crud->getSingleRow($sql);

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
                                        <?php

                                        $sql = "SELECT b.*, f.food_price, r.room_price, r.room_category, a.amenities_price, a2.amenities_price AS additional_amenities_price, i.price, i2.price AS additional_items_price, f2.food_price AS additional_food_price
                                        FROM tbl_booking b
                                        LEFT JOIN tbl_foods f ON b.foods = f.food_name
                                        LEFT JOIN tbl_foods f2 ON b.additional_foods = f2.food_name
                                        LEFT JOIN tbl_room r ON b.room_id = r.room_id
                                        LEFT JOIN tbl_amenities a ON b.amenities = a.amenities_name
                                        LEFT JOIN tbl_amenities a2 ON b.additional_amenities = a2.amenities_name
                                        LEFT JOIN tbl_items i ON b.items = i.name
                                        LEFT JOIN tbl_items i2 ON b.additional_items = i2.name
                                        WHERE b.booking_id = $id";


                                        $records = $crud->read($sql);

                                        if ($records !== false) {
                                        foreach($records as $record) {

                                            $booking_id = $record['booking_id'];
                                            $amenities_price = $record['amenities_price'];
                                            $food_price = $record['food_price'];
                                            $item_price = $record['price'];
                                            $room_price = $record['room_price'];
                                            $additional_foods = $record['additional_foods'];
                                            $additional_amenities = $record['additional_amenities'];
                                            $additional_items = $record['additional_items'];
                                        ?>
                                            <tr class="tabletitle">
                                                <tr>
                                                    <td>Customer No.</td>
                                                    <td>Name</td>
                                                    <td>Address</td>
                                                    <td>Contact No.</td>
                                                    <td>Guest Count</td>
                                                    <td>Check In Date</td>
                                                    <td>Check In Time</td>
                                                    <td>Check Out Date</td>
                                                    <td>Check Out Time</td>
                                                    <td>Amenities</td>
                                                    <td>Food</td>
                                                    <?php
                                                        if (!empty($additional_foods)) {
                                                            echo '<td style="text-align:center;">Additional Foods</td>';
                                                        }
                                                        if (!empty($additional_amenities)) {
                                                            echo '<td style="text-align:center;">Additional Amenities</td>';
                                                        }
                                                        if (!empty($additional_items)) {
                                                            echo '<td style="text-align:center;">Additional Items</td>';
                                                        }
                                                    ?>
                                                    <td>Extra Item</td>
                                                    <td>Room Type</td>
                                                    
                                                </tr>
                                            </tr>
                                            <tr>
                                                <td style="text-align:left;"><?php echo $booking_id ?></td>
                                                <td style="text-align:left;"><?php echo $record['name']; ?></td>
                                                <td style="text-align:center;"><?php echo $record['address']; ?></td>
                                                <td style="text-align:center;"><?php echo $record['cp']; ?></td>
                                                <td style="text-align:center;"><?php echo $record['guest_count']; ?></td>
                                                <td style="text-align:center;"><?php echo $record['c_in_date']; ?></td>
                                                <td style="text-align:center;"><?php echo $record['c_in_time']; ?></td>
                                                <td style="text-align:center;"><?php echo $record['c_out_date']; ?></td>
                                                <td style="text-align:center;"><?php echo $time ?></td>
                                                <td style="text-align:center;"><?php echo $record['amenities']; ?> - ₱<?php echo $record['amenities_price'];?></td>
                                                <td style="text-align:center;"><?php echo $record['foods']; ?> - ₱<?php echo $record['food_price'];?></td>
                                                <?php
                                                if (!empty($additional_foods)) {
                                                    echo '<td style="text-align:center;">' . $additional_foods . ' - ₱' . $record['additional_food_price'] . '</td>';
                                                }
                                                if (!empty($additional_foods)) {
                                                    echo '<td style="text-align:center;">' . $additional_amenities . ' - ₱' . $record['additional_amenities_price'] . '</td>';
                                                }
                                                if (!empty($additional_items)) {
                                                    echo '<td style="text-align:center;">' . $additional_amenities . ' - ₱' . $record['additional_amenities_price'] . '</td>';
                                                }
                                                ?>
                                                <td style="text-align:center;"><?php echo $record['items']; ?> - ₱<?php echo $record['price'];?></td>
                                                <td style="text-align:center;"><?php echo $record['room_category'];?> - ₱<?php echo $record['room_price'];?></td>
                                            </tr>
                                        <?php

                                        $totalPrice = $amenities_price+$food_price+$item_price+$room_price+$record['additional_food_price']+$record['additional_amenities_price'];

                                        $minusVat = $totalPrice * 0.12;

                                        $grandTotal = $totalPrice - $minusVat;

                                            }
                                        }
                                        ?>
                                        <td class="tabletitle payment text-left">
                                            <h2 >Total: <?php echo $grandTotal?></h2>
                                            <h2>Vat Tax (12%): <?php echo $minusVat?></h2>
                                            <h2>Grand Total: <?php echo $totalPrice?></h2>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-center"><br><br>___________________________<br>Customer's Signature</td>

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