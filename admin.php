<?php
session_start();

require_once "process/admin.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/db.php";
require_once "db/config.php";

function getAvailableFoodCount($db) {
    $category = 'Foods';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status = 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($availableFoodCount);
    $stmt->fetch();
    $stmt->close();

    return $availableFoodCount;
}

function getTotalFoodCount($db) {

    $category = 'Foods';

    $query = "SELECT COUNT(*) AS total_food_count FROM tbl_addons WHERE category = '$category'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($totalFoodCount);
    $stmt->fetch();
    $stmt->close();

    return $totalFoodCount;
}

function getUnavailableFoodCount($db) {

    $category = 'Foods';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status != 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($unavailableFoodCount);
    $stmt->fetch();
    $stmt->close();

    return $unavailableFoodCount;
}

function getAvailableBeverage($db) {
    $category = 'Beverage';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status = 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($availableBeverageCount);
    $stmt->fetch();
    $stmt->close();

    return $availableBeverageCount;
}

function getTotalBeverage($db) {

    $category = 'Beverage';

    $query = "SELECT COUNT(*) AS total_food_count FROM tbl_addons WHERE category = '$category'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($totalBeverageCount);
    $stmt->fetch();
    $stmt->close();

    return $totalBeverageCount;
}

function getUnavailableBeverageCount($db) {

    $category = 'Beverage';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status != 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($unavailableBeverageCount);
    $stmt->fetch();
    $stmt->close();

    return $unavailableBeverageCount;
}

function getAvailableItemsCount($db) {
    $category = 'Items';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status = 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($availableItemsCount);
    $stmt->fetch();
    $stmt->close();

    return $availableItemsCount;
}

function getTotalItemsCount($db) {
    $category = 'Items';

    $query = "SELECT COUNT(*) AS total_food_count FROM tbl_addons WHERE category = '$category'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($totalItemsCount);
    $stmt->fetch();
    $stmt->close();

    return $totalItemsCount;
}

function getUnavailableItemsCount($db) {
    $category = 'Items';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status != 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($unavailableItemsCount);
    $stmt->fetch();
    $stmt->close();

    return $unavailableItemsCount;
}

function getAvailableAmenitiesCount($db) {
    $category = 'Amenity';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status = 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($availableAmenitiesCount);
    $stmt->fetch();
    $stmt->close();

    return $availableAmenitiesCount;
}

function getTotalAmenitiesCount($db) {

    $query = "SELECT COUNT(*) AS total_food_count FROM tbl_addons WHERE category = 'Amenity'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($totalAmenitiesCount);
    $stmt->fetch();
    $stmt->close();

    return $totalAmenitiesCount;
}

function getUnavailableAmenitiesCount($db) {
    $category = 'Amenity';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status != 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($unavailableAmenitiesCount);
    $stmt->fetch();
    $stmt->close();

    return $unavailableAmenitiesCount;
}

function getAvailableServicesCount($db) {
    $category = 'Service';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status = 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($availableServicesCount);
    $stmt->fetch();
    $stmt->close();

    return $availableServicesCount;
}

function getTotalServicesCount($db) {

    $query = "SELECT COUNT(*) AS total_food_count FROM tbl_addons WHERE category = 'Service'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($totalServicesCount);
    $stmt->fetch();
    $stmt->close();

    return $totalServicesCount;
}

function getUnavailableServicesCount($db) {
    $category = 'Service';

    $query = "SELECT COUNT(*) AS available_food_count FROM tbl_addons WHERE category = ? AND status != 'Available'";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $category);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($unavailableServicesCount);
    $stmt->fetch();
    $stmt->close();

    return $unavailableServicesCount;
}

function getAvailableRoomsCount($db) {
    $status = 'Available';

    $query = "SELECT COUNT(*) AS available_rooms_count FROM tbl_room WHERE status = ?";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("s", $status);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($availableRoomsCount);
    $stmt->fetch();
    $stmt->close();

    return $availableRoomsCount;
}

function getUnavailableCount($db) {
    $statusUnavailable = 'Unavailable';
    $statusOccupied = 'Occupied';

    $query = "SELECT COUNT(*) AS unavailable_rooms_count FROM tbl_room WHERE status = ? OR status = ?";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    $stmt->bind_param("ss", $statusUnavailable, $statusOccupied);

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($unavailableCount);
    $stmt->fetch();
    $stmt->close();

    return $unavailableCount;
}

function getTotalRoomsCount($db) {

    $query = "SELECT COUNT(*) AS total_rooms_count FROM tbl_room";

    $stmt = $db->prepare($query);

    if (!$stmt) {
        die("Error in preparing statement: " . $db->error);
    }

    if (!$stmt->execute()) {
        die("Error in executing statement: " . $stmt->error);
    }

    $stmt->bind_result($totalRoomsCount);
    $stmt->fetch();
    $stmt->close();

    return $totalRoomsCount;
}

$db = new mysqli("localhost", "root", "", "regina_db");

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

$availableRoomsCount = getAvailableRoomsCount($db);

$unavailableCount = getUnavailableCount($db);

$totalRoomsCount = getTotalRoomsCount($db);

$availableFoodCount = getAvailableFoodCount($db);

$totalFoodCount = getTotalFoodCount($db);

$unavailableFoodCount = getUnavailableFoodCount($db);

$availableBeverageCount = getAvailableBeverage($db);

$totalBeverageCount = getTotalBeverage($db);

$unavailableBeverageCount = getUnavailableBeverageCount($db);

$availableItemsCount = getAvailableItemsCount($db);

$totalItemsCount = getTotalItemsCount($db);

$unavailableItemsCount = getUnavailableItemsCount($db);

$availableAmenitiesCount = getAvailableAmenitiesCount($db);

$totalAmenitiesCount = getTotalAmenitiesCount($db);

$unavailableAmenitiesCount = getUnavailableAmenitiesCount($db);

$availableServicesCount = getAvailableServicesCount($db);

$totalServicesCount = getTotalServicesCount($db);

$unavailableServicesCount = getUnavailableServicesCount($db);

$db->close();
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
                                    <li class="breadcrumb-item active">Home</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <style>.dlogo{ height: 50px; }</style>
                <section id="main-content">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/door.png" alt=""/></div>
                                    <h5>Available Rooms:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $availableRoomsCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/bed.png" alt=""/></div>
                                    <h5>Total Rooms:</h5>
                                    <h3 class = "text-center"><?php echo $totalRoomsCount;?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/door2.png" alt=""/></div>
                                    <h5>Unavailable/Occupied Rooms:</h5>
                                    <h3 class = "text-center"><?php echo $unavailableCount;?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/fast-food (1).png" alt=""/></div>
                                    <h5>Available Foods:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $availableFoodCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/fast-food.png" alt=""/></div>
                                    <h5>Total Foods:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $totalFoodCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/restaurant.png" alt=""/></div>
                                    <h5>Unavailable Foods:</h5>
                                    <h3 class = "text-center"><?php echo $unavailableFoodCount;?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/fast-food (1).png" alt=""/></div>
                                    <h5>Available Beverages:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $availableBeverageCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/fast-food.png" alt=""/></div>
                                    <h5>Total Foods:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $totalBeverageCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/restaurant.png" alt=""/></div>
                                    <h5>Unavailable Foods:</h5>
                                    <h3 class = "text-center"><?php echo $unavailableBeverageCount;?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/shopping-bag.png" alt=""/></div>
                                    <h5>Available Items:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $availableItemsCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/stand.png" alt=""/></div>
                                    <h5>Total Items:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $totalItemsCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/shopping-bag1.png" alt=""/></div>
                                    <h5>Unavailable Items:</h5>
                                    <h3 class = "text-center"><?php echo $unavailableItemsCount;?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/participation.png" alt=""/></div>
                                    <h5>Available Amenities:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $availableAmenitiesCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/hobby.png" alt=""/></div>
                                    <h5>Total Amenities:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $totalAmenitiesCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/health.png" alt=""/></div>
                                    <h5>Unavailable Amenities:</h5>
                                    <h3 class = "text-center"><?php echo $unavailableAmenitiesCount;?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/call.png" alt=""/></div>
                                    <h5>Available Services:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $availableServicesCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/24h.png" alt=""/></div>
                                    <h5>Total Services:</h5>   
                                </div>
                                <h3 class = "text-center"><?php echo $totalServicesCount;?></h3>  
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-title">
                                <div><img class="dlogo" src="assets/images/help.png" alt=""/></div>
                                    <h5>Unavailable Services:</h5>
                                    <h3 class = "text-center"><?php echo $unavailableServicesCount;?></h3>
                                </div>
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