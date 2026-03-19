<?php
require('../inc/db_config.php');
require('../inc/essential.php');
adminLogin();

if (isset($_POST['get_bookings'])) {
    $frm_data = filteration($_POST);
    

    $query = "SELECT bo.*, bd.* FROM `booking_order` bo 
        INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id 
        WHERE ((bo.booking_status='failed' AND bo.refund=1) OR (bo.booking_status='booked'))
        AND (bo.order_id LIKE ? OR bd.phonenum LIKE ? OR  bd.user_name LIKE ? ) 
        ORDER BY bo.booking_id DESC  ";
    $res=select($query,["%$frm_data[search]%","%$frm_data[search]%","%$frm_data[search]%"],'sss');

   

    $i=1;
    $table_data="";
    $total_rows= mysqli_num_rows($res);


    if($total_rows == 0){
        $output= json_encode(["table_data"=>"<b>NO DATA FOUND </b>","pagination"=>'']);
        exit;
    }

    while($data = mysqli_fetch_assoc($res)){

    $date= date("d-m-y",strtotime($data['datentime']));
    $checkin= date("d-m-y",strtotime($data['check_in']));
    $checkout= date("d-m-y",strtotime($data['check_out']));

    $table_data .="
     <tr>
        <td>$i</td>
        
        <td class='text-capitalize'>
        <span class='bg-dark text-light p-1'> Order ID: $data[order_id]</span>
        <br>
        <b>Name: </b>$data[user_name]<br>
        <b>Phone no: </b>$data[phonenum]<br>
        </td>
        
        <td class='text-capitalize'>
        <b>Room : </b>$data[room_name]<br>
        <b>Price: </b>₹$data[price]<br>
        </td>
        <td class='text-capitalize'>
        <b>Check-in: </b>$checkin<br>
        <b>Check-out: </b>$checkout<br>
        <b>Amount: </b>₹$data[trans_amt]<br>
        <b>Date: </b>$date<br>
        </td>

        <td class='text-capitalize '><span class='badge bg-success'>$data[booking_status]</span></td>
        
        </tr>
    
         ";
        $i++;
    }
    echo $table_data;

}
