<head> 
<link rel="stylesheet" href="css/style.css">
<script src="js/leaveLogic.js"></script>    
</head>

<body>

<div class="layout">

    <div class="sidebar">
        <h2>Attendance</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="attendance-record.php">Attendance Record</a>
        <a href="apply-leave.html">Apply Leave</a>
        <a href="leave-history.php" class="active">Leave History</a>
        <a href="php/logout.php">Logout</a>
    </div>

    <div class="main">

        <div class="header">
            <h2 class="page-title">Leave History</h2>
            <p><?php echo date("d M Y"); ?></p>
        </div>

        <div class="container">

            <div class="welcome-card">
                <h3>Your Leave Records</h3>
                <p>View approved, conditional and rejected leave requests.</p>
            </div>

            <div class="table-card">

                <table>
                    <tr>
                        <th>Subject</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Proof</th>
                    </tr>

                    <?php
                    session_start();
                    include "php/connect.php";

                    $student_id = $_SESSION['student_id'];

                    $query = "SELECT * FROM leave_applications WHERE student_id='$student_id'";
                    $result = mysqli_query($conn,$query);

                    while($row = mysqli_fetch_assoc($result)){

                        $statusClass = "";

                        if($row['status'] == "Approved")
                        $statusClass = "status-approved";

                        else if($row['status'] == "Conditional")
                        $statusClass = "status-conditional";

                        else
                        $statusClass = "status-absent";

                        echo "<tr>";

                        echo "<td>".$row['subject']."</td>";
                        echo "<td>".$row['leave_days']."</td>";
                        echo "<td>".$row['reason_type']."</td>";
                        echo "<td>".$row['urgency']."</td>";

                        echo "<td class='$statusClass'>".$row['status']."</td>";

                        if($row['proof_file'] != "")
                        echo "<td><a href='uploads/".$row['proof_file']."' target='_blank'>View</a></td>";
                        else
                        echo "<td>No File</td>";

                        echo "</tr>";
                    }
                    ?>

                </table>

            </div>

        </div>

    </div>

</div>

</body>