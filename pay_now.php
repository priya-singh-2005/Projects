<?php 
  require('admin/inc/db_config.php');
  require('admin/inc/essential.php');
  session_start();
//   print_r($_SESSION);
//   die();

  // 1. Check Login
  if(!(isset($_SESSION['login']) && $_SESSION['login'] == true)){
      redirect('index.php');
  }

  // 2. Data Insertion Logic
  if(isset($_POST['pay_now']))
  {
    // Generate IDs
    $order_id = "ORD_".rand(1000,9999).$_SESSION['uID'];
    $trans_id = "TXN_".rand(10000,99999);

    $checkin = $_GET['checkin'];
    $checkout=$_GET['checkout'];

    // Database Queries
    $q1 = "INSERT INTO booking_order (user_id, room_id, check_in, check_out, order_id, trans_id, trans_amt, trans_status, trans_resp_msg, booking_status) VALUES (?,?,?,?,?,?,?,?,?,?)";
    
    // Values directly from Session (No filteration needed for session data)
    $v1 = [
        $_SESSION['uID'], 
        $_SESSION['room']['id'], 
       $checkin,
       $checkout,
        $order_id, 
        $trans_id, 
        $_SESSION['room']['payment'], 
        'TXN_SUCCESS', 
        'Confirmed', 
        'booked'
    ];

    $res1 = insert($q1, $v1, 'iissssisss');

    if($res1) {
        $booking_id = mysqli_insert_id($con);
        
        $q2 = "INSERT INTO booking_details (booking_id, room_name, price, total_pay, user_name, phonenum, address) VALUES (?,?,?,?,?,?,?)";
        
        $v2 = [
            $booking_id, 
            $_SESSION['room']['name'], 
            $_SESSION['room']['price'], 
            $_SESSION['room']['payment'], 
            $_SESSION['uName'], 
            $_SESSION['uphone'], 
            $_SESSION['uAddress']
        ];
        
        insert($q2, $v2, 'issssss');

        // Sabse aakhri mein redirect karein jab data save ho jaye
        echo "<script>alert('Booking Successful!'); window.location.href='booking_success.php?order_id=$order_id';</script>";
    } else {
        echo "<script>alert('Error: Data not saved!');</script>";
    }
  }
?>


<form method="POST"> 
    <div id="payment_box" style="text-align:center; padding:50px;">
        <h2>Secure Payment Gateway</h2>
        <p>Total amount: <b>₹<?php echo $_SESSION['room']['payment']; ?></b></p>
        <input type="text" name="card_no" placeholder="Card Number" required style="padding:10px; width:300px;"><br><br>
        
        <button type="submit" name="pay_now" id="final_pay" style="padding:10px 20px; background:green; color:white;">
            Confirm Payment
        </button>
    </div>
</form>