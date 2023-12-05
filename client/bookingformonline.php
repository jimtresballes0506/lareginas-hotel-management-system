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
        'c_out_date'    => $c_out_date,
        'room_id'       => $room_id,
        'category'      => $category,
        'email'         => $email,
        'status'        => "Pending"
    );

    if (isDateAfterToday($c_in_date)) {
        $tableName = 'tbl_booking';
        $crud->createRecord($tableName, $data);

    if($category == "Online Reserve"){

        $table = 'tbl_room';
        $cond = 'room_id = '.$room_id; 
        $data2 = [
            'status' => 'Reserved'
        ];

        $crud->updateData($table, $cond, $data2);

    } else if($category == "Online Book"){

        $table = 'tbl_room';
        $cond = 'room_id = '.$room_id; 
        $data2 = [
            'status' => 'Occupied'
        ];

        $crud->updateData($table, $cond, $data2);

    }
    echo "<meta http-equiv='refresh' content='0;url=addonsclient.php'>";
    } else {
        // Display an error message or take appropriate action
        echo '<div class="alert alert-danger text-center" role="alert">Please select a check-in date after today.</div>';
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
                                        <form method="post" action="">
                                            <div class="form-group">
                                                 <div class="form-group">

                                                    <div class="row">
                                                        <label class="col-sm-3 control-label form-size">Type of Room</label>
                                                    </div>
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
                                                                            <option value="<?php echo $room['room_id']; ?>"><?php echo $room['room_num']. "- " .$room['room_category']; ?></td>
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
                                                <input type="number" class="form-control input-default " placeholder="Contact No." name="cp" required>
                                                <br>
                                                <input type="email" class="form-control input-default " placeholder="Email Address" name="email" required>
                                                <br>
                                                <input type="number" class="form-control input-default " placeholder="Guest Count" name="guest_count" required>
                                                <br>
                                                <label>Check In</label>
                                                <input type="date" class="form-control input-default " name="c_in_date" required>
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
<?php
require_once "includesclient/footerclient.php";
?>