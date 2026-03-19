<?php
require('../inc/db_config.php');
require('../inc/essential.php');
adminLogin();



if (isset($_POST['get_users'])) {

    $res = selectAll('user_cred');
    $i = 1;
    $path=USERS_IMG_PATH;

    $data = "";
    while ($row = mysqli_fetch_assoc($res)) {
       
    $date= date("d-m-y",strtotime($row['datentime']));

     $data .= "
        <tr>
        <td>$i</td>
        <td><img src='$path$row[profile]' width='60px'>
        <br>
        $row[name]</td>
        <td>$row[email]</td>
        <td>$row[phonenum]</td>
        <td>$row[address] | $row[pincode]</td>
        <td>$row[dob]</td>
        <td>$date</td>
        </tr>
         
     ";
        $i++;
    }
    echo $data;
}


if (isset($_POST['search_user'])) {
    
    $frm_data=filteration($_POST);
    $query="SELECT * FROM `user_cred`  WHERE `name` LIKE ? ";

    $res = select($query,["%$frm_data[name]%"],'s');
    $i = 1;
    $path=USERS_IMG_PATH;

    $data = "";
    while ($row = mysqli_fetch_assoc($res)) {
       
    $date= date("d-m-y",strtotime($row['datentime']));

     $data .= "
        <tr>
        <td>$i</td>
        <td><img src='$path$row[profile]' width='60px'>
        <br>
        $row[name]</td>
        <td>$row[email]</td>
        <td>$row[phonenum]</td>
        <td>$row[address] | $row[pincode]</td>
        <td>$row[dob]</td>
        <td>$date</td>
        </tr>
         
     ";
        $i++;
    }
    echo $data;
}

?>