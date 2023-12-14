<?php
require_once "db/db.php";
require_once "includesclient/headerclient.php";
require_once "includesclient/sidebarclient.php";
require_once "db/config.php";

$condition = 'category = "Beverage"';
$beverages = $crud->getAllRecords('tbl_addons' , $condition);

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
                                    <li class="breadcrumb-item active">View Beverages</li>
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
                                    <h4>Beverages Details</h4>
                                    
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Name of Beverage</th>
                                                    <th>Price</th>
                                                    <th>Beverage Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>    
                                            <?php foreach ($beverages as $beverage) { ?>
                                                    <tr>
                                                        <td><?php echo $beverage['addon_name']; ?></td>
                                                        <td><?php echo $beverage['addon_price']; ?></td>
                                                        <td><?php echo $beverage['addon_desc']; ?></td>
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
