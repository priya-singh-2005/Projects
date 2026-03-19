<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hotel-Rooms Details</title>
    <?php require('inc/links.php'); ?>

</head>

<body style="background-color: #383839;">
    <!-- nav -->
    <?php require('inc/header.php'); ?>

    <?php
    if (!isset($_GET['id'])) {
        redirect('rooms.php');
    }

    $data = filteration($_GET);
    $room_res = select("SELECT * FROM `rooms` WHERE `id`=? AND `status`=? AND `removed`=?", [$data['id'], 1, 0], 'iii');

    if (mysqli_num_rows($room_res) == 0) {
        redirect('rooms.php');
    }

    $room_data = mysqli_fetch_assoc($room_res);



    ?>



    <div class="container">
        <div class="row">
            <div class="col-12 my-5 px-4">
                <div class="fw-bold  text-light fs-3"><?php echo $room_data['name'] ?></div>
                <div style="font-size: 14px;">
                    <a href="index.php" class="text-light">HOME</a>
                    <span class="text-light"> > </span>
                    <a href="rooms.php" class="text-light">ROOM</a>

                </div>

            </div>

            <div class="col-lg-7 col-md-12 px-4 ">
                <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php
                        $room_img = ROOMS_IMG_PATH . "thumbnail.jpg";
                        $img_q = mysqli_query($con, "SELECT * FROM `room_images` WHERE `room_id`='$room_data[id]'");

                        if (mysqli_num_rows($img_q) > 0) {
                            $active_class = 'active';

                            while ($img_res = mysqli_fetch_assoc($img_q)) {
                                echo "<div class='carousel-item $active_class'>
                                 <img src='" . ROOMS_IMG_PATH . $img_res['image'] . "'class='d-block w-100' >
                                  </div>";
                                $active_class = '';
                            };
                        } else {
                            echo "<div class='carousel-item active'>
                              <img src='$room_img' class='d-block w-100' >
                             </div>";
                        }
                        ?>

                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>

            </div>

            <div class="col-lg-5 col-md-12 px-4 ">
                <div class="card mb-4 border-0 shadow-sm rounded-3">
                    <div class="card-body">
                        <?php
                        echo <<<price
                         <h4 >₹$room_data[price] per night</h4>
                         price;

                        echo <<<rating
                            <div class="rating">
                           <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          </div>
    
                         rating;


                        $fea_q =  mysqli_query($con, "SELECT f.name FROM `feature` f INNER JOIN `room_features` rfea ON f.id = rfea.features_id WHERE rfea.room_id='$room_data[id]'");

                        $features_data = "";
                        while ($fea_row = mysqli_fetch_assoc($fea_q)) {
                            $features_data .= "<span class='badge bg-light me-1 mb-1 rounded-pill text-dark mb-3 text-wrap'>$fea_row[name]</span>";
                        }
                        echo <<<features

                          <div class="features mb-3 ">
                                <h6 class="mb-1">Features</h6>
                               $features_data
                            </div>
                        features;

                        $fac_q =  mysqli_query($con, "SELECT f.name FROM `facilities` f INNER JOIN `room_facilities` rfac ON f.id = rfac.facilities_id WHERE rfac.room_id='$room_data[id]'");

                        $facilities_data = "";
                        while ($fac_row = mysqli_fetch_assoc($fac_q)) {
                            $facilities_data .= "<span class='badge bg-light  rounded-pill text-dark mb-3 text-wrap'>$fac_row[name]</span>";
                        }

                        echo <<<facilities
                            <div class="facilities mb-3 ">
                                <h6 class="mb-1">facilities</h6>
                               $facilities_data
                            </div>
                        facilities;


                        echo <<<guest
                         <div class="guests">
                                <h6 class="mb-1">Guests</h6>
                                <span class="badge bg-light  rounded-pill text-dark mb-3 text-wrap">$room_data[adult] Adult</span>
                                <span class="badge bg-light  rounded-pill text-dark mb-3 text-wrap">$room_data[children]  children</span>

                            </div>

                        guest;


                        echo <<<area
                        <div class=" mb-3 ">
                                <h6 class="mb-1">Area</h6>
                               $room_data[area] sq. ft.
                            </div>

                        area;


                        
                    if(!$settings_r['shutdown']){
                        $login=0;
                        if(isset($_SESSION['login']) && $_SESSION['login']==true){
                            $login=1;
                        }
                        echo <<<book
                          <button onclick='checkLoginToBook($login,$room_data[id])' class="btn  custom-bg shadow-none mb-2 w-100">Book Now</button>

                        book;
                    }
                        


                        ?>
                    </div>
                </div>

            </div>


            <div class=" col-12 px-4 mt-5  ">
                <div class=" mb-5 ">
                    <h5 class="text-light">Description</h5>
                    <p class="text-light">
                        <?php echo $room_data['description'] ?>
                    </p>

                </div>

                <div>
                    <h5 class="text-light mb-3 fw-bold">Review & Ratings</h5>
                     <div class="profile d-flex align-items-center mb-2">
                        <img src="images/facilities/svg1.svg" width="30px" alt="">
                        <h6 class="m-0 ms-3 text-light">Random user1</h6>
                    </div>
                    <p class="text-light ">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Saepe, perferendis vero? Iure similique dolor deleniti nobis quaerat tempora eligendi expedita!</p>
                    <div class="rating ">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- footer -->
    <?php require('inc/footer.php'); ?>




</body>

</html>