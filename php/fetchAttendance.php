<?php
session_start();
include "connect.php";

if(!isset($_SESSION['student_id'])){
    exit();
}

$student_id = $_SESSION['student_id'];

$query = "SELECT * FROM attendance WHERE student_id='$student_id'";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
    echo $row['subject']."|".$row['total_classes']."|".$row['classes_attended']."\n";
}