<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";

$condition = 'status = "Available"';
$addons = $crud->getAllRecords('tbl_addons', $condition);

if (isset($_POST['saveBtn'])) {
    $id = $_POST['addon_id'];
    $tableName = 'tbl_addons';

    $addon_name = $_POST['addon_name'];
    $addon_price = $_POST['addon_price'];
    $category = $_POST['category'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];

        $uploadDir = "uploads/";
        $destPath = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $dataToUpdate = array(
                'addon_name' => $addon_name,
                'addon_price' => $addon_price,
                'category' => $category,
                'image' => $destPath
            );

            $cond = "addon_id = '{$id}'";

            $insertedId = $crud->update($tableName, $cond, $dataToUpdate);

            echo '<script type="text/javascript">window.location.href = "viewaddons.php?success=true";</script>';
        } else {
            // File upload failed
            echo '<script type="text/javascript">window.location.href = "viewaddons.php?success=false";</script>';
        }
    } else {
        // Handle the case where no file is selected
        echo "No image selected.";
    }
}

if (isset($_POST['unarchive'])) {

    $id = $_POST['addon_id'];

    $tableName = 'tbl_addons';
    
    $dataToUpdate = array('status' => 'Available');
    $cond = "addon_id = '{$id}'";
    $crud->update($tableName, $cond, $dataToUpdate);

    echo '<script type="text/javascript">window.location.href = "viewaddons.php?success=true";</script>';
    exit();
}

if(isset($_GET['id'])){

    $action = $_GET['action'];
    $id     = $_GET['id'];
    if($action == "remove"){

        $delete = $crud-> delete_one("tbl_addons", 'addon_id', $id);
        
        echo '<meta http-equiv="refresh" content="1;url=viewaddons.php">';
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
                                    <li class="breadcrumb-item active">View addons</li>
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
                                    <h4>addon Details</h4>
                                    
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Image</th>
                                                    <th>Name</th>
                                                    <th>Price</th>
                                                    <th>Description</th>
                                                    <th>Status</th>
                                                    <th>Category</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($addons as $addon) { ?>
                                                    <tr>
                                                    <td>
                                                        <?php
                                                        // Display room image if available
                                                        if (!empty($addon['image'])) {
                                                            $imagePath = $addon['image'];
                                                            echo '<img src="' . $imagePath . '" style="max-width: 150px;">';
                                                        } else {
                                                            echo 'No Image';
                                                        }
                                                        ?>
                                                        </td>
                                                        <td><?php echo $addon['addon_name']; ?></td>
                                                        <td><?php echo $addon['addon_name']; ?></td>
                                                        <td><?php echo $addon['addon_price']; ?></td>
                                                        <td><?php echo $addon['addon_desc']; ?></td>
                                                        <td><?php echo $addon['category']; ?></td>
                                                        <td><?php echo $addon['status']; ?></td>
                                                        <style>.actions{display: flex;}</style>
                                                        <td class = "actions">
                                                        <button type="button" class="btn-editaddons btn btn-primary m-b-10 m-l-5" data-pid="<?php echo $addon['addon_id'];?>">Change</button>
                                                            <a href="viewaddons.php?id=<?php echo $addon['addon_id'];?>&action=remove" data-delete-url="viewaddons.php?id=<?php echo $addon['addon_id'];?>&action=remove" onclick="confirmDelete(event)">
                                                                <button type="button" class="btn btn-danger m-b-10 m-l-5">Archive</button>
                                                            </a>
                                                        <form action="viewaddons.php" method="post">
                                                        <input type="hidden" name="addon_id" value="<?php echo $addon['addon_id']; ?>">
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

                                                <div class="modal-body" id="addon_info">

                                                </div>

                                                </div>
                                            </div>
                                        </div>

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


    $(document).ready(function() {
        $(document).on("click", ".btn-editaddons", function() {
            var id = $(this).data('pid');
            $.ajax({
                url: "process/get_addon_data.php",
                method: "GET",
                data: { id: id },
                dataType: "json",
                success: function(response) {
                    $("#addon_info").html(response); // assuming response is HTML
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
                        text: 'Your addon has been archived.',
                        icon: 'success'
                    });

                    setTimeout(() => {
                        // Redirect to the specified URL
                        window.location.replace(deleteUrl);
                    }, 2000);

                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to delete the addon.',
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