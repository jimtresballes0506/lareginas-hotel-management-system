<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";

$bookings = $crud->getAllRecords('tbl_booking');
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
                                    <li class="breadcrumb-item active">View Client</li>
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
                        <div class="col-lg-10">
                            <div class="card">
                                <div class="card-title">
                                    <h4>Customer Data</h4>        
                                </div>
                                <div class="bootstrap-data-table-panel">
                                    <div class="table-responsive">
                                        <table id="row-select-view" class="display table table-borderd table-hover">
                                            <thead>
                                               <tr>
                                                    <th>Customer No.</th>
                                                    <th>Name</th>
                                                    <th>Adress</th>
                                                    <th>Phone No.</th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>    
                                            <?php foreach ($bookings as $booking) { ?>
                                                    <tr>
                                                        <td><?php echo $booking['booking_id']; ?></td>
                                                        <td><?php echo $booking['name']; ?></td>
                                                        <td><?php echo $booking['address']; ?></td>
                                                        <td><?php echo $booking['cp']; ?></td>
                                                        <td><button onclick = "location.href = 'addons.php' " type="button"class="btn btn-primary btn-sm m-b-10 m-l-5"><i class="ti-plus"></i>Add-ons</button></td>                                                 
                                                    <td><button onclick = "location.href = 'statementofaccount.php' " type="button"class="btn btn-danger btn-sm m-b-10 m-l-5"><i class="ti-shopping-cart"></i> Check-out</button></td>
                                                    </tr>
                                            <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /# card -->
                        </div>
                        <!-- /# column -->
                    </div>
                    <!-- /# row -->

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="footer">
                                <p>2023 © Admin Board. - <a href="#">jnj2023@gmail..com</a></p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
<?php

require_once "includes/footer.php";
?>