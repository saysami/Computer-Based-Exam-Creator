<?php
include 'conn.php';
include 'function.php';
include 'head.php';
include 'dash.php';
?>
<!--html document begins -->
<!DOCTYPE html>
<html lang="en">

<body>
<!--  -->
<div class=" content-wrapper stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Exam form</h4>
                  <form class="fom-samples" action="processor.php" method="POST">
                    <div class="form-group">
                      <label for="exampleInputName1">Exam Title</label>
                      <input type="text" name="exam_name" class="form-control" id="exampleInputName1" placeholder="Name">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Exam Description</label>
                      <textarea class="form-control" name="exam_desc" id="exampleInputEmail3" placeholder="Description"></textarea>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword4">Duration</label>
                      <input type="number" name="exam_duration" class="form-control" id="exampleInputPassword4" placeholder="Duration in hours">
                    </div>
                    <input type="hidden" name="id" value="<?php echo $newq['id']?>"/>
                    <button type="submit" name="exam_submit" class="btn btn-success mr-2">Submit</button>
                  </form>
                </div>
                <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Administration Table</h4>
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>
                          #
                        </th>
                        <th>
                          Exam Name
                        </th>
                        <th>
                         Exam Duration
                        </th>
                        <th>
                          Question Created
                        </th>
                        <th>
                          Date Created
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                    $exam=getExam($id);$i=1;
                    foreach($exam as $exams){
                    ?>
                      <tr>
                        <td class="py-1">
                         <?php echo $i++;?>
                        </td>
                        <td>
                         <?php echo $exams['exam_name'];?>
                        </td>
                        <td>
                          <?php echo $exams['exam_duration'] ;?> hours
                        </td>
                        <td>
                        <a class="btn btn-warning" href="questions.php?exam_id=<?php echo $exams['id'];?>">Add</a>
                        </td>
                        <td>
                        <?php echo $exams['created_at'];?>
                        </td>
                      </tr>
                      <?php }  ?>
                    </tbody>
                  </table>
                </div>
              </div>
              </div>
              
            </div>
            
</div>
</body>
<!-- content-wrapper ends -->
<!-- partial:partials/_footer.html -->
<?php
include 'footer.php';
?>
</html>