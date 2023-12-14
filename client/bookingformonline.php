<?php
require_once "db/db.php";
require_once "includesclient/headerclient.php";
require_once "includesclient/sidebarclient.php";
require_once "db/config.php";

function isDateAfterToday($date) {
    $today = new DateTime();
    $selectedDate = new DateTime($date);

    return $selectedDate > $today;
}

$condition = 'status = "Available" ORDER BY room_category ASC'; //Reserved and Occupied di mag gwa
$rooms = $crud->getAllRecords('tbl_room', $condition);


if(isset($_POST['submit'])){

    $name       = $_POST['name'];
    $address    = $_POST['address'];  
    $cp         = $_POST['cp'];
    $guest_count= $_POST['guest_count'];
    $c_in_date  = $_POST['c_in_date'];
    $c_in_time  = $_POST['c_in_time'];
    $c_out_date = $_POST['c_out_date'];
    $room_id    = $_POST['room_id'];
    $category   = $_POST['category'];
    $email      = $_POST['email'];

    $_SESSION['booking_name'] = $name;
    $_SESSION['booking_c_in_date'] = $c_in_date;
    $_SESSION['booking_c_out_date'] = $c_out_date;


    $data = array(
        'name'          => $name,
        'address'       => $address,
        'cp'            => $cp,
        'guest_count'   => $guest_count,
        'c_in_date'     => $c_in_date,
        'c_in_time'     => $c_in_time,
        'c_out_date'    => $c_out_date,
        'room_id'       => $room_id,
        'category'      => $category,
        'email'         => $email,
        'status'        => "Pending"
    );

    if (isDateAfterToday($c_in_date)) {
        $tableName = 'tbl_booking';
        $crud->createRecord($tableName, $data);

    echo "<meta http-equiv='refresh' content='0;url=addonsclient.php'>";
    }
}

?>
<style>
    .modal {
        overflow-y: auto; /* Enable vertical scrolling */
    }

    .modal-dialog {
        max-height: 80vh; /* Set maximum height for the modal dialog */
    }

    .modal-content {
        max-height: calc(80vh - 120px); /* Set maximum height for the modal content */
        overflow-y: auto; /* Enable vertical scrolling for content */
    }

    .modal-body {
        padding: 15px;
    }
</style>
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
                                    <li class="breadcrumb-item active">Add Booking</li>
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
                                    <h4>Room Booking</h4>
                                </div>

                                <div class="card-body">
                                    <div class="basic-form">
                                        <form method="post" action="" onsubmit="return checkDate()">
                                            <div class="form-group">
                                                 <div class="form-group">
                                                    <div class="row">
                                                        <label class="col-sm-3 control-label form-size">Online Booking</label>
                                                        <div class="col-sm-9">
                                                            <select class="form-control" name="category">
                                                               <option>Full Payment</option>
                                                                <option>Reservation</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <label class="col-sm-3 control-label form-size">Rooms</label>
                                                        <div class="col-sm-9">
                                                            <select class="form-control" name="room_id" required>
                                                            <option selected="selected">Please Choose Room</option>
                                                            <?php foreach ($rooms as $room) { ?>
                                                            <tr>
                                                            <option value="<?php echo $room['room_id']; ?>">
                                                            <?php echo $room['room_num']. " - " .$room['room_category']." - ".$room['room_price']."PHP"; ?></td>
                                                                        </tr>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="text" class="form-control input-default " placeholder="Name" name="name" required>
                                                <br>
                                                <input type="text" class="form-control input-default " placeholder="Address" name="address" required>
                                                <br>
                                                <input type="number" class="form-control input-default " placeholder="Contact No." name="cp" required oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="11">
                                                <br>
                                                <input type="email" class="form-control input-default " placeholder="Email Address" name="email" required>
                                                <br>
                                                <input type="number" class="form-control input-default " placeholder="Guest Count" name="guest_count" required min = "0" max = "3">
                                                <br>
                                                <label>Check In</label>
                                                <div class="row">
                                                    <input type="date" class="form-control input-default col-sm-6" id="c_in_date" name="c_in_date" required>
                                                    <input type="time" class="form-control input-default col-sm-6" name = "c_in_time" required>
                                                </div>
                                                <br>
                                                <label>Check Out</label>
                                                <div class="row">
                                                <input type="date" class="form-control input-default col-sm-12" id = "c_out_date" name="c_out_date" required>
                                                </div>
                                            </div>
                                                <!-- Modal -->
                                                <div id="myModal" class="modal">
                                                <div class="modal-dialog">
                                                    <!-- Modal content -->
                                                    <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">La Reginas Place Terms and Policies</h4>
                                                    <span class="close" onclick="closeModal()">&times;</span>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Reservation and Booking:</strong></p>
                                                    <p>Reservation Confirmation:</p>
                                                    <p>All reservations are subject to availability and confirmation by La Reginas Place. A valid credit card is required to secure a reservation.</p>
                                                    <!-- Include the rest of the terms and policies here -->

                                                    <p><strong>Privacy and Security:</strong></p>
                                                    <p><strong>Privacy Policy:</strong></p>
                                                    <p>Guest information is kept confidential and will not be shared with third parties.</p>
                                                    <p><strong>Security:</strong></p>
                                                    <p>The resort is equipped with security measures for the safety of guests. Guests are advised to use in-room safes for valuables.</p>

                                                    <p><strong>Miscellaneous:</strong></p>
                                                    <p>Cancelation of bookings within 24hours, 70% of the payment will be refunded.</p>
                                                    <p>Cancelation of bookings within 48hours, 50% of the payment will be refunded.</p>
                                                    <p></p>
                                                    <p><strong>Feedback:</strong></p>
                                                    <p>La Reginas Place welcomes guest feedback to enhance the overall experience. Please share your thoughts with our staff.</p>
                                                    <p><strong>Changes to Terms and Policies:</strong></p>
                                                    <p>La Reginas Place reserves the right to amend these terms and policies at any time. By making a reservation at La Reginas Place, you agree to abide by these terms and policies.</p>

                                                    <p>Thank you for choosing La Reginas Place. We wish you a delightful and memorable stay!</p>
                                                    <p><strong>La Reginas Place</strong></p>
                                                    <p>Hinugtan, Buruanga, Aklan</p>
                                                    <p>Contact Information: +63 900 000 0000</p>
                                                    <p>Email: lareginasplace@yahoo.com</p>
                                                    <p>Website: <a href="https://www.facebook.com/La-Reginas-Place" target="_blank">Facebook La Regina’s Place</a></p>
                                                    <p>GCASH Account Number: +63 900 000 0000</p>
                                                    <input type="submit" name="submit" class="btn btn-success btn-sm m-b-10 m-l-5" value="Accept">
                                                    <button onclick="closeModal()" class="btn btn-danger btn-sm m-b-10 m-l-5">Decline</button>
                                            </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                        <button onclick="showModal()" class="btn btn-success btn-sm m-b-10 m-l-5">Confirm</button>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
    <script>

    function showModal() {
        if (checkAllInputsNotEmpty() && checkDate()){
        $('#myModal').modal('show');
    }
    }

    function closeModal() {
        $('#myModal').modal('hide');
    }

    function checkAllInputsNotEmpty() {
        var allInputs = document.querySelectorAll('input');
        
        for (var i = 0; i < allInputs.length; i++) {
            if (allInputs[i].value.trim() === '') {
                Swal.fire({
                    title: 'Warning!',
                    text: 'Please fill all the inputs!',
                    icon: 'warning'
                });
                return false; // At least one input is empty
            }
        }

        return true; // All inputs are not empty
    }

    function checkDate() {
        var checkInDate = document.getElementById('c_in_date').value;
        var checkOutDate = document.getElementById('c_out_date').value;

        if (!isDateAfterToday(checkInDate)) {
            Swal.fire({
                title: 'Failed!',
                text: 'Check-in date must be after today!',
                icon: 'warning'
            });
            return false;
        }

        if (!isCheckoutDayValid(checkInDate, checkOutDate)) {
            Swal.fire({
                title: 'Failed!',
                text: 'Check-out date must be at least one day after check-in date!',
                icon: 'warning'
            });
            return false;
        }

        return true;
    }

        function isDateAfterToday(date) {
            var today = new Date().toISOString().split('T')[0];
            return date > today;
        }
        
        function isCheckoutDayValid(checkInDate, checkOutDate) {
            var oneDay = 24 * 60 * 60 * 1000;
            var checkInDateTime = new Date(checkInDate).getTime();
            var checkOutDateTime = new Date(checkOutDate).getTime();

            return (checkOutDateTime - checkInDateTime) >= oneDay;
        }
</script>
<?php
require_once "includesclient/footerclient.php";
?>