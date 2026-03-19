<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <?php require_once('inc/links.php'); ?>
     <title>hotel-Contact</title>


</head>

<body style="background-color: #383839;">
    <!-- nav -->
    <?php require('inc/header.php'); ?>

    <div class="my-5 px-4">
        <div class="fw-bold h-font text-center text-light fs-3">CONTACT US</div>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3 text-light">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Illo cupiditate in,<br> ratione Lorem ipsum dolor, sit amet consectetur adipisicing.</p>

    </div>


    

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 mb-5 px-4 ">
                <div class="text-dark bg-light  rounded-5 p-4  ">
                    <iframe class="w-100 rounded mb-4" src="<?php echo $contact_r['iframe'] ?>" height="320px" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <h4>Address</h4>
                    <a href="<?php echo $contact_r['gmap'] ?>" target="_blank" class="d-inline-block  text-decoration-none text-dark mb-2"> <?php echo $contact_r['address'] ?></a>

                    <h5 class="mt-4">Call Us</h5>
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
                    

                    <h5 class="mt-4">Email</h5>
                    <a href="mailto: <?php echo $contact_r['email'] ?>" class="d-inline-block mb-2 text-decoration-none text-dark"><i class="bi bi-envelope-fill"></i> <?php echo $contact_r['email'] ?></a>

                    <h5 class="mt-4">Follow Us</h5>
                    <?php
                    if ($contact_r['tw'] != '') {
                        echo <<<data
                        <a href="$contact_r[tw]" class="d-inline-block me-2 text-dark fs-5 ">
                        <i class="bi bi-twitter m-1"></i></a>
                        
                        data;
                    }

                    ?>
                    <a href="<?php echo $contact_r['fb'] ?>" class="d-inline-block me-2 text-dark fs-5 ">
                        <i class="bi bi-facebook m-1"></i></a>

                    <a href="<?php echo $contact_r['insta'] ?>" class="d-inline-block me-2 text-dark fs-5 ">
                        <i class="bi bi-instagram m-1"></i></a>

                    
                </div>
            </div>

            <div class="col-lg-6 col-md-6 px-4 ">
                <div class="text-dark bg-light  rounded-5 p-4 ">
                    <form method="POST">
                        <h5>Send a Message</h5>
                        <div class="mt-3">
                            <label class="form-label fw-bold">Name</label>
                            <input name="name" required type="text" class="form-control shadow none">
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-bold">Email</label>
                            <input  name="email" required type="email" class="form-control shadow none">
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-bold">Subject</label>
                            <input name="subject" required type="text" class="form-control shadow none">
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-bold">Message</label>
                            <textarea name="message" required class="form-control shadow-none" rows="5" style="resize:none;"></textarea>
                        </div>
                        <button type="submit" name="send" class="btn  shadow mt-3 custom-bg">SEND </button>

                    </form>
                </div>
            </div>
            
        </div>
    </div>


    <?php 
    if(isset($_POST['send'])){
       $frm_data= filteration($_POST);
       $q = "INSERT INTO `user_queries`(`name`, `email`, `subject`, `message`) VALUES (?,?,?,?)";
       $values=[$frm_data['name'],$frm_data['email'],$frm_data['subject'],$frm_data['message']];
       $res = insert($q,$values,'ssss');
       if($res == 1){
        alert('success','Mail sent');
       }else{
        alert('eror','server down ! try again');
        
       }

       

    }
    
    
    ?>

    <!-- footer -->
    <?php require('inc/footer.php'); ?>



    <!-- gsap -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js" integrity="sha512-NcZdtrT77bJr4STcmsGAESr06BYGE8woZdSdEgqnpyqac7sugNO+Tr4bGwGF3MsnEkGKhU2KL2xh6Ec+BqsaHA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/ScrollTrigger.min.js" integrity="sha512-P2IDYZfqSwjcSjX0BKeNhwRUH8zRPGlgcWl5n6gBLzdi4Y5/0O4zaXrtO4K9TZK6Hn1BenYpKowuCavNandERg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="script.js"></script>

</body>

</html>