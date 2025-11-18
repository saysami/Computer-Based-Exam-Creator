<<<<?php
include 'conn.php';
include 'function.php';
if(isset($_POST["submit_user"])){
$email=$_POST['val_email'];
$pass=$_POST['val_password'];
$sql="SELECT id FROM admin WHERE email = '$email'  AND password = '$pass'";
$check=$conn->query($sql);
$checked=$check->fetchAll();
$rows = count($checked);
$sql="SELECT id FROM admin WHERE email = '$email'  AND password = '$pass'";
$check2=$conn->query($sql);
$checked2=$check2->fetchAll();
if ($rows==1){
$_SESSION['id']=$checked2[0]['id'];
$_POST=$_SESSION['id'];
header('location: index.php');
}else{
header('location:login.php');
}
}
?>