<?php
include 'conn.php';
include 'function.php';
$_POST=$_SESSION['id'];
$id=$_SESSION['id'];
$new=getUserData($id);
include 'head.php';
include 'dash.php';
?>
<!--html document begins -->
<style>
    .sweet{
        background-color: whitesmoke;
    }
</style>
<!DOCTYPE html>
<html lang="en">

<body>
<!--  -->
<div class="row content-wrapper">
             <div class="col-md-4  grid-margin">
              <div class="card bg-gradient-warning text-white">
                <div class="card-body">
                  <h4 class="font-weight-normal mb-3">Exams Created</h4>
                  <h2 class="font-weight-normal mb-5">15,00000.00</h2>
                </div>
              </div>
            </div>
            <div class="col-md-4  grid-margin">
              <div class="card bg-gradient-info text-white">
                <div class="card-body">
                  <h4 class="font-weight-normal mb-3">Students Reviewed 
                  <h2 class="font-weight-normal mb-5">45633456</h2>
                </div>
              </div>
            </div>
            <div class="col-md-4  grid-margin">
              <div class="card bg-gradient-success text-white">
                <div class="card-body">
                  <h4 class="font-weight-normal mb-3">Results Posted</h4>
                  <h2 class="font-weight-normal mb-5">955741235</h2>
                </div>
              </div>
            </div>
    </div>
</div>
<!-- content-wrapper ends -->
<!-- partial:partials/_footer.html -->
<?php
include 'footer.php'; 
?>
</html>