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
    <title>Admin- Bookings Records</title>
    <?php require('inc/links.php'); ?>
    <style>
        h3 {
            font-weight: bolder;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }
        
    </style>

</head>

<body>
    <?php require('inc/header.php'); ?>
    <div class="container-fluid" id="main-content">
        <div class="row">
            <div class="col-lg-10 p-4 ms-auto overflow-hidden">
                <h3 class="mb-4 fs-1">Bookings Records</h3>


                <div class="card border-0 shadow mb-5">
                    <div class="card-body">
                        <!-- <div class="text-end mb-4">

                            <input type="text" oninput="search_user(this.value)" class="form-control shadow-none w-25 ms-auto " placeholder="type to search">
                        </div> -->

                        <div class="table-responsive">

                            <table class="table text-center" style="min-width:1200px;">
                                <thead>
                                    <tr class="bg-dark text-light fs-5">
                                        <th scope="col">#</th>
                                        <th scope="col">User Details</th>
                                        <th scope="col">Room Details</th>
                                        <th scope="col">Bookings Details</th>
                                        <th scope="col">Status</th>
                                   
                                    </tr>
                                </thead>
                                <tbody id="table-data">

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  <?php require('inc/script.php'); ?>


  <script>

    function get_bookings(search=''){
        let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/bookings.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('table-data').innerHTML = this.responseText;


            }

            xhr.send('get_bookings&search='+search);
    }


    window.onload = function() {
            get_bookings();
        }
  </script>

</body>
</html>

