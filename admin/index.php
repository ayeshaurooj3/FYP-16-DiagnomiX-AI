<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
    }
}else{
    header("location: ../login.php");
}

//import database
include("../connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | DiagnomiX AI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #0d47a1;
            --secondary-color: #00bcd4;
            --light-bg: #f4f7f6;
            --text-dark: #2c3e50;
            --sidebar-width: 250px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar-wrapper {
            min-height: 100vh;
            width: var(--sidebar-width);
            margin-left: 0;
            background: linear-gradient(180deg, #0a2540 0%, #0d47a1 100%);
            color: white;
            position: fixed;
            transition: margin 0.25s ease-out;
            z-index: 1000;
        }

        .sidebar-heading {
            padding: 1.5rem 1.25rem;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .list-group-item {
            background-color: transparent;
            color: rgba(255,255,255,0.8);
            border: none;
            padding: 15px 25px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .list-group-item:hover, .list-group-item.active {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
            border-left: 4px solid var(--secondary-color);
        }

        .list-group-item i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        /* User Profile in Sidebar */
        .user-profile {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 10px;
        }
        
        .user-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 2px solid var(--secondary-color);
            margin-bottom: 10px;
        }

        /* Page Content */
        #page-content-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 20px;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 15px 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .search-bar input {
            border-radius: 50px;
            border: 1px solid #e0e0e0;
            padding: 8px 20px;
            width: 300px;
            background-color: #f8f9fa;
        }

        /* Status Cards */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .bg-blue-light { background-color: #e3f2fd; color: #0d47a1; }
        .bg-green-light { background-color: #e8f5e9; color: #2e7d32; }
        .bg-orange-light { background-color: #fff3e0; color: #ef6c00; }
        .bg-purple-light { background-color: #f3e5f5; color: #7b1fa2; }

        /* Tables */
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 100%;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h5 {
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }

        .btn-view-all {
            font-size: 0.85rem;
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .custom-table th {
            font-weight: 600;
            color: #546e7a;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .custom-table td {
            vertical-align: middle;
            padding: 12px 10px;
        }

        .scrollable-table {
            height: 300px;
            overflow-y: auto;
        }
    </style>
</head>
<body>

    <div class="d-flex" id="wrapper">
        
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">DiagnomiX AI</div>
            
            <div class="user-profile">
                <img src="../img/user.png" class="user-img" alt="Admin">
                <h6 class="mb-0">Administrator</h6>
                <small class="text-white-50">admin@diagnomix.com</small>
            </div>

            <div class="list-group list-group-flush mt-3">
                <a href="index.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                <a href="doctors.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-md"></i> Doctors
                </a>
                <a href="schedule.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-clock"></i> Schedule
                </a>
                <a href="appointment.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-calendar-check"></i> Appointments
                </a>
                <a href="patient.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-injured"></i> Patients
                </a>
                <a href="../logout.php" class="list-group-item list-group-item-action mt-5 text-danger">
                    <i class="fas fa-sign-out-alt"></i> Log Out
                </a>
            </div>
        </div>

        <div id="page-content-wrapper">
            
            <div class="top-navbar">
                <div class="d-flex align-items-center">
                    <h4 class="mb-0 fw-bold">Dashboard</h4>
                </div>
                
                <div class="d-flex align-items-center">
                    <form action="doctors.php" method="post" class="search-bar me-4">
                        <input type="search" name="search" placeholder="Search Doctor Name or Email" list="doctors">
                        <?php
                            echo '<datalist id="doctors">';
                            $list11 = $database->query("select docname,docemail from doctor;");
                            for ($y=0;$y<$list11->num_rows;$y++){
                                $row00=$list11->fetch_assoc();
                                $d=$row00["docname"];
                                $c=$row00["docemail"];
                                echo "<option value='$d'>";
                                echo "<option value='$c'>";
                            };
                            echo '</datalist>';
                        ?>
                    </form>

                    <div class="text-end me-3">
                        <small class="text-muted d-block">Today's Date</small>
                        <span class="fw-bold">
                            <?php 
                                date_default_timezone_set('Asia/Kolkata');
                                $today = date('Y-m-d');
                                echo $today;

                                // Fetch Counts
                                $patientrow = $database->query("select * from patient;");
                                $doctorrow = $database->query("select * from doctor;");
                                $appointmentrow = $database->query("select * from appointment;"); // Removed date limit
                                $schedulerow = $database->query("select * from schedule where scheduledate>='$today';");
                            ?>
                        </span>
                    </div>
                    <div class="bg-light p-2 rounded">
                        <img src="../img/calendar.svg" width="25px">
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div>
                            <h2 class="fw-bold mb-1"><?php echo $doctorrow->num_rows ?></h2>
                            <p class="text-muted mb-0">Doctors</p>
                        </div>
                        <div class="stat-icon bg-blue-light">
                            <i class="fas fa-user-md"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div>
                            <h2 class="fw-bold mb-1"><?php echo $patientrow->num_rows ?></h2>
                            <p class="text-muted mb-0">Patients</p>
                        </div>
                        <div class="stat-icon bg-green-light">
                            <i class="fas fa-user-injured"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div>
                            <h2 class="fw-bold mb-1"><?php echo $appointmentrow->num_rows ?></h2>
                            <p class="text-muted mb-0">Total Bookings</p>
                        </div>
                        <div class="stat-icon bg-orange-light">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div>
                            <h2 class="fw-bold mb-1"><?php echo $schedulerow->num_rows ?></h2>
                            <p class="text-muted mb-0">Upcoming Sessions</p>
                        </div>
                        <div class="stat-icon bg-purple-light">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                
                <div class="col-lg-6">
                    <div class="table-container">
                        <div class="table-header">
                            <h5>Latest Appointments</h5>
                            <a href="appointment.php" class="btn-view-all">View All</a>
                        </div>
                        <p class="small text-muted mb-3">Recently Booked Appointments</p>
                        
                        <div class="scrollable-table">
                            <table class="table custom-table table-hover">
                                <thead>
                                    <tr>
                                        <th>Appt No.</th>
                                        <th>Patient</th>
                                        <th>Doctor</th>
                                        <th>Session</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // NO STRICT DATE LIMIT HERE - Just show the 5 most recent bookings
                                    $sqlmain= "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid order by appointment.appodate desc LIMIT 5";
                                    $result= $database->query($sqlmain);

                                    if($result->num_rows==0){
                                        echo '<tr><td colspan="4" class="text-center text-muted py-5">
                                            <img src="../img/notfound.svg" width="80px" class="mb-3"><br>
                                            No appointments found.
                                        </td></tr>';
                                    } else {
                                        for ($x=0; $x<$result->num_rows;$x++){
                                            $row=$result->fetch_assoc();
                                            $docname=$row["docname"];
                                            $pname=$row["pname"];
                                            $apponum=$row["apponum"];
                                            $title=$row["title"];
                                            echo '<tr>
                                                <td class="fw-bold text-primary text-center">'.$apponum.'</td>
                                                <td>'.substr($pname,0,25).'</td>
                                                <td>'.substr($docname,0,25).'</td>
                                                <td>'.substr($title,0,15).'</td>
                                            </tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="table-container">
                        <div class="table-header">
                            <h5>Latest Sessions</h5>
                            <a href="schedule.php" class="btn-view-all">View All</a>
                        </div>
                        <p class="small text-muted mb-3">Recently Added Sessions</p>

                        <div class="scrollable-table">
                            <table class="table custom-table table-hover">
                                <thead>
                                    <tr>
                                        <th>Session Title</th>
                                        <th>Doctor</th>
                                        <th>Date & Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // NO STRICT DATE LIMIT HERE - Shows 5 latest sessions based on scheduled date
                                    $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid order by schedule.scheduledate desc LIMIT 5"; 
                                    $result= $database->query($sqlmain);

                                    if($result->num_rows==0){
                                        echo '<tr><td colspan="3" class="text-center text-muted py-5">
                                            <img src="../img/notfound.svg" width="80px" class="mb-3"><br>
                                            No sessions found.
                                        </td></tr>';
                                    } else {
                                        for ($x=0; $x<$result->num_rows;$x++){
                                            $row=$result->fetch_assoc();
                                            $title=$row["title"];
                                            $docname=$row["docname"];
                                            $scheduledate=$row["scheduledate"];
                                            $scheduletime=$row["scheduletime"];
                                            echo '<tr>
                                                <td class="fw-bold">'.substr($title,0,30).'</td>
                                                <td>'.substr($docname,0,20).'</td>
                                                <td>'.substr($scheduledate,0,10).' <span class="badge bg-light text-dark">'.substr($scheduletime,0,5).'</span></td>
                                            </tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>