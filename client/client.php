<?php
require_once "includesclient/headerclient.php";
require_once "includesclient/sidebarclient.php";
?>

<style>
    /* Custom styles for the slider */
    .custom-slider-container {
        margin-left: 170px;
        margin-top: 30px;
    }

    .custom-slider {
        width: 1050px;
        height: 550px;
        overflow: hidden;
        border-radius: 3px;
        box-shadow: 3px 10px 15px 0px rgba(0, 0, 0, 0.4);
    }

    .custom-slider img {
        width: 1050px;
        height: 550px;
        border-radius: 3px;
    }

    .custom-slider ul{
        display: flex;
        list-style: none;
        transition: all 1s ease;
    }
</style>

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
            </div>
        </div>

        <!-- Custom slider -->
        <div class="custom-slider-container">
            <div class="custom-slider">
                <ul>
                    <li><img src="assets/images/lareginas.jpg" alt="image one" /></li>
                    <li><img src="assets/images/IMG_1720.jpeg" alt="image two" /></li>
                    <li><img src="assets/images/IMG_1723.jpeg" alt="image three" /></li>
                    <li><img src="assets/images/IMG_1727.jpeg" alt="image four" /></li>
                    <li><img src="assets/images/IMG_1716.jpeg" alt="image four" /></li>
                    <li><img src="assets/images/IMG_1717.jpeg" alt="image four" /></li>
                </ul>
            </div>
        </div>
        <!-- End custom slider -->

    </div>
</div>

    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/promise-polyfill@8.2.0/dist/promise.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.8/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>

let currentSlide = 0;

function startSlider() {
    let imageCount = document.querySelectorAll(".custom-slider img");

    if (imageCount.length === 0) {
        imageCount = document.querySelectorAll(".custom-slider img");
        return;
    }

    let images = document.querySelector(".custom-slider ul");
    // Calculate the translation value based on the current slide index
    let translationValue = -currentSlide * 1050 + "px";
    images.style.transform = "translateX(" + translationValue + ")";

    if (currentSlide === imageCount.length - 1) {
        currentSlide = 0;
    } else {
        currentSlide++;
    }
}

setInterval(() => {
    startSlider();
}, 5000);

const urlParams = new URLSearchParams(window.location.search);
const successParam = urlParams.get('success');

if (successParam === 'true') {
    // Show success message using SweetAlert
    Swal.fire({
        title: 'Success!',
        text: 'Form submitted successfully.',
        icon: 'success'
    });
}

    </script>
    <?php
require_once "includesclient/footerclient.php";
?>