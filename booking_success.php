<?php 
  require('admin/inc/db_config.php');
  require('admin/inc/essential.php');

  if(session_status() == PHP_SESSION_NONE){
  session_start();
  }

  if(!(isset($_SESSION['login']) && $_SESSION['login'] == true)){
      redirect('index.php');
  }

  $order_id = $_GET['order_id'];


  $query = "SELECT bo.*, bd.* FROM `booking_order` bo 
        INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id 
         WHERE bo.order_id = ? AND bo.user_id = ?";
            
  $res = select($query, [$order_id, $_SESSION['uID']], 'si');

  if(mysqli_num_rows($res) == 0){
      redirect('index.php');
  }

  $data = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Success</title>
    <?php require('inc/links.php'); ?>
    <style>
        @media print {
            .no-print { display: none; }
            .print-area { border: none !important; }
        }
    </style>
</head>
<body class="bg-dark">
    

    <div class="container mt-5 mb-5 print-area">
        <div class="row justify-content-center">
            <div class="col-md-8 bg-white p-4 shadow-sm rounded">
                <div class="text-center mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 50px;"></i>
                    <h2 class="fw-bold">Booking Confirmed!</h2>
                    <p class="text-muted">Thank you for choosing our hotel.</p>
                </div>

                <table class="table table-bordered">
                    <tr>
                        <th colspan="2" class="bg-dark text-white text-center">Booking Summary</th>
                    </tr>
                    <tr>
                        <td>Order ID:</td>
                        <td><b><?php echo $data['order_id']; ?></b></td>
                    </tr>
                    <tr>
                        <td>Transaction ID:</td>
                        <td><?php echo $data['trans_id']; ?></td>
                    </tr>
                    <tr>
                        <td>Room Name:</td>
                        <td><?php echo $data['room_name']; ?></td>
                    </tr>
                    <tr>
                        <td>Check-in / Out:</td>
                        <td><?php echo $data['check_in']; ?> to <?php echo $data['check_out']; ?></td>
                    </tr>
                    <tr>
                        <td>Total Amount Paid:</td>
                        <td><b>₹<?php echo $data['total_pay']; ?></b></td>
                    </tr>
                    <tr>
                        <td>Status:</td>
                        <td><span class="badge bg-success">Success</span></td>
                    </tr>
                </table>

                <div class="text-center mt-4 no-print">
                    
                    <a href="index.php" class="btn btn-outline-dark shadow-none">Go to Home</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>