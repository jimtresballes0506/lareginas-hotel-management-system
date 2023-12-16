<?php
session_start();

require_once "process/admin.php";
require_once "db/db.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "db/config.php";

    
if (isset($_POST['submit'])) {
    // Your form data
    $category       = $_POST['category'];
    $addon_name     = $_POST['addon_name'];
    $addon_price    = $_POST['addon_price'];
    $quantity       = $_POST['quantity'];
    $addon_desc     = $_POST['addon_desc'];

        // Check if a file is selected for upload
        if (isset($_FILES['addon_img']) && $_FILES['addon_img']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['addon_img']['tmp_name'];
            $fileName = $_FILES['addon_img']['name'];
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

            $uniqueFileName = uniqid('image_') . '.' . $fileExtension;

            // Set the upload destination directory
            $uploadDir = "uploads/";

            // Specify the path to move the uploaded file
            $destPath = $uploadDir . $uniqueFileName;

            // Move the uploaded file to the specified directory
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                // File upload successful, insert data into the database
                    $data = array(
                        'category'       => $category,
                        'addon_name'     => $addon_name,
                        'addon_price'    => $addon_price,
                        'quantity'       => $quantity,
                        'addon_desc'     => $addon_desc,
                        'addon_img'      => $destPath,
                        'status'         => "Available",
                        );
                $tableName = 'tbl_addons';
                $crud->createRecord($tableName, $data);

                echo '<script type="text/javascript">window.location.href = "addons.php?success=true";</script>';
            } else {
                // File upload failed
                echo "File upload failed.";
            }
        } else {
            // Handle the case where no file is selected
            echo "No image selected.";
        }
    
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
                                        <form method="post" action=""enctype="multipart/form-data" required>
                                        <div class="form-group">

                                            <div class="row">
                                                <h4 class="card-title">Category</h4>

                                                <select name="category" class="form-control" required>
                                                    <option value="" selected disabled>Please Choose Category</option>
                                                    <option value="Beverage">Beverage</option>
                                                    <option value="Foods">Foods</option>
                                                    <option value="Amenities">Amenity</option>
                                                    <option value="Services">Service</option>
                                                    <option value="Items">Items</option>

                                                </select>
                                            </div><br>

                                            <div class="row">
                                                <h4 class="card-title">Name</h4>
                                                <input type="text" class="form-control input-default" placeholder="Name" name="addon_name" oninput="capitalizeFirstLetter(this)" required>
                                            </div><br>

                                            <div class="row">
                                                <h4 class="card-title">Price</h4>

                                                <input type="number" class="form-control input-default" placeholder="Price" name="addon_price" required>
                                            </div><br>

                                            <div class="row">
                                                <h4 class="card-title">Quantity</h4>

                                                <input type="number" class="form-control input-default" placeholder="Quantity" name="quantity" required>
                                            </div><br>

                                            <div class="row">
                                                <h4 class="card-title">Description</h4>
                                                <input type="text" class="form-control input-default" placeholder="Description" name="addon_desc" oninput="capitalizeFirstLetter(this)"required>
                                            </div><br>
                                            <div class="row">
                                            <h4 class="card-title">Upload Image</h4>
                                            <input type="File" class="form-control input-default" name="addon_img" required>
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
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/promise-polyfill@8.2.0/dist/promise.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.8/dist/umd/popper.min.js"></script>
    
    <script>
        
        function capitalizeFirstLetter(input) {
        // Capitalize the first letter
        input.value = input.value.charAt(0).toUpperCase() + input.value.slice(1);
    }

    const urlParams = new URLSearchParams(window.location.search);
        const successParam = urlParams.get('success');

        if (successParam === 'true') {
            // Show success message using SweetAlert
            Swal.fire({
                title: 'Success!',
                text: 'Form submitted successfully.',
                icon: 'success'
            });

            setTimeout(function () {
            window.location.href = "addons.php";
            }, 2000);
        }
</script>
<?php
require_once "includes/footer.php";
?>