<?php
require_once "db/db.php";
require_once "includesclient/headerclient.php";
require_once "includesclient/sidebarclient.php";
require_once "db/config.php";

// Get all records from the 'products' table
$condition = 'status = "Available"';

$addons = $crud->getAllRecords('tbl_addons' , $condition);

?>
<style>

.img-fluid {
    width: 120px;
    height: 80px;
    margin-left: 1px;
    margin-top: 5px;
    margin-bottom: 5px;
    display: block;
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
                                    <li class="breadcrumb-item active">View Add-ons</li>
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
                                    <h4>Available Items </h4>
                                    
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
                                                    <th>Category</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($addons as $addon) { ?>
                                                    <tr>
                                                      <td>
    <?php
    // Display room image if available
    if (!empty($addon['addon_img'])) {
        $imagePath = "../" . $addon['addon_img'];
        echo '<img src="' . $imagePath . '" class="img-fluid" style="max-width: 120px;" alt="Addon Image">';
    } else {
        echo 'No Image';
    }
    ?>
</td>

                                                        <td><strong><?php echo $addon['addon_name']; ?></strong></td>
                                                        <td><strong><?php echo $addon['addon_price']; ?></strong></td>
                                                        <td><strong><?php echo $addon['addon_desc']; ?></strong></td>
                                                        <td><strong><?php echo $addon['category']; ?></strong></td>
                                                    </tr>
                                            <?php } ?>
                                            </tbody>
                                        </table>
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