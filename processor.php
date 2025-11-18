<?php
include 'conn.php';
$date_created=date("y-m-d h:i:s");
if(isset($_POST["submit_reg"])){
$username=$_POST['username'];
$email=$_POST['email'];
$password=$_POST['password'];
$sql="SELECT id FROM admin WHERE email = '$email'";
$check=$conn->query($sql);
$checked=$check->fetchAll();
$rows = count($checked);
$sql="SELECT id FROM admin WHERE email = '$email'";
$check2=$conn->query($sql);
$checked2=$check2->fetchAll();
if ($rows>0){
alert('This email has already been used, please login');
header('location: login.php');
}else{
    $sql="INSERT INTO admin(username, email, password, created_at) 
    VALUES('$username', '$email', '$password', '$date_created')";
        $conn->exec($sql);
        $return_id=$conn->lastInsertId();
        header("location:index.php?message=.$username");
}
}
elseif(isset($_POST["exam_submit"])){
    $ename=$_POST['exam_name'];
    $edesc=$_POST['exam_desc'];
    $exam_time=$_POST['exam_duration'];
    $admin_id=$_POST['id'];
    $sql="INSERT INTO exams(admin_id, exam_name, exam_desc, exam_duration, created_at)
     VALUES('$admin_id', '$ename', '$edesc', '$exam_time', '$date_created')";
        $conn->exec($sql);
        $return_id=$conn->lastInsertId();
        header("location:examcreation.php");
}
elseif(isset($_POST["ques_submit"])){
    $question=$_POST['question'];
    $option_1=$_POST['option_1'];
    $option_2=$_POST['option_2'];
    $option_3=$_POST['option_3'];
    $option_4=$_POST['option_4'];
    $exam_id=$_POST['exam_id'];
    $sql="INSERT INTO questions(exam_id, question, opt1, opt2, opt3, opt4, created_at)
     VALUES('$exam_id', '$question', '$option_1', '$option_2', '$option_3', '$option_4', '$date_created')";
        $conn->exec($sql);
        $return_id=$conn->lastInsertId();
        header("location:questions.php?exam_id='$exam_id'");
}
?>