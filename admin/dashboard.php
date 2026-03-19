<?php
require('inc/essential.php');
require('inc/db_config.php');
adminLogin();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
    <?php require('inc/links.php'); ?>
    <style>
        h3 {
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }
        .card{
            box-shadow: 8px 7px 15px black;
            border-radius: 20px !important;
        }
    </style>

</head>

<body>
    <?php
    require('inc/header.php');

    $is_shutdown = mysqli_fetch_assoc(mysqli_query($con, "SELECT `shutdown` FROM `settings`"));

    $current_bookings = mysqli_fetch_assoc(mysqli_query($con, "SELECT
     COUNT(CASE WHEN booking_status='booked' THEN 1 END) AS `bookings` FROM `booking_order` "));

    $unread_queries = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(sr_no) AS `count` 
     FROM `user_queries` WHERE `seen`= 0 "));


    $current_users = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(id) AS `total` FROM `user_cred`"));


    ?>


    <div class="container-fluid" id="main-">
        <div class="row">
            <div class="col-lg-10 p-4 ms-auto overflow-hidden">
                <div class="d-flex align-items-center justify-content-between text-capitalize mb-5">
                    <h3 class="text-uppercase fw-bold fs-4 ">Dashboard</h3>
                    <?php
                    if ($is_shutdown['shutdown']) {
                        echo <<<data
                         <h6 class="badge bg-danger  py-2 px-3 rounded-5 fs-4 fw-light ">Shutdown mode is active!</h6>

                        data;
                    }
                    ?>

                </div>

                <div class="row mb-3">
                    <div class="col-md-3 mb-4 mt-3">
                        <a href="bookings.php" class="text-decoration-none text-light ">
                            <div class="card text-center p-3 bg-dark  ">
                                <h6 class="fs-4 fw-bold lh-4">Bookings</h6>
                                <h1 class="mt-2 mb-0 text-white"><?php echo $current_bookings['bookings'] ?></h1>
                            </div>
                        </a>

                    </div>
                    <div class="col-md-3 mb-4 mt-3 ">
                        <a href="#" class="text-decoration-none text-white ">
                            <div class="card text-center p-3  bg-danger ">
                                <h6 class="fs-4 fw-bold  lh-4">Refund Bookings</h6>
                                <h1 class="mt-2 mb-0 ">0</h1>
                            </div>
                        </a>

                    </div>
                    <div class="col-md-3 mb-4 mt-3">
                        <a href="user_queries.php" class="text-decoration-none text-dark">
                            <div class="card text-center p-3 bg-warning  ">
                                <h6 class="fs-4 fw-bold  lh-4">User Queries</h6>
                                <h1 class="mt-2 mb-0 text-dark"><?php echo $unread_queries['count'] ?></h1>
                            </div>
                        </a>

                    </div>
                    <div class="col-md-3 mb-4 mt-3">

                        <div class="card text-center p-3 bg-primary  ">
                            <h6 class="fs-4 fw-bold text-light lh-4">Rating & Reviews</h6>
                            <h1 class="mt-2 mb-0 text-white">100</h1>
                        </div>

                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between  mb-3">
                    <h5 class=" fw-bold fs-4">Bookings Analytics</h5>
                    <select name="" id="" onchange=" booking_analytics(this.value)" class="form-select shadow-none fs-4 fw-bold  text-white  rounded-3 w-auto bg-secondary">
                        <option  value="1">Past 30 Days</option>
                        <option value="2">Past 90 Days</option>
                        <option value="3">Past 1 year</option>
                        <option value="4">All time</option>
                    </select>

                </div>

                <div class="row mb-3">
                    <div class="col-md-3 mb-4 mt-3">
                        <div class="card text-center p-3 bg-info ">
                            <h6 class="fs-4 text-dark fw-bold lh-4">Total Bookings</h6>
                            <h1 class="mt-2 mb-0 text-dark" id="total_bookings">0</h1>
                            <h4 class="mt-2 mb-0 fw-bold" id="total_amt"></h4>
                        </div>

                    </div>
                    <div class="col-md-3 mb-4 mt-3">
                        <div class="card text-center p-3  bg-success   ">
                            <h6 class="fs-4 text-light fw-bold lh-4" >Active Bookings</h6>
                            <h1 class="mt-2 mb-0 text-white" id="active_bookings">0</h1>
                            <h4 class="mt-2 mb-0 text-white" id="active_amt">₹</h4>
                        </div>

                    </div>
                    <div class="col-md-3 mb-4 mt-3">
                        <div class="card text-center p-3 bg-danger  ">
                            <h6 class="fs-4 text-light fw-bold lh-4">Cancelled Bookings</h6>
                            <h1 class="mt-2 mb-0 text-white">0</h1>
                            <h4 class="mt-2 mb-0 text-white">₹0</h4>
                        </div>

                    </div>

                </div>

                <div class="d-flex align-items-center justify-content-between  mb-3">
                    <h5 class=" fw-bold fs-4 ">Users,Queries,Reviews Analytics</h5>
                    <select name="" id="" onchange="user_analytics(this.value)" class="form-select shadow-none fs-4 fw-bold  text-white rounded-3 w-auto bg-secondary">
                        <option value="1">Past 30 Days</option>
                        <option value="2">Past 90 Days</option>
                        <option value="3">Past 1 year</option>
                        <option value="4">All time</option>
                    </select>

                </div>

                <div class="row mb-3">
                    <div class="col-md-3 mb-4 mt-3">
                        <div class="card text-center p-3 bg-success  ">
                            <h6 class="fs-4 text-light fw-bold lh-4">New Registration</h6>
                            <h1 class="mt-2 mb-0 text-white" id="total_new_reg"></h1>

                        </div>

                    </div>
                    <div class="col-md-3 mb-4 mt-3">
                        <div class="card text-center p-3 bg-warning  ">
                            <h6 class="fs-4 text-dark fw-bold lh-4">Queries</h6>
                            <h1 class="mt-2 mb-0 text-dark" id="total_queries"></h1>

                        </div>

                    </div>
                    <div class="col-md-3 mb-4 mt-3">
                        <div class="card text-center p-3 bg-primary ">
                            <h6 class="fs-4 text-light fw-bold lh-4">Reviews</h6>
                            <h1 class="mt-2 mb-0 text-white">100</h1>

                        </div>

                    </div>

                </div>

                <h5 class=" fw-bold fs-4">Users</h5>
                <div class="row mb-3">
                    <div class="col-md-3 mb-4 mt-3">
                        <div class="card text-center p-3 bg-info ">
                            <h6 class="fs-4 text-dark fw-bold lh-4">Total users</h6>
                            <h1 class="mt-2 mb-0 text-dark"><?php echo $current_users['total'] ?></h1>

                        </div>

                    </div>
                    <div class="col-md-3 mb-4 mt-3">
                        <div class="card text-center p-3 bg-success">
                            <h6 class="fs-4 text-light fw-bold lh-4">Active Users</h6>
                            <h1 class="mt-2 mb-0 text-white"><?php echo $current_users['total'] ?></h1>

                        </div>

                    </div>
                    <div class="col-md-3 mb-4 mt-3">
                        <div class="card text-center p-3 bg-secondary  ">
                            <h6 class="fs-4 text-light fw-bold lh-4">Inactive Users</h6>
                            <h1 class="mt-2 mb-0 text-white">0</h1>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php require('inc/script.php'); ?>

    <script>
        function booking_analytics(period = 1) {

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/dashboard.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                let data = JSON.parse(this.responseText);
                // console.log(data);
                document.getElementById('total_bookings').textContent=data.total_bookings;
                document.getElementById('total_amt').textContent='₹ '+data.total_amt;
            
                document.getElementById('active_bookings').textContent=data.bookings;
                document.getElementById('active_amt').textContent='₹ '+data.active_amt;
            
            }
            xhr.send('booking_analytics&period='+period);

        }

        function user_analytics(period = 1) {

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/dashboard.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                let data = JSON.parse(this.responseText);
               
                document.getElementById('total_new_reg').textContent=data.total_new_reg;
                
            
                document.getElementById('total_queries').textContent=data.total_queries;
                
            
            }
            xhr.send('user_analytics&period='+period);

        }

        window.onload = function() {
            booking_analytics();
            user_analytics();
        }
    </script>
</body>

</html>