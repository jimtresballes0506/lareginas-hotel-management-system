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
    $total_price = $_POST['hidden_total_price'];
    $reference_num = $_POST['reference_num'];


    $_SESSION['booking_name'] = $name;
    $_SESSION['booking_c_in_date'] = $c_in_date;
    $_SESSION['booking_c_out_date'] = $c_out_date;

    $_SESSION['room_id'] = $room_id;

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
        'reference_num' => $reference_num,
        'total_price'   => $total_price,
        'status'        => "Pending"
    );

    if (isDateAfterToday($c_in_date)) {
        $tableName = 'tbl_booking';
        $crud->createRecord($tableName, $data);

    echo "<meta http-equiv='refresh' content='0;url=bookingformonline.php?success=true'>";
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
                                                        <label class="col-sm-3 control-label form-size">Rooms</label>
                                                        <div class="col-sm-9">
                                                            <select class="form-control" id="room_id" name="room_id" required>
                                                            <option selected="selected">Please Choose Room</option>
                                                            <?php foreach ($rooms as $room) { ?>
                                                            <tr>
                                                            <option value="<?php echo $room['room_id']; ?>">
                                                            <?php echo $room['room_num']. " - " .$room['room_category']." - ₱".$room['room_price']?></td>
                                                                        </tr>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="hidden" id="hidden_total_price" name="hidden_total_price" class="exclude-check" value="">
                                                <input type="text" class="form-control input-default " placeholder="Name" name="name" oninput="capitalizeFirstLetter(this)" required>
                                                <br>
                                                <input type="text" class="form-control input-default " placeholder="Address" name="address" oninput="capitalizeFirstLetter(this)" required>
                                                <br>
                                                <input type="number" class="form-control input-default " placeholder="Contact No." name="cp" required oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="11">
                                                <br>
                                                <input type="email" class="form-control input-default " placeholder="Email Address" name="email" required>
                                                <br>
                                                <input type="number" class="form-control input-default " placeholder="Guest Count" name="guest_count" required min = "0" max = "3">
                                                <br>
                                                <label>Check In</label>
                                                <div class="row">
                                                    <input type="date" class="form-control input-default col-sm-6" id="c_in_date" name="c_in_date" required pattern="\d{4}-\d{2}-\d{2}">
                                                    <input type="time" class="form-control input-default col-sm-6" name = "c_in_time" required>
                                                </div>
                                                <br>
                                                <label>Check Out</label>
                                                <div class="row">
                                                <input type="date" class="form-control input-default col-sm-12" id = "c_out_date" name="c_out_date" required pattern="\d{4}-\d{2}-\d{2}">
                                                </div>
                                            </div>
                                                <!-- Modal -->
                                                <div id="myModal" class="modal">
                                                <div class="modal-dialog">
                                                    <!-- Modal content -->
                                                    <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">La Reginas Place Gcash Account</h4>
                                                    <span class="close" onclick="closeModal()">&times;</span>
                                                </div>
                                                <div class="modal-body">
                                                <div class="row">
                                                        <label class="col-sm-3 control-label form-size">Payment Type</label>
                                                        <div class="col-sm-9">
                                                            <select class="form-control" name="category" id="category" onchange="updatePrice()">
                                                                <option>Full Payment</option>
                                                                <option>Reservation</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                <h5 id="total_price_display">Please choose a Payment to display the price.</h5>
                                                <h4 class="col-sm-12 control-label form-size">GCASH Account Number:</h4><br>
                                                <h4 class="col-sm-12 control-label form-size">+63 900 000 0000</h4>
                                                <label class="font-weight-bold">Reference Number</label>
                                                    <input type="number" class="form-control input-default col-sm-12 exclude-check" name="reference_num" required><br>
                                                    <p><input type="checkbox" class="exclude-check" id=""> By clicking confirm you are agreeing to <a href="top.php">Laregina's Terms and Policies.</a></p>
                                                    <input type="submit" name="submit" class="btn btn-success btn-sm m-b-10 m-l-5" value="Confirm" required>
                                                    <button onclick="closeModal()" class="btn btn-danger btn-sm m-b-10 m-l-5">Cancel</button>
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
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

    function capitalizeFirstLetter(input) {
        // Capitalize the first letter
        input.value = input.value.charAt(0).toUpperCase() + input.value.slice(1);
    }

    function updatePrice() {
        
        var roomDropdown = document.getElementById('room_id');
        var selectedRoom = roomDropdown.options[roomDropdown.selectedIndex];

        var totalPriceElement = document.getElementById('total_price_display');

        var room_id = selectedRoom.value;
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '../process/get_price.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var response = JSON.parse(xhr.responseText);
                
                var updatedPrice = response.price;

                var checkInDate = new Date(document.getElementById('c_in_date').value);
                var checkOutDate = new Date(document.getElementById('c_out_date').value);

                var payment = document.getElementById('category').value;

                var durationInDays = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));

                var totalPrice = updatedPrice * durationInDays;

                document.getElementById('hidden_total_price').value = totalPrice;

                if (payment != "Full Payment"){
                    totalPriceElement.innerText = "Price to send: ₱" + totalPrice/2;
                }else{
                    totalPriceElement.innerText = "Price to send: ₱" + totalPrice;
                }
                
                
            }
        };
        xhr.send('room_id=' + room_id);
    }


    function showModal() {
        if (checkAllInputsNotEmpty() && checkDate()){
        $('#myModal').modal('show');
    }
    }

    function closeModal() {
        event.preventDefault()

        $('#myModal').modal('hide');
    }

    function checkAllInputsNotEmpty() {
        var allInputs = document.querySelectorAll('input:not(.exclude-check)');
        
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

    const urlParams = new URLSearchParams(window.location.search);
    const successParam = urlParams.get('success');

    if (successParam === 'true') {
        // Show confirmation dialog using SweetAlert
        Swal.fire({
            title: 'Success!',
            text: 'Would you like to avail some addons?',
            icon: 'success',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect if "Yes" is clicked
                window.location.href = "addonsclient.php";
            } else {
                window.location.href = "client.php";
            }
        });
    }
</script>
<?php
require_once "includesclient/footerclient.php";
?>