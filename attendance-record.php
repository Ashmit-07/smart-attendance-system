<?php
session_start();
include "php/connect.php";

if(!isset($_SESSION['student_id'])){
    header("Location: index.html");
    exit();
}

$student_id = $_SESSION['student_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Record</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="layout">

    <div class="sidebar">
        <h2>Attendance</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="attendance-record.php" class="active">Attendance Record</a>
        <a href="apply-leave.html">Apply Leave</a>
        <a href="leave-history.php">Leave History</a>
        <a href="php/logout.php">Logout</a>
    </div>

    <div class="main">

        <div class="header">
            <h2 class="page-title">Full Attendance Record</h2>
            <p><?php echo date("d M Y"); ?></p>
        </div>

        <div class="container">

            <div class="welcome-card">
                <h3>Your Attendance Details</h3>
                <p>Subject-wise attendance record.</p>
            </div>

            <?php
                $query2 = "SELECT SUM(classes_attended) as attended, SUM(total_classes) as total FROM attendance WHERE student_id='$student_id'";
                $result2 = mysqli_query($conn,$query2);
                $row2 = mysqli_fetch_assoc($result2);

                $overall = ($row2['attended'] / $row2['total']) * 100;
                $overallRounded = round($overall,2);
            ?>

            <div class="summary-card">
               <h3>Overall Attendance</h3>
               <p><?php echo $overallRounded; ?>%</p>
            </div>
            
            <div class="table-card">

                <table>
                    <tr>
                        <th>Subject</th>
                        <th>Total Classes</th>
                        <th>Classes Attended</th>
                        <th>Attendance %</th>
                        <th>Status</th>
                    </tr>

                    <?php
                    $query = "SELECT * FROM attendance WHERE student_id='$student_id'";
                    $result = mysqli_query($conn,$query);

                    while($row = mysqli_fetch_assoc($result)){

                        $total = $row['total_classes'];
                        $attended = $row['classes_attended'];
                        $percentage = ($attended / $total) * 100;
                        $percentageRounded = round($percentage,2);

                        if($percentage < 75){
                            $status = "Below Required";
                            $statusClass = "status-absent";
                        }
                        else{
                            $status = "Safe";
                            $statusClass = "status-approved";
                        }

                        echo "<tr>";
                        echo "<td>".$row['subject']."</td>";
                        echo "<td>".$total."</td>";
                        echo "<td>".$attended."</td>";
                        echo "<td>".$percentageRounded."%</td>";
                        echo "<td class='$statusClass'>$status</td>";
                        echo "</tr>";
                    }
                    ?>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>