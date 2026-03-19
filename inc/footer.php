 <div class="container-fluid bg-white mt-5 mb-0">
     <div class="row">
         <div class="col-lg-6 p-4 fs-5 text-dark ">
             <h3 class="h-font fw-bold fs-3 mb-2">Hotel</h3>
             <p>
                 Lorem, ipsum dolor sit amet consectetur adipisicing
                 elit. Dolor voluptatem, ipsa eum culpa corporis deserunt!
                 Lorem ipsum dolor sit amet consectetur adipisicing elit. Possimus, ex.
                 Lorem ipsum dolor sit amet consectetur adipisicing elit.
             </p>

         </div>
         <div class="col-lg-6 p-4 ps-5 text-dark">
             <h5 class=" fs-3 text-decoration-underline">Links</h5>
             <a href="index.php" class="d-inline-block mb-2 text-dark fs-3 text-decoration-none">Home</a><br>
             <a href="rooms.php" class="d-inline-block mb-2 text-dark  fs-4 text-decoration-none">Rooms</a><br>

             <a href="facilities.php" class="d-inline-block mb-2 text-dark  fs-4 text-decoration-none">Facilities</a><br>

             <a href="contact.php" class="d-inline-block mb-2 text-dark  fs-4 text-decoration-none">Contact us</a><br>

             <a href="about.php" class="d-inline-block mb-2 text-dark  fs-4 text-decoration-none">About</a><br>

         </div>

     </div>
     <h6 class="text-center bg-dark text-white p-3 m-0">
         <marquee behavior="alternate" direction="right" loop="infinite">Designed and devlope By Priya</marquee>
     </h6>

 </div>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

 <script>
     function alert(type, msg,position='body') {
        let bs_class = (type == 'success') ? 'alert-success' : 'alert-danger';
        let element = document.createElement('div');
        element.innerHTML = `
           <div class="alert ${bs_class} alert-dismissible fade show custom-alert" role="alert">
              <strong class="me-3 ">${msg}</strong>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
           </div>
        `;
        if(position=='body'){
            document.body.append(element); 
        }
        else{
            document.getElementById(position).appendChild(element);
        }
         
        setTimeout(remAlert,4000);

    }

    function remAlert(){
        document.getElementsByClassName('alert')[0].remove();
    }


     function setActive() {
         let navbar = document.getElementById('nav-bar');
         let a_tag = navbar.getElementsByTagName('a');
         for (i = 0; i < a_tags.length; i++) {
             let file = a_tag[i].href.split('/').pop();
             let file_name = file.split('.')[0];

             if (document.location.href.indexOf(file_name) >= 0) {
                 a_tag[i].classList.add('active');
             }
         }
     }


     let register_form = document.getElementById('register-form');
     register_form.addEventListener('submit', (e) => {
         e.preventDefault();

         let data = new FormData();
         data.append('name', register_form.elements['name'].value);
         data.append('email', register_form.elements['email'].value);
         data.append('phonenum', register_form.elements['phonenum'].value);
         
         data.append('address', register_form.elements['address'].value);
         data.append('pincode', register_form.elements['pincode'].value);
         data.append('dob', register_form.elements['dob'].value);
         data.append('pass', register_form.elements['pass'].value);
         data.append('cpass', register_form.elements['cpass'].value);
         data.append('profile', register_form.elements['profile'].files[0]);
         data.append('register', '');


         var myModal = document.getElementById('registerModal');
         var modal = bootstrap.Modal.getInstance(myModal);
         modal.hide();

         let xhr = new XMLHttpRequest();
         xhr.open("POST", "ajax/login_register.php", true);
         

         xhr.onload = function() {
            if(this.responseText == 'pass_mismatch'){
                alert('error','password not match');

            }
            else if(this.responseText == 'email_already'){
                alert('error','Email is already ! ');
            }
            else if(this.responseText == 'phone_already'){
                alert('error','phone number is already ! ');
            }
            else if(this.responseText == 'inv_img'){
                alert('error','Only JPG  , WEBP & PNG  images are allowed ! ');
            }
            else if(this.responseText == 'upd_failed'){
                alert('error',' Image upload failed! ');
            }
            else if(this.responseText == 'ins_failed'){
                alert('error',' Registraion failed! ');
            }
            else{
                alert('success','Registraion seccessful.');
                register_form.reset();

            }

         }
         xhr.send(data);
     });


     let login_form = document.getElementById('login-form');

      login_form.addEventListener('submit', (e) => {
         e.preventDefault();

         let data = new FormData();

         data.append('email_mob', login_form.elements['email_mob'].value);
         data.append('pass', login_form.elements['pass'].value);
         data.append('login', '');


         var myModal = document.getElementById('loginModal');
         var modal = bootstrap.Modal.getInstance(myModal);
         modal.hide();

         let xhr = new XMLHttpRequest();
         xhr.open("POST", "ajax/login_register.php", true);
         

         xhr.onload = function() {
            if(this.responseText == 'inv_email_mobile'){
                alert('error','Invalid email or mobile number');

            }
            else if(this.responseText == 'inv_pass'){
                alert('error','Incorrect Password ! ');
            }
            
            else{
                let fileurl =  window.location.href.split('/').pop().split('?').shift();
                if(fileurl == 'room_details.php'){
                     window.location = window.location.href;
                }
              else{
                window.location = window.location.pathname;

              }
            }

         }

         xhr.send(data);
     });

     function checkLoginToBook(status,room_id){
        if(status == 1){
            window.location.href='confirm_booking.php?id='+room_id;
        }
        else{
            alert('error','please login');
        }

     }

     setActive();
 </script>