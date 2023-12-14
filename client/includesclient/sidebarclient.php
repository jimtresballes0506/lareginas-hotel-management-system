<?php 

$name = $_SESSION["fullname"];

?>
<body>
    <div class="sidebar sidebar-hide-to-small sidebar-shrink sidebar-gestures">
        <div class="nano">
            <div class="nano-content">
                <ul>
                    <div class="logo"><a href="client.php">
                        <span><img src="assets/images/logo.jpg" alt=""/><span></a>
                    </div>

                    <div class="logo"><span>La Regina's Place</span></div>

                    <li><a href="client.php"><i class="ti-home"></i> Dashboard </a></li>

                    <li><a href="bookingformonline.php"><i class="fa-solid fa-door-open"></i>Online Booking</a></li>

                    <li><a href="viewroomclient.php"><i class="fa-solid fa-door-closed"></i>View Room</a></li>

                    <li><a href="viewfoodclient.php"><i class="fa-solid fa-burger"></i>View Foods</a></li>

                    <li><a href="viewbeverageclient.php"><i class="fa-solid fa-cocktail"></i>View Beverages</a></li>

                    <li><a href="viewamenitiesclient.php"><i class="fa-solid fa-sun"></i>View Amenities</a></li>
            
                    <li><a href="viewservicesclient.php"><i class="fa-solid fa-bell-concierge"></i>View Services</a></li>

                    <li><a href="viewitemsclient.php"><i class="ti-mobile"></i>View Extra Items</a></li>

                    <li><a href="history.php"><i class="ti-search"></i>About Us</a></li>

                    <li><a href="help.php"><i class="ti-help"></i>Help</a></li>

                </ul>
            </div>
        </div>
    </div>
    <!-- /# sidebar -->

    <div class="header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="float-left">
                        <div class="hamburger sidebar-toggle">
                            <span class="line"></span>
                            <span class="line"></span>
                            <span class="line"></span>
                        </div>
                    </div>
                    <div class="float-right">
                        
                    <div class="dropdown dib">
                            <div class="header-icon" data-toggle="dropdown">
                                <span class="user-avatar"><?php echo $name?>
                                </span>
                            </div>

                            <a href="../logout.php">
                                <button class = "ti-power-off btn btn-danger m-b-10 m-l-5"> Logout</button>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>