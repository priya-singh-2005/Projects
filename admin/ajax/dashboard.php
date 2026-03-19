<?php
require('../inc/db_config.php');
require('../inc/essential.php');
adminLogin();

if (isset($_POST['booking_analytics'])) {
    $frm_data = filteration($_POST);

    $condition = "";


    if ($frm_data['period'] == 1) {
        $condition = "WHERE datentime BETWEEN NOW() - INTERVAL 30 DAY AND NOW()";
    } else if ($frm_data['period'] == 2) {
        $condition = "WHERE datentime BETWEEN NOW() - INTERVAL 90 DAY AND NOW()";
    } else if ($frm_data['period'] == 3) {
        $condition = "WHERE datentime BETWEEN NOW() - INTERVAL 1 YEAR AND NOW()";
    }



    $result = mysqli_fetch_assoc(mysqli_query($con, "SELECT
     COUNT(booking_id) AS `total_bookings`,
     SUM(trans_amt) AS `total_amt`,

     COUNT(CASE WHEN booking_status='booked' THEN 1 END) AS `bookings`,
     SUM(CASE WHEN booking_status='booked' THEN `trans_amt` END) AS `active_amt`

     FROM `booking_order` $condition "));

    $output = json_encode($result);
    echo $output;
}

if (isset($_POST['user_analytics'])) {
    $frm_data = filteration($_POST);

    $condition = "";


    if ($frm_data['period'] == 1) {
        $condition = "WHERE datentime BETWEEN NOW() - INTERVAL 30 DAY AND NOW()";
    } else if ($frm_data['period'] == 2) {
        $condition = "WHERE datentime BETWEEN NOW() - INTERVAL 90 DAY AND NOW()";
    } else if ($frm_data['period'] == 3) {
        $condition = "WHERE datentime BETWEEN NOW() - INTERVAL 1 YEAR AND NOW()";
    }

    $total_queries = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(sr_no) AS `count` 
     FROM `user_queries`  $condition "));

    $total_new_reg = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(id) AS `count` 
     FROM `user_cred`  $condition "));
     
     $output =['total_queries'=>$total_queries['count'],
     'total_new_reg'=>$total_new_reg['count']
     ];

     $output=json_encode($output);
     echo $output;
}
