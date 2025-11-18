<?php
include 'conn.php';
session_start();
function getUserData($id){
    global $conn;
    $sql= "SELECT * FROM admin WHERE id = $id";
    $check=$conn->query($sql);
    $checked=$check->fetchAll();
    return $checked;
}
function getExam($id){
    global $conn;
    $sql= "SELECT * FROM exams WHERE admin_id = $id";
    $check=$conn->query($sql);
    $checked=$check->fetchAll();
    return $checked;
}
function add_questions($exam_id){
    global $conn;
    $sql= "SELECT * FROM exams WHERE id = $exam_id";
    $check=$conn->query($sql);
    $checked=$check->fetchAll();
    return $checked;
}