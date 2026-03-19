<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<link href="https://fonts.googleapis.com/css2?family=Merienda:wght@300..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
 <link rel="stylesheet" href="css/common.css">

<?php 

 if(session_status() == PHP_SESSION_NONE){
  session_start();
  }
 $hname = "localhost";
   $uname = "root";
 $pass = "";
 $db = "hbwebsite";

 $con = mysqli_connect($hname, $uname, $pass, $db);
 if (!$con) {
    die("cannot connect to data" . mysqli_connect_error());
 }


 function selectt($sql,$values ,$datatypes ){
    $con=$GLOBALS['con'];
    if($stmt= mysqli_prepare($con,$sql)){
     mysqli_stmt_bind_param($stmt,$datatypes,...$values);
     if(mysqli_stmt_execute($stmt)){
        $res=mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $res;
     }
     else
        {
            mysqli_stmt_close($stmt);
            die("query cannot be execute-select");
        }
    }
    else
        {
            die("query cannot be prepare-select");
        }

 }

  $settings_q = "SELECT * FROM `settings` WHERE `sr_no`=?" ;
  $values=[1];
  $settings_r = mysqli_fetch_assoc(selectt($settings_q,$values,'i'));

  if($settings_r['shutdown']){
    echo<<<alertbar
    <div class="bg-danger text-center p-2 fs-1 fw-bold ">Bookings are temporarily closed!</div>
    alertbar;
  }
 
?>