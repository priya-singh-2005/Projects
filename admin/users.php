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
    <title>Admin- Users</title>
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
                <h3 class="mb-4">Users</h3>


                <div class="card border-0 shadow mb-5">
                    <div class="card-body">

                        <div class="text-end mb-4">

                            <input type="text" oninput="search_user(this.value)" class="form-control shadow-none w-25 ms-auto " placeholder="type to search">
                        </div>



                        <div class="table-responsive">

                            <table class="table text-center" style="min-width:300px;">
                                <thead>
                                    <tr class="bg-dark text-light fs-5">
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Phone no.</th>
                                        <th scope="col">Location</th>
                                        <th scope="col">DOB</th>
                                        <th scope="col">Date</th>

                                    </tr>
                                </thead>
                                <tbody id="users-data">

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
        function get_users() {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/users.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('users-data').innerHTML = this.responseText;


            }

            xhr.send('get_users');
        }

        function search_user(username) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/users.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('users-data').innerHTML = this.responseText;


            }

            xhr.send('search_user&name='+username);
        }

        window.onload = function() {
            get_users();
        }
    </script>

</body>

</html>