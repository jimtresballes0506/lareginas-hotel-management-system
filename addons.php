<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";


if (isset($_POST['submit'])) {

    $category       = $_POST['category'];
    $addon_name     = $_POST['addon_name'];
    $addon_price    = $_POST['addon_price'];
    $addon_desc     = $_POST['addon_desc'];

    $data = array(
        'category'       => $category,
        'addon_name'     => $addon_name,
        'addon_price'    => $addon_price,
        'addon_desc'     => $addon_desc,
        'status'         => 1
    );

    $tableName = "tbl_addons"; // Replace with your table name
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
                                    <li class="breadcrumb-item active">Add Ons</li>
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
                                    <h4>Addons</h4>
                                </div><br>

                                <div class="card-body">
                                    <div class="basic-form">
                                        <form method="post" action="">
                                            <div class="form-group">

                                            <div class="row">
                                                <h4 class="card-title">Category</h4>

                                                <select name="category" class="form-control" required>
                                                    <option disabled selected="selected">Please Choose Category</option>
                                                    <option value="Beverage">Beverage</option>
                                                    <option value="Food">Food</option>
                                                    <option value="Amenity">Amenity</option>
                                                    <option value="Service">Service</option>
                                                    <option value="Item">Item</option>

                                                </select>
                                            </div><br>

                                            <div class="row">
                                                <h4 class="card-title">Name</h4>
                                                <input type="text" class="form-control input-default" placeholder="Name" name="addon_name" required>
                                            </div><br>

                                            <div class="row">
                                                <h4 class="card-title">Price</h4>

                                                <input type="text" class="form-control input-default" placeholder="Price" name="addon_price" required>
                                            </div><br>

                                            <div class="row">
                                                <h4 class="card-title">Description</h4>

                                                <input type="text" class="form-control input-default" placeholder="Description" name="addon_desc" required>
                                            </div><br>
                                                <input type="submit" name="submit" class="btn btn-success btn-sm m-b-10 m-l-5" value = "Add">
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
require_once "includes/footer.php";
?>