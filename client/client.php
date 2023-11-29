<?php
require_once "includesclient/headerclient.php";
require_once "includesclient/sidebarclient.php";

?>
    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Hello, <span>Welcome to La'Reginas Place</span></h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                    <li class="breadcrumb-item ">Home</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                  <?php
                    require_once "includesclient/dashboardclient.php";
                  ?>
                <!-- /# row -->
                <!-- Main section below! -->
            </div>
        </div>
    </div>
    <?php
require_once "includesclient/footerclient.php";
?>