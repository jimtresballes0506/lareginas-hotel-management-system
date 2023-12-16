<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";

function isDateAfterToday($date) {
    $today = new DateTime();
    $selectedDate = new DateTime($date);

    return $selectedDate > $today;
}

$condition = 'status = "Available" ORDER BY room_category ASC'; //Reserved and Occupied di mag gwa
$rooms = $crud->getAllRecords('tbl_room', $condition);

// $room = $crud->getOneRecord('tbl_room', 'room_id', $_POST['room_id']);

// $room['room_guestcount'];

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

    $_SESSION["room_id"] = $room_id;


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
        'status'        => "Pending"
    );

    $tableName = 'tbl_booking';
    $crud->createRecord($tableName, $data);

    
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
                                                        <label class="col-sm-3 control-label form-size">Walk-In/Reserve</label>
                                                        <div class="col-sm-9">
                                                            <select class="form-control" name="category">
                                                                <option>Walk-In</option>
                                                                <option>Reserve</option>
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
                                                                            <option value="<?php echo $room['room_id']; ?>"><?php echo $room['room_num']. "- " .$room['room_category']; ?></td>
                                                                        </tr>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="text" class="form-control input-default " placeholder="Name" name="name" oninput="capitalizeFirstLetter(this)" required>
                                                <br>
                                                <input type="text" class="form-control input-default " placeholder="Address" name="address" oninput="capitalizeFirstLetter(this)" required>
                                                <br>
                                                <input type="number" class="form-control input-default " placeholder="Contact No." name="cp" required oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="11">
                                                <br>
                                                <input type="number" class="form-control input-default " placeholder="Guest Count" name="guest_count" id="guest_count" required>
                                                <br>
                                                <label>Check In</label>
                                                <div class="row">
                                                <input type="date" class="form-control input-default  col-sm-6" name="c_in_date" required>
                                                <input type="time" class="form-control input-default col-sm-6" name = "c_in_time" required>
                                                </div>
                                                <br>
                                                <label>Check Out</label>
                                                <input type="date" class="form-control input-default " name="c_out_date" required>
                                                <br>
                                                <input type="submit" name="submit" class="btn btn-success btn-sm m-b-10 m-l-5" value="Confirm">
                                           </div>
                                        </form>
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

        function capitalizeFirstLetter(input) {
        // Capitalize the first letter
        input.value = input.value.charAt(0).toUpperCase() + input.value.slice(1);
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
                window.location.href = "availaddons.php";
            } else {
                window.location.href = "viewpending.php";
            }
        });
    }


    function checkDate() {
        // Get the user input
        var checkInDate = document.getElementById('c_in_date').value;

        // If validation fails, show an alert and prevent the form submission
        if (!isDateAfterToday(checkInDate)) {
            Swal.fire({
                title: 'Failed!',
                text: 'Please select a date after today!',
                icon: 'warning'
            });
            return false;
        }

        // If validation passes, log a message and allow the form submission
        console.log('Validation passed. Form will be submitted.');
        return true;
    }

    // Function to check if the date is after today
    function isDateAfterToday(date) {
        var today = new Date().toISOString().split('T')[0]; // Get today's date in "yyyy-mm-dd" format
        return date > today;
    }
</script>
<?php
require_once "includes/footer.php";
?>