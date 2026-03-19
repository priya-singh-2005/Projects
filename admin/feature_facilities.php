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
    <title>Feature & Facilities</title>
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
                <h3 class="mb-4 ">Feature & Facilities</h3>


                <div class="card border-0 shadow mb-5">
                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title m-0">Features</h5>
                            <button type="button" class="btn btn-dark shadow-none btn-sm " data-bs-toggle="modal" data-bs-target="#feature-s">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>

                        <!-- feature table -->

                        <div class="table-responsive-md" style="height:350px; overflow-y: scroll;">

                            <table class="table">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-light fs-5">
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="features-data">

                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>

                <div class="card border-0 shadow mb-5">
                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title m-0">facilities</h5>
                            <button type="button" class="btn btn-dark shadow-none btn-sm " data-bs-toggle="modal" data-bs-target="#facility-s">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>

                        <!-- feature table -->

                        <div class="table-responsive-md" style="height:350px; overflow-y: scroll;">

                            <table class="table">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-light fs-5">
                                        <th scope="col">#</th>
                                        <th scope="col">Icon</th>
                                        <th scope="col">Name</th>
                                        <th scope="col" width="40%">Description</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="facilities-data">

                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--  feature modal  -->

    <div class="modal fade" id="feature-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="feature_s_form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Feature</h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="feature_name" id="feature_name_inp" class="form-control shadow none" required>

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
    <!-- facilities modal -->
    <div class="modal fade" id="facility-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="facility_s_form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Facility</h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="facility_name"  class="form-control shadow none" required>

                        </div>
                        <div class="mb-3">
                            <label class="form-label">Icon</label>
                            <input type="file" name="facility_icon" accept=".svg" class="form-control shadow none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Desciption</label>
                            <textarea name="facility_desc" class="form-control shadow-none" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset"  class="btn text-secondary shadow-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn  custom-bg text-White">submit</button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <?php require('inc/script.php'); ?>


    <script>
        let feature_s_form = document.getElementById('feature_s_form');
        let facility_s_form = document.getElementById('facility_s_form');

        feature_s_form.addEventListener('submit', function(e) {
            e.preventDefault();
            add_feature();

        })


        function add_feature() {
            let data = new FormData();
            data.append('name', feature_s_form.elements['feature_name'].value);
            data.append('add_feature', '');

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/feature_facilities.php", true);

            xhr.onload = function() {
                //    console.log(this.responseText);
                var myModal = document.getElementById('feature-s');
                var modal = bootstrap.Modal.getInstance(myModal);
                modal.hide();

                if (this.responseText == 1) {
                    alert('success', 'New feature added!');
                    feature_s_form.elements['feature_name'].value = '';
                    get_features();

                } else {
                    alert('error', ' server Down!');
                }
            }

            xhr.send(data);
        }

        function get_features() {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/feature_facilities.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('features-data').innerHTML = this.responseText;
            }

            xhr.send('get_features');
        }

        function rem_feature(val) {

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/feature_facilities.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (this.responseText == 1) {
                    alert('success', 'feature remove');
                    get_features();
                } else if (this.responseText == 'room_added') {
                    alert('error', 'Feature is added in room!');

                } else {
                    alert('error', 'Server down');
                }
            }

            xhr.send('rem_feature=' + val);
        }

     facility_s_form.addEventListener('submit', function(e) {
            e.preventDefault();
            add_facility();

    })

        function add_facility() {
            let data = new FormData();
            data.append('name',facility_s_form .elements['facility_name'].value);
            data.append('icon',facility_s_form .elements['facility_icon'].files[0]);
            data.append('desc',facility_s_form .elements['facility_desc'].value);

            data.append('add_facility', '');

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/feature_facilities.php", true);

            xhr.onload = function() {
                //    console.log(this.responseText);
                var myModal = document.getElementById('facility-s');
                var modal = bootstrap.Modal.getInstance(myModal);
                modal.hide();

                if (this.responseText == 'inv_img') {

                    alert('error', 'only SVG images are allowed');

                } else if (this.responseText == 'inv_size') {
                    alert('error', 'Image should be less than 1 MB!');
                } else if (this.responseText == 'upd_failed') {
                    alert('error', 'Image upload failed server Down!');
                } else {
                    alert('success', 'New facility added!');
                    facility_s_form.reset();
                    get_facilities();
                }
            }

            xhr.send(data);
        }

         function get_facilities() {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/feature_facilities.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('facilities-data').innerHTML = this.responseText;
            }

            xhr.send('get_facilities');
        }


        function rem_facility(val) {

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/feature_facilities.php", true);
            xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (this.responseText == 1) {
                    alert('success', 'facility remove');
                    get_facilities();
                } else if (this.responseText == 'room_added') {
                    alert('error', 'facility is added in room!');

                } else {
                    alert('error', 'Server down');
                }
            }

            xhr.send('rem_facility=' + val);
        }



    window.onload = function() {
            get_features();
            get_facilities();
        }
    
    
    </script>

</body>

</html>