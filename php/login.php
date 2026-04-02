<?php

session_start();

include "connect.php";

$id = $_POST['student_id'];
$password = $_POST['password'];

$query = "SELECT * FROM students
WHERE student_id='$id' AND password='$password'";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) == 1){

$_SESSION['student_id'] = $id;

header("Location: ../dashboard.php");

}
else{

echo "Invalid login credentials";

}

?>