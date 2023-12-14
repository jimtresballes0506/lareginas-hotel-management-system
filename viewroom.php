<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";

$condition = 'status <> "Unavailable"';
$rooms = $crud->getAllRecords('tbl_room');

if (isset($_POST['saveBtn'])) {

    $id = $_POST['room_id'];
 
    $tableName = 'tbl_room';

    $room_num           = $_POST['room_num'];
    $room_category      = $_POST['room_category'];
    $room_price         = $_POST['room_price']; 
    $room_desc          = $_POST['room_desc'];
    $room_guestcount    = $_POST['room_guestcount'];
    $room_status        = $_POST['room_status'];

    
    $dataToUpdate = array(
        'room_num'          => $room_num,
        'room_category'     => $room_category,
        'room_price '       => $room_price,
        'room_desc'         => $room_desc,
        'room_guestcount'   => $room_guestcount,
        'status'            => $room_status,
    );
    
    $cond = "room_id = '{$id}'";

    $insertedId = $crud->update($tableName, $cond, $dataToUpdate);
    echo '<script type="text/javascript">window.location.href = "viewroom.php?success=true";</script>';
}

if (isset($_POST['unarchive'])) {

    $id = $_POST['room_id'];

    $tableName = 'tbl_room';
    
    $dataToUpdate = array('status' => 'Available');
    $cond = "room_id = '{$id}'";
    $crud->update($tableName, $cond, $dataToUpdate);

    echo '<script type="text/javascript">window.location.href = "viewroom.php?success=true";</script>';
    exit();
}

if(isset($_GET['id'])){

    $action = $_GET['action'];
    $id     = $_GET['id'];
    if($action == "remove"){

        $delete = $crud-> delete_one("tbl_room", 'room_id', $id);
        
        echo '<meta http-equiv="refresh" content="2;url=viewroom.php">';
    }

}

if(isset($_GET['id'])){

    $action = $_GET['action'];
    $id     = $_GET['id'];
    if($action == "remove"){

        $delete = $crud-> delete_one("tbl_room", 'room_id', $id);

        if ($delete) {
            echo '<meta http-equiv="refresh" content="1;url=viewroom.php">';
        }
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
                                    <li class="breadcrumb-item active">View Food</li>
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
                                    <h4>Room Details</h4>
                                    
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Image</th>
                                                    <th>Type of Room</th>
                                                    <th>Room No.</th>
                                                    <th>Room Price</th>
                                                    <th>Guest Count</th>
                                                    <th>Status</th>
                                                    <th>Description</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>    
                                            <?php foreach ($rooms as $room) { ?>
                                                    <tr>
                                                        <td>
                                                        <?php
                                                        // Display room image if available
                                                        if (!empty($room['room_image'])) {
                                                            $imagePath = $room['room_image'];
                                                            echo '<img src="' . $imagePath . '" style="max-width: 150px;">';
                                                        } else {
                                                            echo 'No Image';
                                                        }
                                                        ?>
                                                        </td>
                                                        <td><?php echo $room['room_category']; ?></td>
                                                        <td><?php echo $room['room_num']; ?></td>
                                                        <td><?php echo $room['room_price']; ?></td>
                                                        <td><?php echo $room['room_guestcount']; ?></td>
                                                        <td><?php echo $room['status']; ?></td>
                                                        <td><?php echo $room['room_desc']; ?></td>
                                                        <style>.actions{display: flex;}</style>
                                                        <td class = "actions">
                                                        <button type="button" class="btn-editRoom btn btn-primary m-b-10 m-l-5" data-pid="<?php echo $room['room_id'];?>">Change</button>
                                                            <a href="viewroom.php?id=<?php echo $room['room_id'];?>&action=remove" data-delete-url="viewroom.php?id=<?php echo $room['room_id'];?>&action=remove" onclick="confirmDelete(event)">
                                                                <button type="button" class="btn btn-danger m-b-10 m-l-5">Archive</button>
                                                            </a>
                                                        <form action="viewroom.php" method="post">
                                                        <input type="hidden" name="room_id" value="<?php echo $room['room_id']; ?>">
                                                        <input type="submit" name="unarchive" class="btn btn-success m-b-10 m-l-5" value="Unarchive">
                                                        </form>
                                                        </td>
                                                    </tr>
                                            <?php } ?>
                                            </tbody>
                                        </table>

                                        <div id="myModal" class="modal">
                                            <div class="modal-dialog">

                                                <!-- Modal content -->
                                                <div class="modal-content">

                                                <div class="modal-header">
                                                    <h4 class="modal-title">Edit Entry</h4>
                                                    <span class="close" onclick="closeModal()">&times;</span>
                                                </div>

                                                <div class="modal-body" id="room_info">

                                                </div>

                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <style>.lglogo{margin-left: 50%;}</style>
                            <img class="lglogo" src="assets/images/lglogo.png" alt=""/>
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
            window.location.href = "viewroom.php";
            }, 2000);
    }


    $(document).ready(function() {
        $(document).on("click", ".btn-editRoom", function() {
            var id = $(this).data('pid');
            $.ajax({
                url: "process/get_room_data.php",
                method: "GET",
                data: { id: id },
                dataType: "json",
                success: function(response) {
                    $("#room_info").html(response); // assuming response is HTML
                    $('#myModal').modal('show');  // assuming you are using Bootstrap modal
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching data:', error);
                }
            });
        });
    });

    function closeModal() {
    $('#myModal').modal('hide');
    }

    // Custom JavaScript function to handle the confirmation with SweetAlert
    function confirmDelete(event) {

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
            confirmButtonText: 'Yes, archive it!',
            reverseButtons: true
        }).then((result) => {
           // If the user clicks "Yes, delete it!", proceed with the deletion
            if (result.isConfirmed) {

                const deletionSuccessful = true;

                if (deletionSuccessful) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'The room has been archived.',
                        icon: 'success'
                    });

                    setTimeout(() => {
                        // Redirect to the specified URL
                        window.location.replace(deleteUrl);
                    }, 2000);

                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to delete the room.',
                        icon: 'error'
                    });
                }
            }
        });
    }
    </script>
<?php
require_once "includes/footer.php";
?>
