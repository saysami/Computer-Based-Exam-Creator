<?php
include 'conn.php';
?>
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Exam Me</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="node_modules/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="node_modules/perfect-scrollbar/dist/css/perfect-scrollbar.min.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
 <link rel="stylesheet" href="css/bootstrap.min.css">  
  <link rel="stylesheet" href="node_modules/jquery-bar-rating/dist/themes/css-stars.css">
  <link rel="stylesheet" href="node_modules/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css" />
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
</head>
 <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 d-flex align-items-stretch grid-margin">
              <div class="row flex-grow">
                <div class="col-12 grid-margin">
                  <div class="card">
                    <div class="card-body">
                      <h4 class="card-title">Sign In</h4>
                      <p class="card-description">
                        Login Form
                      </p>
                      <form class="forms-sample" action="validator.php" method="POST">
                        <div class="form-group">
                          <label for="exampleInputEmail1">Email</label>
                          <input type="email" name="val_email" class="form-control" id="exampleInputEmail1" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                          <label for="exampleInputPassword1">Password</label>
                          <input type="password" name="val_password" class="form-control" id="exampleInputPassword1" placeholder="Password" required>
                        </div>
                        <button type="submit" name='submit_user' class="btn btn-success mr-2">Sign In</button>
                      </form>
                       
                      <!-- new wrapper -->

                     <br><hr><br>
                    <h4>OR: Not signed up yet!!</h4>

                  <div class="card">
                    <div class="card-body">
                      <h4 class="card-title">Sign Up</h4>
                      </p>

                      <!--form beginning-->

                      <form class="forms-sample" method="POST" action="processor.php">
                      <div class="form-group">
                          <label for="exampleInputEmail1">Username</label>
                          <input type="text" name='username' class="form-control" id="name" placeholder="Full Name" required onkeyup="submissive()">
                        </div>
                        <div class="form-group">
                          <label for="exampleInputEmail1">Email address</label>
                          <input type="email" name='email' class="form-control" id="email" placeholder="Enter email" required onkeyup="submissive()">
                        </div>
                        <div class="form-group">
                          <label for="exampleInputPassword1">Password</label>
                          <input type="password" name='password' class="form-control" onkeyup='eight()' id="pword" placeholder="Password" required onkeyup="submissive()">
                        </div>
                        <div class="form-group">
                          <label for="exampleInputPassword1">Confirm Password</label>
                          <input type="password" class="form-control" id='confrm'  placeholder="Confirm Password" required onkeyup="submissive()">
                        </div><br>
                        <h6 id="message" class="text-danger"></h6><br>
                        <p id='message_2' class="text-danger"></p>
                        <button type="submit" class="btn btn-success mr-2" onclick='confirm()' id='log' name="submit_reg" >Submit</button>
                      </form>
                       
                     
                      </div>
                  </div>
                </div>
                     
                    </div>
                  </div>
                </div>
                <script src="js/function.js"></script>