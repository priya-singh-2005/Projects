<?php
require('inc/essential.php');
require('inc/db_config.php');
adminLogin();


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms</title>
    <?php require('inc/links.php'); ?>
    <style>
        h3 {
            font-weight: bolder;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }
        
    </style>

</head>

<body>
    <?php require('inc/header.php'); ?>
    <div class="container-fluid" id="main-">
        <div class="row">
            <div class="col-lg-10 p-4 ms-auto overflow-hidden">
                <h3 class="mb-4">Rooms</h3>


                <div class="card border-0 shadow mb-5">
                    <div class="card-body">

                        <div class="text-end mb-4">

                            <button type="button" class="btn btn-dark shadow-none btn-sm " data-bs-toggle="modal" data-bs-target="#ad-room">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>

                        <!-- feature table -->

                        <div class="table-responsive-lg" style="height:450px; overflow-y: scroll;">

                            <table class="table">
                                <thead>
                                    <tr class="bg-dark text-light fs-5">
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Area</th>
                                        <th scope="col">Guests</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="room-data">

                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!--  add room modal  -->

    <div class="modal fade" id="ad-room" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="add_room_form" autocomplete="off">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Room</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Area</label>
                                <input type="number" name="area" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" name="price" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Adult(Max.)</label>
                                <input type="number" name="adult" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Children(Max.)</label>
                                <input type="number" name="childrens" class="form-control shadow none" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Features</label>
                                <div class="row">
                                    <?php
                                    $res = selectAll('feature');
                                    while ($opt = mysqli_fetch_assoc($res)) {
                                        echo "
                                             <div class='col-12 mb-1 '>
                                             <label>
                                              <input type='checkbox' name='features' id='featureValue' value='$opt[id]' class='form-check-input shadow-none'>
                                               $opt[name]
                                              </label>
                                              </div>
                                            ";
                                    }

                                    ?>
                                </div>

                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Facilities</label>
                                <div class="row">
                                    <?php
                                    $res = selectAll('facilities');
                                    while ($opt = mysqli_fetch_assoc($res)) {
                                        echo "
                                             <div class='col-12 mb-1 '>
                                             <label>
                                              <input type='checkbox' name='facilities' value='$opt[id]' class='form-check-input shadow-none'>
                                               $opt[name]
                                              </label>
                                              </div>
                                            ";
                                    }

                                    ?>
                                </div>

                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="desc" rows="4" class="form-control shadow-none" required></textarea>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn text-secondary shadow-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn  custom-bg text-White">submit</button>
                    </div>
                </div>
            </form>

        </div>
    </div>


    <!--  edit room modal  -->

    <div class="modal fade" id="edit-room" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="edit_room_form" autocomplete="off">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Room</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Area</label>
                                <input type="number" name="area" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" name="price" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Adult(Max.)</label>
                                <input type="number" name="adult" class="form-control shadow none" required>

                            </div>
                            <div class=" col-md-6 mb-3">
                                <label class="form-label">Children(Max.)</label>
                                <input type="number" name="childrens" class="form-control shadow none" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Features</label>
                                <div class="row">
                                    <?php
                                    $res = selectAll('feature');
                                    while ($opt = mysqli_fetch_assoc($res)) {
                                        echo "
                                             <div class='col-12 mb-1 '>
                                             <label>
                                              <input type='checkbox' name='features' id='featureValue' value='$opt[id]' class='form-check-input shadow-none'>
                                               $opt[name]
                                              </label>
                                              </div>
                                            ";
                                    }

                                    ?>
                                </div>

                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Facilities</label>
                                <div class="row">
                                    <?php
                                    $res = selectAll('facilities');
                                    while ($opt = mysqli_fetch_assoc($res)) {
                                        echo "
                                             <div class='col-12 mb-1 '>
                                             <label>
                                              <input type='checkbox' name='facilities' value='$opt[id]' class='form-check-input shadow-none'>
                                               $opt[name]
                                              </label>
                                              </div>
                                            ";
                                    }

                                    ?>
                                </div>

                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="desc" rows="4" class="form-control shadow-none" required></textarea>

                            </div>
                            <input type="hidden" name="room_id">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn text-secondary shadow-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn  custom-bg text-White">submit</button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <!--room images Modal -->
    <div class="modal fade" id="room-images" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Room Name</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="image-alert"></div>
                    <div class="border-3 border-bottom pb-3 mb-3">
                        <form action="" id="add_image_form">
                            <label class="form-label">Add image</label>
                            <input type="file" name="image" accept=".jpg , .png , .webp , .jpeg" class="form-control shadow none mb-3" required>
                            <button class="btn  custom-bg text-White">Add</button>
                            <input type="hidden" name="room_id">
                        </form>
                    </div>
                    <div class="table-responsive-lg" style="height:350px; overflow-y: scroll;">

                        <table class="table text-center">
                            <thead>
                                <tr class="bg-dark text-light sticky-top">
                                    <th scope="col" width="60%">Image</th>
                                    <th scope="col">Thumb</th>
                                    <th scope="col">Delete</th>
                                </tr>
                            </thead>
                            <tbody id="room-image-data">

                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php require('inc/script.php'); ?>


    <script>
        let add_room_form = document.getElementById('add_room_form');
        add_room_form.addEventListener('submit', function(e) {
            e.preventDefault();
            add_rooms();
        })

        function add_rooms() {
            let data = new FormData();
            data.append('add_room', '');
            data.append('name', add_room_form.elements['name'].value);
            data.append('area', add_room_form.elements['area'].value);
            data.append('price', add_room_form.elements['price'].value);
            data.append('quantity', add_room_form.elements['quantity'].value);
            data.append('adult', add_room_form.elements['adult'].value);
            data.append('childrens', add_room_form.elements['childrens'].value);
            data.append('desc', add_room_form.elements['desc'].value);



            let features = [];
            add_room_form.elements['features'].forEach(el => {
                if (el.checked) {
                    features.push(el.value);

                }
            });
            let facilities = [];

            // Use Array.from to ensure .forEach is available
            // Array.from(add_room_form.elements['facilities']).forEach(el => {
            //     if (el.checked) {
            //         facilities.push(el.value);
            //     }
            // });
            add_room_form.elements['facilities'].forEach(el => {
                if (el.checked) {
                    facilities.push(el.value);

                }
            });


            data.append('features', JSON.stringify(features));
            data.append('facilities', JSON.stringify(facilities));


            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/rooms.php", true);

            xhr.onload = function() {
                //    console.log(this.responseText);
                var myModal = document.getElementById('ad-room');
                var modal = bootstrap.Modal.getInstance(myModal);
                modal.hide();

                if (this.responseText == 1) {
                    alert('success', 'New room added!');
                    add_room_form.reset();
                    get_all_rooms();

                } else {
                    alert('error', ' server Down!');
                }
            }

            xhr.send(data);
        }


        function get_all_rooms() {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/rooms.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('room-data').innerHTML = this.responseText;

            }
            xhr.send('get_all_rooms');
        }

        let edit_room_form = document.getElementById('edit_room_form');

        function edit_details(id) {

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/rooms.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {

                let data = JSON.parse(this.responseText);
                edit_room_form.elements['name'].value = data.roomdata.name;
                edit_room_form.elements['area'].value = data.roomdata.area;
                edit_room_form.elements['price'].value = data.roomdata.price;
                edit_room_form.elements['quantity'].value = data.roomdata.quantity;
                edit_room_form.elements['adult'].value = data.roomdata.adult;
                edit_room_form.elements['childrens'].value = data.roomdata.children;
                edit_room_form.elements['desc'].value = data.roomdata.description;
                edit_room_form.elements['room_id'].value = data.roomdata.id;

                edit_room_form.elements['features'].forEach(el => {
                    if (data.features.includes(Number(el.value))) {
                        el.checked = true;

                    }

                });


                edit_room_form.elements['facilities'].forEach(el => {
                    if (data.facilities.includes(Number(el.value))) {
                        el.checked = true;

                    }

                });


            }

            xhr.send('get_room=' + id);

        }

        edit_room_form.addEventListener('submit', function(e) {
            e.preventDefault();
            submit_edit_rooms();
        })

        function submit_edit_rooms() {
            let data = new FormData();
            data.append('edit_room', '');
            data.append('room_id', edit_room_form.elements['room_id'].value);
            data.append('name', edit_room_form.elements['name'].value);
            data.append('area', edit_room_form.elements['area'].value);
            data.append('price', edit_room_form.elements['price'].value);
            data.append('quantity', edit_room_form.elements['quantity'].value);
            data.append('adult', edit_room_form.elements['adult'].value);
            data.append('childrens', edit_room_form.elements['childrens'].value);
            data.append('desc', edit_room_form.elements['desc'].value);



            let features = [];
            edit_room_form.elements['features'].forEach(el => {
                if (el.checked) {
                    features.push(el.value);

                }
            });
            let facilities = [];

            // Use Array.from to ensure .forEach is available
            Array.from(add_room_form.elements['facilities']).forEach(el => {
                if (el.checked) {
                    facilities.push(el.value);
                }
            });


            data.append('features', JSON.stringify(features));
            data.append('facilities', JSON.stringify(facilities));


            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/rooms.php", true);

            xhr.onload = function() {
                //    console.log(this.responseText);
                var myModal = document.getElementById('edit-room');
                var modal = bootstrap.Modal.getInstance(myModal);
                modal.hide();

                if (this.responseText == 1) {
                    alert('success', 'Room data edited!');
                    edit_room_form.reset();
                    get_all_rooms();

                } else {
                    alert('error', ' server Down!');
                }
            }

            xhr.send(data);
        }


        function toggle_status(id, val) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/rooms.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (this.responseText == 1) {
                    alert('success', 'status toggle!');
                    get_all_rooms();
                } else {
                    alert('success', 'server down!');
                }

            }
            xhr.send('toggle_status=' + id + '&value=' + val);
        }


        let add_image_form = document.getElementById('add_image_form');


        add_image_form.addEventListener('submit', function(e) {
            e.preventDefault();
            add_image();
        })

        function add_image() {

            let data = new FormData();

            data.append('image', add_image_form.elements['image'].files[0]);
            data.append('room_id', add_image_form.elements['room_id'].value);
            data.append('add_image', '');

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/rooms.php", true);

            xhr.onload = function() {


                if (this.responseText == 'inv_img') {

                    alert('error', 'only JPG ,WEBP or PNG images are allowed');

                } else if (this.responseText == 'inv_size') {
                    alert('error', 'Image should be less than 2 MB!');
                } else if (this.responseText == 'upd_failed') {
                    alert('error', 'Image upload failed server Down!');
                } else {
                    alert('success', 'New Image added!', 'image-alert');
                    room_images(add_image_form.elements['room_id'].value, document.querySelector('#room-images .modal-title').innerText);

                    add_image_form.reset();
                }

            }

            xhr.send(data);
        }

        function room_images(id, rname) {
            document.querySelector('#room-images .modal-title').innerText = rname;
            add_image_form.elements['room_id'].value = id;
            add_image_form.elements['image'].value = '';

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/rooms.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('room-image-data').innerHTML = this.responseText;

            }
            xhr.send('get_room_images=' + id);
        }

        function rem_image(img_id, room_id) {

            let data = new FormData();

            data.append('image_id', img_id);
            data.append('room_id', room_id);
            data.append('rem_image', '');

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/rooms.php", true);

            xhr.onload = function() {


                if (this.responseText == 1) {

                    alert('success', 'image removed', 'image-alert');
                    room_images(room_id, document.querySelector('#room-images .modal-title').innerText);

                } else {
                    alert('error', 'Image removel failed', 'image-alert');
                }

            }

            xhr.send(data);
        }

        function thumb_image(img_id, room_id) {

            let data = new FormData();

            data.append('image_id', img_id);
            data.append('room_id', room_id);
            data.append('thumb_image', '');

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/rooms.php", true);

            xhr.onload = function() {


                if (this.responseText == 1) {

                    alert('success', 'image thumbnail change', 'image-alert');
                    room_images(room_id, document.querySelector('#room-images .modal-title').innerText);

                } else {
                    alert('error', 'thumbnail update failed', 'image-alert');
                }

            }

            xhr.send(data);
        }

        function remove_room(room_id) {

            if (confirm('Are you sure ,you want to delete this room')) {
                let data = new FormData();
                data.append('room_id', room_id);
                data.append('remove_room', '');

                let xhr = new XMLHttpRequest();
                xhr.open("POST", "ajax/rooms.php", true);

                xhr.onload = function() {
                    if (this.responseText == 1) {
                        alert('success', 'Room removed');
                        get_all_rooms();
                        
                    } else {
                        alert('error', 'Room removed failed');
                    }

                }

                xhr.send(data);
            }

        }

        window.onload = function() {
            get_all_rooms();
        }
    </script>

</body>

</html>