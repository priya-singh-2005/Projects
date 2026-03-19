<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php require_once('inc/links.php'); ?>
    <title>hotel-home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />

    <style>
        .btn-custom {
            background-color: rgb(74, 73, 73);
            color: #fcf4f4;
        }

        .btn-custom:hover {
            background-color: rgb(250, 236, 236);
            color: #0e0e0e;
            font-size: 15px;
            transition: all ease 0.3s;
        }

        .availability-form {
            background-color: #383839;
            margin-top: -70px;
            z-index: 2;
            position: relative;
        }



        @media screen and (max-width: 575px) {
            .availability-form {
                background-color: #383839;
                margin-top: 0px;
                padding: 0 35px;

            }
        }

        nav {
            opacity: 0;
        }

        #loader {
            height: 100vh;
            width: 100%;
            background-color: #000000;
            position: fixed;
            z-index: 999;
            top: 0;
            transition: all ease 1s;
            display: flex;
            justify-content: center;
            align-items: center;
            pointer-events: none;
            visibility: visible;
            animation: full 6s ease-in 3s forwards;
        }

        @keyframes full {
            0% {
                opacity: 1;
                pointer-events: all;
            }

            99% {
                opacity: 0;
                pointer-events: all;
            }

            100% {
                opacity: 0;
                pointer-events: none;
                visibility: hidden;

            }
        }

        #loader h1 {
            font-size: 6vw;
            color: transparent;
            background: linear-gradient(to right,rgb(220, 211, 197), rgba(61, 90, 83, 0.98));
            background-clip: text;
            text-shadow: 9px 8px 2px white;
            -webkit-background-clip: text;
            position: absolute;
            text-decoration:underline;
            text-transform: uppercase;
            /* font-style: italic; */
            font-weight: bolder;
            font-family: 'Merienda', cursive;
            opacity: 0;
            animation: load 1s linear 1s;
        }

        #loader h1:nth-child(2) {
            animation-delay: 2s;
        }

        #loader h1:nth-child(3) {
            animation-delay: 3s;
        }

        @keyframes load {
            0% {
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                opacity: 0;

            }
        }
    </style>
</head>

<body style="background-color: #383839;">

    <div id="loader">

        <h1>welcome</h1>
        <h1>to</h1>
        <h1>hotel</h1>

    </div>



    <!-- nav -->
    <?php require('inc/header.php'); ?>

    <!-- carousel -->

    <div class="container-fluid px-lg-4 mt-4">

        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                <?php
                $res = selectAll('carousel');
                while ($row = mysqli_fetch_assoc($res)) {
                    $path = CAROUSEL_IMG_PATH;
                    echo <<<data
                       
                        <div class="swiper-slide"><img src="$path$row[image]" alt="" class="w-100 d-block"></div>
                    data;
                }

                ?>
            </div>
        </div>
    </div>

    <!-- check avaliblity -->
    <div class="book container  availability-form">
        <div class="row">
            <div class="col-lg-12 text-light shadow p-4 rounded">
                <h5 class="mb-4">Check Book Availability</h5>
                <form action="rooms.php">
                    <div class="row align-items-end">
                        <div class="col-lg-3 mb-3">
                            <label class="form-label" style="font-weight:500;">Check-IN</label>
                            <input type="date" class="form-control shadow none" name="checkin" required>
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label" style="font-weight:500;">Check-OUT</label>
                            <input type="date" class="form-control shadow none" name="checkout" required>
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label" style="font-weight:500;">Adult</label>
                            <select class="form-select shadow none" name="adult">
                                <?php
                                $guests_q = mysqli_query($con, "SELECT MAX(adult) AS `max_adult` , MAX(children) AS `max_children` FROM `rooms`
                                  WHERE `status`='1'  AND `removed`='0'");
                                $guests_res = mysqli_fetch_assoc($guests_q);

                                for ($i = 1; $i <= $guests_res['max_adult']; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }

                                ?>

                            </select>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="form-label" style="font-weight:500;">Children</label>
                            <select class="form-select shadow none" name="children">
                                <?php
                                for ($i = 1; $i <= $guests_res['max_children']; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }


                                ?>
                            </select>
                        </div>
                        <input type="hidden" name="check_availability">
                        <div class="col-lg-1 mt-2 mb-lg-3">
                            <button type="submit" class="btn shadow-none custom-bg ">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <br>
    <!-- our room -->
    <hr style="color:white;">
    <h1 class="mt-4 pt-4 text-center mb-4 fw-bold h-font text-white  text-uppercase">Our Rooms</h1>
    <section class="section1 ">
        <div class="room container">
            <div class="rooms row">
                <?php

                $room_res = select("SELECT * FROM `rooms` WHERE `status`=? AND `removed`=? ORDER BY `id` DESC LIMIT 3", [1, 0], 'ii');
                while ($room_data = mysqli_fetch_assoc($room_res)) {

                    //  get features of room
                    $fea_q =  mysqli_query($con, "SELECT f.name FROM `feature` f INNER JOIN `room_features` rfea ON f.id = rfea.features_id WHERE rfea.room_id='$room_data[id]'");

                    $features_data = "";
                    while ($fea_row = mysqli_fetch_assoc($fea_q)) {
                        $features_data .= "<span class='badge bg-light  rounded-pill text-dark mb-3 text-wrap'>$fea_row[name]</span>";
                    }


                    // get facilities of room
                    $fac_q =  mysqli_query($con, "SELECT f.name FROM `facilities` f INNER JOIN `room_facilities` rfac ON f.id = rfac.facilities_id WHERE rfac.room_id='$room_data[id]'");

                    $facilities_data = "";
                    while ($fac_row = mysqli_fetch_assoc($fac_q)) {
                        $facilities_data .= "<span class='badge bg-light  rounded-pill text-dark mb-3 text-wrap'>$fac_row[name]</span>";
                    }

                    // get thumb nail
                    $room_thumb = ROOMS_IMG_PATH . "thumbnail.jpg";
                    $thumb_q = mysqli_query($con, "SELECT * FROM `room_images` WHERE `room_id`='$room_data[id]' AND `thumb`='1' ");

                    if (mysqli_num_rows($thumb_q) > 0) {
                        $thumb_res = mysqli_fetch_assoc($thumb_q);
                        $room_thumb = ROOMS_IMG_PATH . $thumb_res['image'];
                    }

                    $book_btn = "";
                    if (!$settings_r['shutdown']) {
                        $login = 0;
                        if (isset($_SESSION['login']) && $_SESSION['login'] == true) {
                            $login = 1;
                        }
                        $book_btn = "<button onclick='checkLoginToBook($login,$room_data[id])' class='btn btn-sm custom-bg '>Book Now</button>";
                    }
                    // printroom card

                    echo <<<data

                     <div class="room2 col-lg-4 col-md-6  my-3">
                     <div class="card border-0 " style="max-width: 350px; margin:auto; --bs-box-shadow-color: rgba(25, 24, 24, 0.89); box-shadow: 0 .9rem 1rem var(--bs-box-shadow-color) !important;">
                        <img src="$room_thumb" class="card-img-top">
                        <div class="card-body text-black ">
                            <h5>$room_data[name]</h5>
                            <h6 class="mb-4">₹$room_data[price] per night</h6>
                            <div class="features mb-2">
                                <h6 class="mb-1">Features</h6>
                                $features_data
                            </div>
                            <div class="facilities mb-2">
                                <h6 class="mb-1">Facilities</h6>
                               $facilities_data
                            </div>
                            <div class="guests mb-2">
                                <h6 class="mb-1">Guests</h6>
                                <span class="badge bg-light  rounded-pill text-dark mb-3 text-wrap">$room_data[adult] Adult</span>
                                <span class="badge bg-light  rounded-pill text-dark mb-3 text-wrap">$room_data[children] children</span>

                            </div>
                            <div class="rating mb-2">
                                <h6 class="mb-1">Rating</h6>
                                <span class="badge rounded-pill">
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <i class="bi bi-star-fill text-warning"></i>
                                </span>
                            </div>
                            <div class="d-flex justify-content-evenly mb-2">
                                $book_btn
                                <a href="room_details.php?id=$room_data[id]" class="btn btn-sm btn-outline-dark">More Details</a>

                            </div>
                               </div>
                             </div>
                            </div>

                    data;
                }
                ?>

                <div class="col-lg-12 text-center text-white mt-5">
                    <a href="rooms.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold  text-light shadow-none">More rooms >>>></a>
                </div>
            </div>
        </div>
    </section>

    <!-- our Facilities -->
    <h1 class="mt-5 pt-4 text-center mb-4 fw-bold h-font text-white text-uppercase">Our Facilities</h1>
    <section class="section2">
        <div class="fac container ">
            <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
                <?php

                $res = mysqli_query($con, "SELECT * FROM `facilities` ORDER BY `id` DESC LIMIT 5");
                $path = FACILITIES_IMG_PATH;
                while ($row = mysqli_fetch_assoc($res)) {
                    echo <<<data
               <div class="fac_card col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
                <img src="$path$row[icon]" alt="" width="60px">
                <h5 class="mt-3">$row[name]</h5>

                </div>
                  
            data;
                }


                ?>


                <div class="col-lg-12 text-center mt-5">
                    <a href="facilities.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold  text-light shadow-none">More Facilities >>>></a>
                </div>

            </div>
        </div>
    </section>


    <!-- Testimonials -->
    <h1 class="mt-5 pt-4 text-center mb-4 fw-bold h-font text-white text-uppercase">Testimonials</h1>

    <div class="container">
        <div class="swiper swiper-test">
            <div class="swiper-wrapper">

                <div class="swiper-slide p-4 bg-light">
                    <div class="profile d-flex align-items-center mb-3">
                        <img src="images/facilities/svg1.svg" width="30px" alt="">
                        <h6 class="m-0 ms-3">Random user1</h6>
                    </div>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Saepe, perferendis vero? Iure similique dolor deleniti nobis quaerat tempora eligendi expedita!</p>
                    <div class="rating">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                </div>
                <div class="swiper-slide p-4 bg-light">
                    <div class="profile d-flex align-items-center mb-3">
                        <img src="images/facilities/svg1.svg" width="30px" alt="">
                        <h6 class="m-0 ms-3">Random user1</h6>
                    </div>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Saepe, perferendis vero? Iure similique dolor deleniti nobis quaerat tempora eligendi expedita!</p>
                    <div class="rating">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                </div>
                <div class="swiper-slide p-4 bg-light">
                    <div class="profile d-flex align-items-center mb-3">
                        <img src="images/facilities/svg1.svg" width="30px" alt="">
                        <h6 class="m-0 ms-3">Random user1</h6>
                    </div>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Saepe, perferendis vero? Iure similique dolor deleniti nobis quaerat tempora eligendi expedita!</p>
                    <div class="rating">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="col-lg-12 text-center mt-5">
            <a href="about.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold  text-light shadow-none">Know more>>></a>
        </div>

    </div>


    <!-- Reach us -->


    <h1 class="mt-5 pt-4 text-center mb-4 fw-bold h-font text-white text-uppercase">Reach us</h1>
    <div class="reach container">
        <div class="row">
            <div class="map col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-dark rounded">
                <iframe class="w-100 rounded" src="<?php echo $contact_r['iframe'] ?>" height="320px" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="content col-lg-4 col-md-4">
                <div class="bg-white p-4 rounded mb-4">
                    <h5>Call Us</h5>
                    <a href="tel : +<?php echo $contact_r['pn1'] ?>" class="d-inline-block mb-2 text-text-decoration-none text-dark">
                        <i class="bi bi-telephone-fill"></i>+<?php echo $contact_r['pn1'] ?></a>
                    <br>
                    <?php
                    if ($contact_r['pn2'] != '') {
                        echo <<<data
                         <a href="tel : +$contact_r[pn2]" class="d-inline-block mb-2 text-text-decoration-none text-dark">
                         <i class="bi bi-telephone-fill"></i>+$contact_r[pn2]</a>
                         data;
                    }


                    ?>

                </div>
                <div class="bg-white p-4 rounded mb-4">
                    <h5>Follow Us</h5>

                    <?php
                    if ($contact_r['tw'] != '') {
                        echo <<<data
                        <a href="$contact_r[tw]" class="d-inline-block mb-3 ">
                          <span class="badge bg-light text-dark fs-6 p-2"><i class="bi bi-twitter me-1"></i>Twitter</span>
                        </a>
                        <br>
                        data;
                    }

                    ?>


                    <a href="<?php echo $contact_r['fb'] ?>" class="d-inline-block mb-3 ">
                        <span class="badge bg-light text-dark fs-6 p-2"><i class="bi bi-facebook me-1"></i>Facebook</span>
                    </a>
                    <br>
                    <a href="<?php echo $contact_r['insta'] ?>" class="d-inline-block ">
                        <span class="badge bg-light text-dark fs-6 p-2"><i class="bi bi-instagram me-1"></i>Instagram</span>
                    </a>

                </div>
            </div>
        </div>
    </div>


    <!-- footer -->
    <?php require('inc/footer.php'); ?>



    <!-- gsap -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js" integrity="sha512-NcZdtrT77bJr4STcmsGAESr06BYGE8woZdSdEgqnpyqac7sugNO+Tr4bGwGF3MsnEkGKhU2KL2xh6Ec+BqsaHA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/ScrollTrigger.min.js" integrity="sha512-P2IDYZfqSwjcSjX0BKeNhwRUH8zRPGlgcWl5n6gBLzdi4Y5/0O4zaXrtO4K9TZK6Hn1BenYpKowuCavNandERg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="script.js"></script>

    <!--swiper js -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            spaceBetween: 30,
            centeredSlides: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },

        });
        var swiper = new Swiper(".swiper-test", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            slidesPerView: "3",
            // loop:true,
            coverflowEffect: {
                rotate: 50,
                stretch: 0,
                depth: 100,
                modifier: 1,
                slideShadows: true,

            },
            pagination: {
                el: ".swiper-pagination",
            },

            breakpoints: {
                320: {
                    slidesPerView: 1,
                },
                640: {
                    slidesPerView: 1,
                },
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
            }
        });
    </script>

</body>

</html>