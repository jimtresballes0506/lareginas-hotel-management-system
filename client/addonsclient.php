<?php
require_once "db/db.php";
require_once "includesclient/headerclient.php";
require_once "includesclient/sidebarclient.php";
require_once "db/config.php";

$condition = 'status = "Available"'; //Reserved and Occupied di mag gwa
$foods = $crud->getAllRecords('tbl_foods', $condition);
$items = $crud->getAllRecords('tbl_items', $condition);
$amenities = $crud->getAllRecords('tbl_amenities', $condition);

if (isset($_POST['submit'])) {

    $amenities = $_POST['amenities'];
    $foods = $_POST['foods'];
    $items = $_POST['items'];

    $data = array(
        'amenities' => $amenities,
        'foods' => $foods,
        'items' => $items
    );

    $tableName = "tbl_booking"; // Replace with your table name
    $latestId = $crud->getLatestId($tableName);
    $cond = "booking_id = $latestId";

    $crud->updateData($tableName, $cond, $data);

    echo '<script type="text/javascript">window.location.href = "client.php?success=true";</script>';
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
                                                <h4 class="card-title">Amenities</h4>

                                                <select name="amenities" class="form-control" required>
                                                    <option disabled selected="selected" value = "None">Please Choose an Activity</option>
                                                    <?php foreach ($amenities as $amenity) { ?>
                                                            <tr>
                                                                <option value="<?php echo $amenity['amenities_name']; ?>"><?php echo $amenity['amenities_name']. " - ₱" .$amenity['amenities_price']; ?></td>
                                                            </tr>
                                                    <?php } ?>
                                                </select>
                                            </div><br>

                                            <div class="row">
                                                <h4 class="card-title">Foods</h4>

                                                <select name="foods" class="form-control" required>
                                                    <option disabled selected="selected" value = "None">Please Choose a Food</option>
                                                    <?php foreach ($foods as $food) { ?>
                                                            <tr>
                                                                <option value="<?php echo $food['food_name']; ?>"><?php echo $food['food_name']. " - ₱" .$food['food_price']; ?></td>
                                                            </tr>
                                                    <?php } ?>
                                                </select>
                                            </div><br>

                                            <div class="row">
                                                <h4 class="card-title">Extra Item</h4>

                                                <select name="items" class="form-control" name="item_id" required>
                                                    <option disabled selected="selected" value = "None">Please Choose an Item</option>
                                                    <?php foreach ($items as $item) { ?>
                                                            <tr>
                                                                <option value="<?php echo $item['name']; ?>"><?php echo $item['name']. " - ₱" .$item['price']; ?></td>
                                                            </tr>
                                                    <?php } ?>
                                                </select>
                                            </div><br>

                                                <input type="submit" name="submit" class="btn btn-success btn-sm m-b-10 m-l-5" value = "Add">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-body"></div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                        <style>.lglogo{display: block; margin-left: auto; margin-right: auto;}</style>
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