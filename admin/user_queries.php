<?php
require('inc/essential.php');
require('inc/db_config.php');
adminLogin();

if (isset($_GET['seen'])) {
    $frm_data = filteration($_GET);

    if ($frm_data['seen'] == 'all') {
      $q = "UPDATE `user_queries` SET `seen`=? ";
        $values = [1];
        if (update($q, $values, 'i')) {
            alert('success', 'Marked all as Read');
        } else {
            alert('error', 'operation failed');
        }

    } else {
        $q = "UPDATE `user_queries` SET `seen`=? WHERE `sr_no`=?";
        $values = [1, $frm_data['seen']];
        if (update($q, $values, 'ii')) {
            alert('success', 'Marked as Read');
        } else {
            alert('error', 'operation failed');
        }
    }
}

if (isset($_GET['del'])) {
    $frm_data = filteration($_GET);

    if ($frm_data['del'] == 'all') {
     $q = "DELETE FROM `user_queries`";
        if (mysqli_query($con,$q)){
            alert('success', 'All Data Delete');
        } else {
            alert('error', 'operation failed');
        }


    } else {
        $q = "DELETE FROM `user_queries` WHERE `sr_no`=?";
        $values = [$frm_data['del']];
        if (delete($q, $values, 'i')) {
            alert('success', 'Data Delete');
        } else {
            alert('error', 'operation failed');
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Queries</title>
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
    <div class="container-fluid" id="main-">
        <div class="row">
            <div class="col-lg-10 p-4 ms-auto overflow-hidden">
                <h3 class="mb-4 fs-1">User Queries</h3>


                <div class="card border-0 shadow mb-5">
                    <div class="card-body">

                        <div class="text-end mb-4">
                            <a href="?seen=all" class="btn btn-dark rounded shadow-none btn-sm">Mark all Read</a>
                            <a href="?del=all" class="btn btn-dark rounded shadow-none btn-sm">Delete all </a>

                        </div>

                        <div class="table-responsive-md" style="height:450px; overflow-y: scroll;">

                            <table class="table">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-light fs-5">
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col" width="20%">Subject</th>
                                        <th scope="col" width="30%">Message</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $q = "SELECT * FROM `user_queries` ORDER BY `sr_no` DESC";
                                    $data = mysqli_query($con, $q);
                                    $i = 1;
                                    while ($row = mysqli_fetch_assoc($data)) {

                                       $date= date('d-m-Y',strtotime($row['datentime']));

                                        $seen = '';
                                        if ($row['seen'] != 1) {
                                            $seen = "<a href='?seen=$row[sr_no]' class='btn btn-sm rounded-pill fw-bold btn-light'>Mark as Read</a> <br>";
                                        }
                                        $seen .= "<a href='?del=$row[sr_no]' class='btn btn-sm rounded-pill fw-bold btn-light mt-3'>Delete</a>";
                                        echo <<<query
                                        <tr class="bg-dark text-light fs-5" >
                                        <td>$i</td>
                                        <td>$row[name]</td>
                                        <td>$row[email]</td>
                                        <td>$row[subject]</td>
                                        <td>$row[message]</td>
                                        <td>$date</td>
                                        <td>$seen</td>
                                        
                                        </tr>

                                        query;
                                        $i++;
                                    }

                                    ?>
                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php require('inc/script.php'); ?>

</body>

</html>