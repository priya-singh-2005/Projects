<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking</title>
    <?php require('inc/links.php'); ?>

</head>

<body style="background-color: #535354;">

    <!-- nav -->
    <?php require('inc/header.php');
    if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        redirect('index.php');
    }
    ?>



    <div class="container">
        <div class="row">
            <div class="col-12 my-5 px-4">
                <div class="fw-bold  text-light fs-3"> Booking</div>
                <div style="font-size: 14px;">
                    <a href="index.php" class="text-light">HOME</a>
                    <span class="text-light"> > </span>
                    <a href="#" class="text-light">BOOKINGS</a>

                </div>

            </div>

            <?php

            $query = "SELECT bo.*, bd.* FROM `booking_order` bo 
        INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id 
        WHERE ((bo.booking_status='failed') OR (bo.booking_status='booked'))
        AND (bo.user_id=?) 
        ORDER BY bo.booking_id DESC  ";

            $result = select($query, [$_SESSION['uID']], 'i');
            while ($data = mysqli_fetch_assoc($result)) {

                $date = date("d-m-y", strtotime($data['datentime']));
                $checkin = date("d-m-y", strtotime($data['check_in']));
                $checkout = date("d-m-y", strtotime($data['check_out']));

                $status_bg = "";
                $btn = "";

                if ($data['booking_status'] == 'booked') {

                    $status_bg = "bg-success";
                    $btn = "<button type='button' class='btn btn-dark btn-sm shadow-none'>Rate & Review</button>";
                } 
                else if ($data['booking_status'] == 'failed') {
                    $status_bg = "bg-danger";
                } 
                else {
                    $status_bg = "bg-warning";
                    $btn = "<a href='generate_pdf.php&gen_pdf&id=$data[booking_id]' class='btn btn-dark btn-sm shadow-none '>Download pdf</a>";
                }


                echo<<<bookings
                  <div class='col-md-4 px-4 mb-4'>
                    <div class='bg-white p-3 rounded shadow-sm'>
                    <h5 class="fw-bold" >$data[room_name]</h5>
                    <p>₹$data[price] per night</p>
                    <p>
                    <b>Check-in: </b>$checkin<br>
                    <b>Check-out: </b>$checkout<br>
                    </p>
                    <p>
                    <b>Amount: </b>₹$data[price]<br>
                    <b> Order ID: </b>$data[order_id]<br>
                    <b>Date: $date</b>
                    </p>
                    <p>
                    
                    <span class='badge $status_bg p-2'>$data[booking_status]</span>
                    </p>
                    $btn
                
                    </div>

                  </div>

                bookings;
            }


            ?>





        </div>
    </div>


    <!-- footer -->
    <?php require('inc/footer.php'); ?>



</body>

</html>