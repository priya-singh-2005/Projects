<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <?php require_once('inc/links.php'); ?>
    <title>hotel-Rooms</title>

</head>

<body style="background-color: #383839;">
    <!-- nav -->
    <?php require('inc/header.php');

      $checkin_default="";
      $checkout_default="";
      $adult_default="";
      $children_default="";
      

     if(isset($_GET['check_availability'])){

        $frm_data = filteration($_GET);
        $checkin_default= $frm_data['checkin'];
        $checkout_default= $frm_data['checkout'];
        $adult_default= $frm_data['adult'];
        $children_default= $frm_data['children'];

     }
    
    
    ?>

    <div class="my-5 px-4">
        <div class="fw-bold h-font text-center text-light fs-3">OUR ROOMS</div>
        <div class="h-line bg-dark"></div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-12 mb-lg-0 mb-4 ps-4">
                <nav class="navbar navbar-expand-lg navbar-light bg-light  rounded shadow">
                    <div class="container-fluid flex-lg-column align-items-stretch">
                        <h4 class="mt-2">FILTER</h4>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#filterDrop" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse flex-column mt-2 align-items-stretch" id="filterDrop">
                            <div class="border bg-light p-3  rounded mb-3">
                                <h5 class="mb-3 d-flex align-items-center justify-content-between" style="font-size:18px;">
                                  <span>CHECK AVAILABILITY</span>
                                  <button class="btn btn-sm text-black d-none" onclick="chk_avail_clear()" id="chk_avail_btn">Reset</button>
                            
                                </h5>
                                <label class="form-label  mb-3 fw-bold">CHECK-IN</label>
                                <input type="date" class="form-control shadow none" id="checkin" value="<?php echo $checkin_default ?>" onchange="chk_avail_filter()">
                                <label class="form-label mt-2 fw-bold">CHECK-OUT</label>
                                <input type="date" class="form-control shadow none" id="checkout" value="<?php echo $checkout_default ?>" onchange="chk_avail_filter()">
                            </div>

                            <!-- facility -->
                            <div class="border bg-light p-3  rounded mb-3">
                                <h5 class="mb-3 d-flex align-items-center justify-content-between" style="font-size:18px;">
                                  <span>Facilities</span>
                                  <button class="btn btn-sm text-black d-none" onclick="facilities_clear()" id="facilities_btn">Reset</button>
                            
                                </h5>
                                <?php 
                                 $facilities_q = selectAll('facilities');
                                 while($row = mysqli_fetch_assoc($facilities_q)){
                                    echo <<<facilities
                                      <div class="mb-2">
                                      <input type="checkbox" onclick="fetch_rooms()" name="facilities" value="$row[id]" class="form-form-check-input shadow none me-1" id="$row[id]">
                                      <label class="form-check-label" for="$row[id]"> $row[name]</label>

                                     </div>


                                    facilities;
                                 }
                                
                                ?>
                                
                    
                            </div>
                            <!-- guests -->
                            <div class="border bg-light p-3  rounded mb-3">
                                
                                <h5 class="mb-3 d-flex align-items-center justify-content-between" style="font-size:18px;">
                                  <span>Guests</span>
                                  <button class="btn btn-sm text-black d-none" onclick="guests_clear()" id="guests_btn">Reset</button>
                            
                                </h5>
                                <div class="d-flex">
                                    <div class="me-3">
                                        <label class="form-label">Adult</label>
                                        <input type="number" min="1" id="adults" value="<?php echo $adult_default ?>" oninput="guests_filter()" class="form-control shadow-none">
                                    </div>
                                    <div class="me-3">
                                        <label class="form-label">Children</label>
                                        <input type="number" min="1" id="children"  value="<?php echo $adult_default ?>"  oninput="guests_filter()" class="form-control shadow-none">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </nav>
            </div>

          <div class="col-lg-9 col-md-12 px-4 " id="rooms-data">
          
              
            </div>

        </div>
    </div>

    <script>
         
         let rooms_data=document.getElementById('rooms-data');
        let checkin=document.getElementById('checkin');
        let checkout=document.getElementById('checkout');
        let chk_avail_btn=document.getElementById('chk_avail_btn');

        let adults=document.getElementById('adults');
        let children=document.getElementById('children');
        let guests_btn=document.getElementById('guests_btn');

        let facilities_btn=document.getElementById('facilities_btn'); 

        function fetch_rooms(){

         let chk_avail = JSON.stringify({
            checkin:checkin.value,
            checkout:checkout.value
         });

         let guests = JSON.stringify({
            adults:adults.value,
            children:children.value
         });

         let facility_list={"facilities":[]};


         let get_facilities= document.querySelectorAll('[name="facilities"]:checked');
         if(get_facilities.length>0){
            get_facilities.forEach((facility)=>{
                facility_list.facilities.push(facility.value);

            });
            facilities_btn.classList.remove('d-none');
         }
         else{
            facilities_btn.classList.add('d-none');

         }
         facility_list = JSON.stringify(facility_list);

            let xhr =new XMLHttpRequest();
            xhr.open("GET","ajax/rooms.php?fetch_rooms&chk_avail="+chk_avail+"&guests="+guests+"&facility_list="+facility_list,true);

            xhr.onprogress = function(){
                rooms_data.innerHTML = `<div class="spinner-border text-white mb-3 mx-auto d-block" id="loader" role="status"><span class="visually-hidden">Loading...</span></div>`;

            }

            xhr.onload = function(){

            rooms_data.innerHTML = this.responseText;
            }
            xhr.send();
            
        } 
        function chk_avail_filter(){
            if(checkin.value != '' && checkout.value != ''){
                fetch_rooms();
                chk_avail_btn.classList.remove('d-none');

            }

        }
        function chk_avail_clear(){
            checkin.value = '';
            checkout.value = '';
            chk_avail_btn.classList.add('d-none');
            fetch_rooms();

        }


        function guests_filter(){
            if(adults.value>0 || children.value>0){
                fetch_rooms();
                guests_btn.classList.remove('d-none');
            }
        }
         function guests_clear(){
            adults.value = '';
            children.value = '';
            guests_btn.classList.add('d-none');
            fetch_rooms();
        }

        function facilities_clear(){
            let get_facilities= document.querySelectorAll('[name="facilities"]:checked');
            get_facilities.forEach((facility)=>{
                facility.checked=false;

            });
            facilities_btn.classList.add('d-none');

            fetch_rooms();
        }

        fetch_rooms();




    </script>


    <!-- footer -->
    <?php require('inc/footer.php'); ?>

    <!-- gsap -->


</body>

</html>