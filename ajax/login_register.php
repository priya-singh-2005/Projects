
<?php
require('../admin/inc/db_config.php');
require('../admin/inc/essential.php');

if (isset($_POST['register'])) {
    $data  = filteration($_POST);
 //    match password  and cfn pass

    if ($data['pass'] != $data['cpass']) {
        echo 'pass_mismatch';
        exit;
    }
    // // user exits or not
       $u_exist = select("SELECT * FROM `user_cred` WHERE `email` =? OR `phonenum` =? 
       LIMIT 1",[$data['email'], $data['phonenum']],"ss");

       if(mysqli_num_rows($u_exist)!= 0){
        $u_exist_fetch =  mysqli_fetch_assoc($u_exist);
        echo($u_exist_fetch['email']== $data['email']) ? 'email_already' : 'phone_already';
        exit;
       }
    // //    upload_image to server
    $img = uploadUserImage($_FILES['profile']);
    if($img == 'inv_img'){
        echo 'inv_img';
        exit;
    }
    else if($img == 'upd_failed') {
        echo 'upd_failed';
        exit;
    }

    $enc_pass= password_hash($data['pass'],PASSWORD_BCRYPT);
    $query = "INSERT INTO `user_cred` (`name`, `email`, `address`, `phonenum`, `pincode`, `dob`, `profile`, `password`)
     VALUES (?,?,?,?,?,?,?,?)";

    $values = [$data['name'],$data['email'],$data['address'],$data['phonenum'],$data['pincode'],$data['dob'],$img,$enc_pass];

    if(insert($query,$values,'ssssssss')){
        echo 1;

    }
    else{
        echo 'ins_failed';
    }

}


if (isset($_POST['login']))
{
   $data  = filteration($_POST);
  
    $u_exist = select("SELECT * FROM `user_cred` WHERE `email` =? OR `phonenum` =?
     LIMIT 1",[$data['email_mob'], $data['email_mob']],"ss");

    if(mysqli_num_rows($u_exist) == 0){
       echo 'inv_email_mobile';
    }
    else{
        $u_fetch =  mysqli_fetch_assoc($u_exist);
        if(!password_verify($data['pass'],$u_fetch['password'])){
            echo 'inv_pass';
        }
        else{
            session_start();
            $_SESSION['login']=true;
            $_SESSION['uID'] = $u_fetch['id'];
            $_SESSION['uName'] = $u_fetch['name'];
            $_SESSION['upic'] = $u_fetch['profile'];
            $_SESSION['uphone'] = $u_fetch['phonenum'];
            $_SESSION['uAddress']=$u_fetch['address'];
            echo 1;
        }
    }   
}
?>