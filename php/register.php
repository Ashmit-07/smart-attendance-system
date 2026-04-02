<?php

include "connect.php";

/* Student info */
$id = $_POST['student_id'];
$name = $_POST['name'];
$password = $_POST['password'];
$dept = $_POST['department'];
$sem = $_POST['semester'];

/* Attendance info */
$phy_total = $_POST['phy_total'];
$phy_attended = $_POST['phy_attended'];

$chem_total = $_POST['chem_total'];
$chem_attended = $_POST['chem_attended'];

$math_total = $_POST['math_total'];
$math_attended = $_POST['math_attended'];

$eng_total = $_POST['eng_total'];
$eng_attended = $_POST['eng_attended'];

$cs_total = $_POST['cs_total'];
$cs_attended = $_POST['cs_attended'];

/* Insert student */
$query = "INSERT INTO students (student_id,name,password,department,semester)
VALUES ('$id','$name','$password','$dept','$sem')";

if(mysqli_query($conn,$query)){

    /* Insert attendance */
    mysqli_query($conn,"INSERT INTO attendance (student_id, subject, total_classes, classes_attended)
VALUES ('$id','Physics','$phy_total','$phy_attended')");

mysqli_query($conn,"INSERT INTO attendance (student_id, subject, total_classes, classes_attended)
VALUES ('$id','Chemistry','$chem_total','$chem_attended')");

mysqli_query($conn,"INSERT INTO attendance (student_id, subject, total_classes, classes_attended)
VALUES ('$id','Mathematics','$math_total','$math_attended')");

mysqli_query($conn,"INSERT INTO attendance (student_id, subject, total_classes, classes_attended)
VALUES ('$id','English','$eng_total','$eng_attended')");

mysqli_query($conn,"INSERT INTO attendance (student_id, subject, total_classes, classes_attended)
VALUES ('$id','Computer Science','$cs_total','$cs_attended')");

    echo "<h2>Account created successfully</h2>";
    echo "<a href='../index.html'><button>Go to Login</button></a>";

}
else{
    echo "Error creating account";
}

?>