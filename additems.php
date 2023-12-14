<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";

if(isset($_POST['submit'])){

    $item_name 		  = $_POST['item_name'];
    $item_price       = $_POST['item_price'];
    $item_desc      = $_POST['item_desc'];    

    $data = array(
        'name'  		 => $item_name,
        'price'      	 => $item_price,
        'item_desc'        => $item_desc,
        'status'         => "Available", 
    );
    $tableName = 'tbl_items';
    $crud->createRecord($tableName, $data);

    echo '<script type="text/javascript">window.location.href = "additems.php?success=true";</script>';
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
                                    <h4>Add Extra Items</h4>
                                </div>

                                <div class="card-body">
                                    <div class="basic-form">
                                    <form method="post" action="">
                                        <form method ="post" action="">
                                            <div class="form-group">
                                                <input type="text" class="form-control input-default " placeholder="Item Name" name="item_name" required>
                                                <br>
                                                <input type="text" class="form-control input-default " placeholder="Item Price" name="item_price" required oninput="this.value = this.value.replace(/[^0-9]/g, '')" >
                                                <br>
                                                <input type="text" class="form-control input-default " placeholder="Item Description" name="item_desc" required>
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
            window.location.href = "additems.php";
            }, 2000);
    }

</script>
<?php
require_once "includes/footer.php";
?>