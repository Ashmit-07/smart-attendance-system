<?php

session_start();
include "connect.php";

$student_id = $_SESSION['student_id'];

$subject = $_POST['subject'];
$days = $_POST['days'];
$reason = $_POST['reason'];
$urgency = $_POST['urgency'];
$proof = $_POST['proof'];
$score = $_POST['score'];
$status = $_POST['status'];

$filename = $_FILES['proof_file']['name'];
$tempname = $_FILES['proof_file']['tmp_name'];

$folder = "../uploads/".$filename;

move_uploaded_file($tempname,$folder);

$query = "INSERT INTO leave_applications
(student_id,subject,leave_days,reason_type,urgency,proof,priority_score,status,proof_file)
VALUES
('$student_id','$subject','$days','$reason','$urgency','$proof','$score','$status','$filename')";

mysqli_query($conn,$query);

echo "<h2>Leave request submitted successfully</h2>";

echo "<a href='../dashboard.php'><button>Go to Dashboard</button></a>";

echo "<a href='../leave-history.php'><button>View Leave History</button></a>";

?>