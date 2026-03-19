<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <?php require_once('inc/links.php'); ?>
    <title>hotel-facilities</title>

    <style>
        .pop:hover {
            border-top-color: white !important;
            background-color: #232324 !important;
            color: white !important;
            border-bottom: 1px solid white !important;
            transition: all 0.3s;
            letter-spacing: 1px;
            transform: scale(1.03) !important;

        }
    </style>

</head>

<body style="background-color: #383839;">
    <!-- nav -->
    <?php require('inc/header.php'); ?>

    <div class="my-5 px-4">
        <div class="fw-bold h-font text-center text-light fs-3">OUR FACILITIES</div>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3 text-light">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Illo cupiditate in,<br> ratione Lorem ipsum dolor, sit amet consectetur adipisicing.</p>

    </div>

    <div class="container">
        <div class="row">

        <?php

            $res = selectAll('facilities');
            $path = FACILITIES_IMG_PATH;
            while ($row = mysqli_fetch_assoc($res)) {
            echo <<<data
                  <div class="col-lg-4 col-md-6 mb-5 px-4 ">
                      <div class="text-dark bg-light  rounded-5 p-4 shadow border-top border-dark border-4 pop ">
                          <div class="d-flex  align-items-center mb-3 ">
                        <img src="$path$row[icon]" width="40px">
                        <h5 class="m-0 ms-3">$row[name]</h5>
                    </div>
                    <p>
                        $row[description]
                    </p>
                   </div>
               </div>
            data;
            }


        ?>

        </div>
    </div>


    <!-- footer -->
    <?php require('inc/footer.php'); ?>



    <!-- gsap -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js" integrity="sha512-NcZdtrT77bJr4STcmsGAESr06BYGE8woZdSdEgqnpyqac7sugNO+Tr4bGwGF3MsnEkGKhU2KL2xh6Ec+BqsaHA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/ScrollTrigger.min.js" integrity="sha512-P2IDYZfqSwjcSjX0BKeNhwRUH8zRPGlgcWl5n6gBLzdi4Y5/0O4zaXrtO4K9TZK6Hn1BenYpKowuCavNandERg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="script.js"></script>

</body>

</html>