<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";

if (isset($_POST['submit'])) {
    // Your form data
    $room_category   = $_POST['room_category'];
    $room_num        = $_POST['room_num'];
    $room_price      = $_POST['room_price'];
    $room_desc       = $_POST['room_desc'];
    $room_guestcount = $_POST['room_guestcount'];

        // Check if a file is selected for upload
        if (isset($_FILES['room_image']) && $_FILES['room_image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['room_image']['tmp_name'];
            $fileName = $_FILES['room_image']['name'];

            // Set the upload destination directory
            $uploadDir = "uploads/";

            // Specify the path to move the uploaded file
            $destPath = $uploadDir . $fileName;

            // Move the uploaded file to the specified directory
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                // File upload successful, insert data into the database
                $data = array(
                    'room_category'     => $room_category,
                    'room_num'          => $room_num,
                    'room_price'        => $room_price,
                    'room_desc'         => $room_desc,
                    'room_guestcount'   => $room_guestcount,
                    'status'            => "Available",
                    'room_image'        => $destPath,
                );

                $tableName = 'tbl_room';
                $crud->createRecord($tableName, $data);

                echo '<script type="text/javascript">window.location.href = "addroom.php?success=true";</script>';
            } else {
                // File upload failed
                echo "File upload failed.";
            }
        } else {
            // Handle the case where no file is selected
            echo "No image selected.";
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
                                    <li class="breadcrumb-item active">Add Room</li>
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
                                    <h4>Add Room</h4>
                                </div>

                                <div class="card-body">
                                    <div class="basic-form">
                                        <form method="post" action="addroom.php" enctype="multipart/form-data">
    <div class="form-group">
        <label for="room_category">Type of Room</label>
        <input type="text" class="form-control input-default" placeholder="Type of Room" name="room_category" required>
    </div>
    <div class="form-group">
        <label for="room_num">Room No.:</label>
        <input type="text" class="form-control input-default" onblur="check_room()" placeholder="Room No." id="room_num" name="room_num" required>
    </div>
   <div class="form-group">
    <label for="room_price">Room Price:</label>
    <input type="text" class="form-control input-default" placeholder="Room Price" name="room_price" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
</div>
    <div class="form-group">
        <label for="room_desc">Room Description:</label>
        <input type="text" class="form-control input-default" placeholder="Room Description" name="room_desc" required>
    </div>
    <div class="form-group">
        <label for="room_guestcount">Guest Count:</label>
        <input type="text" class="form-control input-default" placeholder="Guest Count" name="room_guestcount" required oninput="this.value = this.value.replace(/[^0-3]/g, '')" min="0" max="3">
    </div>
    <div class="form-group">
        <label for="room_image"></label>
        <input type="file" id="room_image" name="room_image" accept="image/*" required>
    </div>
    <div class="form-group">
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
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/promise-polyfill@8.2.0/dist/promise.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.8/dist/umd/popper.min.js"></script>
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

            setTimeout(function () {
            window.location.href = "addroom.php";
            }, 2000);
        }


        
		function check_room() {
            
            var room_num = $("#room_num").val();

            $.ajax({
                type: "GET",
                url: "check_room.php", 
                data: { room_num: room_num },
                success: function(response) {
                    if(response == 1){
                        alert("Room Number already exist!");
                        $("#room_num").val("");
                    }
                }
            });
        }
    </script>
<?php
require_once "includes/footer.php";
?>