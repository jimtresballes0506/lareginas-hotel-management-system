<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";

$condition = 'status = "Available"';
$items = $crud->getAllRecords('tbl_items');

if (isset($_POST['saveBtn'])) {

    $id = $_POST['item_id'];
 
    $tableName = 'tbl_items';

    $item_name       = $_POST['item_name'];
    $item_price      = $_POST['item_price'];
    $item_status     = $_POST['item_status'];
    $item_desc       = $_POST['item_desc'];

    
    $dataToUpdate = array(
        'item_name'     => $item_name,
        'item_price'    => $item_price,
        'status'        => $item_status,
        'item_desc'     => $item_desc,
    );
    
    $cond = "item_id = '{$id}'";

    $insertedId = $crud->update($tableName, $cond, $dataToUpdate);
    echo '<script type="text/javascript">window.location.href = "viewitems.php?success=true";</script>';
}

if (isset($_POST['unarchive'])) {

    $id = $_POST['item_id'];

    $tableName = 'tbl_items';
    
    $dataToUpdate = array('status' => 'Available');
    $cond = "item_id = '{$id}'";
    $crud->update($tableName, $cond, $dataToUpdate);

    echo '<script type="text/javascript">window.location.href = "viewitems.php?success=true";</script>';
    exit();
}


if(isset($_GET['id'])){

    $action = $_GET['action'];
    $id     = $_GET['id'];
    if($action == "remove"){

        $delete = $crud-> delete_one("tbl_items", 'item_id', $id);

        if ($delete) {
            echo '<meta http-equiv="refresh" content="0.5;url=viewitems.php">';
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
                                    <li class="breadcrumb-item active">View Items</li>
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
                                    <h4>Items Details</h4>
                                    
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Name of Item</th>
                                                    <th>Price</th>
                                                    <th>Description</th>
                                                    <th>Status</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>    
                                            <?php foreach ($items as $item) { 
                                                
                                                $item_id = $item['item_id'];

                                                ?>
                                                    <tr>
                                                        <td><?php echo $item['name']; ?></td>
                                                        <td><?php echo $item['price']; ?></td>
                                                        <td><?php echo $item['item_desc']; ?></td>
                                                        <td><?php echo $item['status'];?></td>
                                                        <style>.actions{display: flex;}</style>
                                                        <td class = "actions">
                                                        <button type="button" class="btn-editBook btn btn-primary m-b-10 m-l-5" data-pid="<?php echo $item_id; ?>">Change</button>
                                                            <a href="viewitem.php?id=<?php echo $item_id;?>&action=remove" data-delete-url="viewitems.php?id=<?php echo $item_id;?>&action=remove" onclick="confirmDelete(event)">
                                                                <button type="button" class="btn btn-danger m-b-10 m-l-5">Archive</button>
                                                            </a>
                                                        <form action="viewitems.php" method="post">
                                                        <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
                                                        <input type="submit" name="unarchive" class="btn btn-success m-b-10 m-l-5" value="Unarchive">
                                                        </form>
                                                        </td>
                                                    </tr>
                                            <?php } ?>
                                            </tbody>
                                        </table>

                                        <!-- The Modal -->
                                        <div id="myModal" class="modal">
                                            <div class="modal-dialog">

                                                <!-- Modal content -->
                                                <div class="modal-content">

                                                <div class="modal-header">
                                                    <h4 class="modal-title">Edit Entry</h4>
                                                    <span class="close" onclick="closeModal()">&times;</span>
                                                </div>

                                                <div class="modal-body" id="item_info">

                                                </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <style>.lglogo{ margin-left: 50px;}</style>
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
            text: 'Changed successfully.',
            icon: 'success'
        });

        setTimeout(function () {
            window.location.href = "viewitems.php";
            }, 2000);
    }


    $(document).ready(function() {
        $(document).on("click", ".btn-editBook", function() {
            var id = $(this).data('pid');
            $.ajax({
                url: "process/get_items_data.php",
                method: "GET",
                data: { id: id },
                dataType: "json",
                success: function(response) {
                    $("#item_info").html(response); // assuming response is HTML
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
                        title: 'Archived!',
                        text: 'Your item has been archived.',
                        icon: 'success'
                    });

                    setTimeout(() => {
                        // Redirect to the specified URL
                        window.location.replace(deleteUrl);
                    }, 1000);

                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to delete the item.',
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
