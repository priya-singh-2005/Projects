<?php 

require('inc/essential.php'); 
require('inc/db_config.php'); 

session_start();
if((isset($_SESSION['adminlogin']) && $_SESSION['adminlogin']== true)){
 redirect('dashboard.php');
    }


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin panel</title>
    <?php require('inc/links.php'); ?>
    <style>
        div.login-form{
            position: absolute;
            top:50%;
            left: 50%;
            transform: translate(-50%,-50%);
            width: 400px;
        }
    </style>
</head>

<body class="bg-dark">

    <div class="login-form text-center rounded bg-white shadow overflow-hidden">
        <form method="POST">
            <h4 class="fs-3 fw-bold bg-dark py-4 text-light border-top border-3">ADMIN LOGIN PANEL</h4>
            <div class="p-3">
                <div class="mb-3">
                    <input type="text" class="form-control shadow none text-center" placeholder="Admin name" name="admin_name" required >
                </div>
                <div class="mb-4">
                    <input type="password" class="form-control shadow none text-center " placeholder="password" name="admin_pass">
                </div>
                <button type="submit" class="btn  custom-bg"  name="login">LOGIN</button>
            </div>
        </form>
    </div>

    <?php 
      if(isset($_POST['login']))
        {
            $frm_data= filteration($_POST);
            // print_r($frm_data);
            $query = " SELECT * FROM `admin_cred` WHERE  `admin_name`=? AND `admin_pass`=?";
            $values=[$frm_data['admin_name'],$frm_data['admin_pass']];
            // $datatype="ss";
            $res = select($query,$values,"ss");
          if($res->num_rows ==1 )
            {
              $row = mysqli_fetch_assoc($res);
             
              $_SESSION['adminlogin']=true;
              $_SESSION['adminId']= $row['sr_no'];
              redirect('dashboard.php');

            }
        else{
          alert('error','login failed - invalid credential!');
        }
        }
    ?>

    <?php require('inc/script.php') ?>

</body>

</html>