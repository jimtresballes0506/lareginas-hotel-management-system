<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";

$addons = $crud->getAllRecords('tbl_addons');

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
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Price</th>
                                                    <th>Description</th>
                                                    <th>Category</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($addons as $addon) { ?>
                                                    <tr>
                                                        <td><?php echo $addon['addon_name']; ?></td>
                                                        <td><?php echo $addon['addon_price']; ?></td>
                                                        <td><?php echo $addon['addon_desc']; ?></td>
                                                        <td><?php echo $addon['category']; ?></td>
                                                        <td>
                                                        <button type="button" class="btn btn-success btn-add m-b-10 m-l-5" data-addon-id="<?php echo $addon['addon_id']; ?>">Add</button>
                                                        </td>
                                                    </tr>
                                            <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-title">
                                    <h4>Cart</h4>
                                </div><br>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Quantity</th>
                                                    <th>Price</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                            </div>
                        </div>
                        </div>
                        <div class="col-lg-12">
                            <img class="lglogo" src="assets/images/lglogo.png" alt=""/>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(document).ready(function() {
        // Fetch data using Ajax
        $.ajax({
            url: 'process/get_temp.php',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                // Check if the data is an array
                if (Array.isArray(data)) {
                    // Populate the table with fetched data
                    var tbody = $('#dataTable tbody');
                    $.each(data, function(index, item) {

                        totalPrice = item.quantity * item.price

                        var row = '<tr>' +
                            '<td>' + item.addon_name + '</td>' +
                            '<td>' + item.quantity + '</td>' +
                            '<td>' + totalPrice + '</td>' +
                            '<td><button type="button" class="btn btn-danger btn-add m-b-10 m-l-5" data-addon-id="' + item.addon_id + '">Remove</button></td>' +
                            '</tr>';
                        tbody.append(row);
                    });
                } else {
                    alert('Invalid data format');
                }
            },
            error: function() {
                alert('Error fetching data');
            }
        });
    });

// JavaScript code to handle the "Add" button click
$(document).ready(function() {
    $('.btn-add').on('click', function() {
        // Get the addon ID from the button's data attribute
        var addonId = $(this).data('addon-id');

        var quantity = prompt('Enter quantity:', '1');

        // Send an AJAX request to add the addon to the cart
        $.ajax({
            url: 'process/add_to_cart.php',
            method: 'POST',
            data: { addon_id: addonId, quantity: quantity},
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Show a success message using SweetAlert2
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message
                    });

                    location.reload();


                    // Optionally, you can update the cart table in the HTML dynamically
                    // (e.g., by appending a new row to the cart table)
                } else {
                    // Show an error message using SweetAlert2
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message
                    });
                }
            },
            error: function() {
                // Show a generic error message using SweetAlert2
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Something went wrong. Please try again.'
                });
            }
        });
    });
});
</script>

<?php
require_once "includes/footer.php";
?>