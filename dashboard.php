<?php
session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: index.html");
    exit();
}
?>

<?php
include "php/connect.php";

$student_id = $_SESSION['student_id'];

/* Total Subjects */
$query1 = "SELECT COUNT(*) as total_subjects FROM attendance WHERE student_id='$student_id'";
$result1 = mysqli_query($conn,$query1);
$row1 = mysqli_fetch_assoc($result1);
$totalSubjects = $row1['total_subjects'];

/* Subjects below 75% */
$query2 = "SELECT * FROM attendance WHERE student_id='$student_id'";
$result2 = mysqli_query($conn,$query2);

$below75 = 0;

while($row = mysqli_fetch_assoc($result2)){
    $total = $row['total_classes'];
    $attended = $row['classes_attended'];

    if($total > 0){
        $percentage = ($attended / $total) * 100;
        if($percentage < 75){
            $below75++;
        }
    }
}

/* Leaves taken */
$query3 = "SELECT COUNT(*) as leaves FROM leave_applications WHERE student_id='$student_id'";
$result3 = mysqli_query($conn,$query3);
$row3 = mysqli_fetch_assoc($result3);
$leavesTaken = $row3['leaves'];
?>

<!DOCTYPE html>
<html>

<head>
<title>Student Dashboard</title>
<link rel="stylesheet" href="css/style.css">
<script src="js/attendance.js"></script>
</head>

<body>
<div class="layout">

<div class="sidebar">
    <h2>Attendance</h2>
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="attendance-record.php">Attendance Record</a>
    <a href="apply-leave.html">Apply Leave</a>
    <a href="leave-history.php">Leave History</a>
    <a href="php/logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
    <div>
        <h2>Student Dashboard</h2>
        <p>Welcome, Student ID: <?php echo $_SESSION['student_id']; ?></p>
    </div>

    <div class="header-right">
        <a href="apply-leave.html"><button>Apply Leave</button></a>
        <a href="attendance-record.php"><button>Attendance Record</button></a>
        <a href="leave-history.php"><button>Leave History</button></a>
        <a href="php/logout.php"><button>Logout</button></a>
    </div>
</div>
<div class="welcome-card">
    <h3>Welcome to your Attendance Portal</h3>
    <p>Track your attendance, apply for leave, and manage records.</p>
</div>

    <div class="container">
        <h2 style="margin-bottom:10px;">Subject Attendance</h2>
        <div class="summary">
            <div class="summary-card">
                <h3>Subjects</h3>
                <p><?php echo $totalSubjects; ?></p>
            </div>

            <div class="summary-card">
                <h3>Leaves Taken</h3>
                <p><?php echo $leavesTaken; ?></p>
            </div>

            <div class="summary-card">
                <h3>Below 75%</h3>
                <p><?php echo $below75; ?></p>
            </div>
        </div>

        <div class="cards">

        <?php
            include "php/connect.php";

            $query = "SELECT * FROM attendance WHERE student_id='$student_id'";
            $result = mysqli_query($conn,$query);

            while($row = mysqli_fetch_assoc($result)){

                $subject = $row['subject'];
                $total = $row['total_classes'];
                $attended = $row['classes_attended'];

                if($total == 0){
                    $percentage = 0;
                } else {
                    $percentage = ($attended / $total) * 100;
                }

                $percentageRounded = round($percentage,2);

                if($percentage < 75)
                    $barColor = "#e74c3c";
                else
                    $barColor = "#4CAF50";

                echo "<div class='card'>";
                echo "<h3>$subject</h3>";
                echo "<p>Total Classes: $total</p>";
                echo "<p>Attended: $attended</p>";

                echo "<div class='progress-container'>";
                echo "<div class='progress-bar' style='width:$percentageRounded%; background:$barColor;'>";
                echo "$percentageRounded%";
                echo "</div>";
                echo "</div>";

                echo "</div>";

                echo "<script>
                checkAttendance('$subject',$percentage);
                </script>";
            }
        ?>

        </div>

    </div>

</div>
</div>


</div>

<br>


</div>

</body>
</html>