<?php
require_once "db/db.php";
require_once "includesclient/headerclient.php";
require_once "includesclient/sidebarclient.php";
require_once "db/config.php";

$addons = $crud->getAllRecords('tbl_addons');

$room_id = $_SESSION['room_id'];

?>

<input type="hidden" id="room_id" value="<?php echo $room_id; ?>">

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
                                                    <th>Subtotal</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="card-footer text-right">
                                    <button type="button" class="btn-checkout btn btn-success">Checkout</button>
                                </div>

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

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    $(document).ready(function() {
    $(document).on("click", ".btn-checkout", function() {

        var room_id = $("#room_id").val();

        $.ajax({
            url: '../process/checkout.php',
            method: 'GET',
            data: { id: room_id },
            dataType: 'json',
            success: function(response) {
                if(response == 1){
                    window.location.href = 'addonsclient.php?success=true';
                }
            }
        });
    });
});


$(document).ready(function() {
        // Fetch data using Ajax
        $.ajax({
            url: '../process/get_temp.php',
            method: 'GET',
            dataType: 'json',
            success: function(data) {

                if (Array.isArray(data)) {
                    // Populate the table with fetched data
                    var tbody = $('#dataTable tbody');
                    $.each(data, function(index, item) {

                        totalPrice = item.qty * item.price

                        var row = '<tr>' +
                            '<td>' + item.addon_name + '</td>' +
                            '<td>' + item.qty + '</td>' +
                            '<td class="text-right">' + item.price + '</td>' +
                            '<td class="text-right">' + totalPrice.toFixed(2) + '</td>' +
                            '<td><button type="button" class="btn-delete btn btn-danger btn-add m-b-10 m-l-5" data-addon-id="' + item.addon_id + '">Remove</button></td>' +
                            '</tr>';
                        tbody.append(row);
                    });
                }
            },
            error: function() {
                alert('Error fetching data');
            }
        });
    });

    $(document).ready(function() {
    $(document).on("click", ".btn-delete", function() {
        var addonId = $(this).data('addon-id');
        if (addonId) {

            $.ajax({
            url: "../process/delete_temp.php",
            method: "GET",
            data: { id: addonId },
            dataType: "json",
            success: function(response) {
                location.reload()
            },
            error: function(xhr, status, error) {
                console.error('Error deleting addon:', error);
            }
        });
        } else {
            console.error('Addon ID not found.');
        }
    });
});




// JavaScript code to handle the "Add" button click
$(document).ready(function() {
    $('.btn-add').on('click', function() {
        // Get the addon ID from the button's data attribute
        var addonId = $(this).data('addon-id');

        var quantity = prompt('Enter quantity:', '1');

        var room_id = $("#room_id").val();

        if (quantity != null) {

        // Send an AJAX request to add the addon to the cart
        $.ajax({
            url: '../process/add_to_cart.php',
            method: 'POST',
            data: { addon_id: addonId, quantity: quantity, room_id: room_id},
            dataType: 'json',
            success: function(response) {
                if (response.success) {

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

    }
    });
});

    const urlParams = new URLSearchParams(window.location.search);
    const successParam = urlParams.get('success');

    if (successParam === 'true') {
        // Show success message using SweetAlert
        Swal.fire({
            title: 'Success!',
            text: 'Checked out Successfully.',
            icon: 'success'
        });

        setTimeout(function () {
            window.location.href = "client.php";
            }, 2000);
    }
</script>

<?php
require_once "includesclient/footerclient.php";
?>