<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='d'){
        header("location: ../login.php");
    }else{
        $useremail=$_SESSION["user"];
    }
}else{
    header("location: ../login.php");
}

include("../connection.php");
$userrow = $database->query("select * from doctor where docemail='$useremail'");
$userfetch=$userrow->fetch_assoc();
$userid= $userfetch["docid"];
$username=$userfetch["docname"];

// ADDED 'appointment.status' to the SELECT query
$sqlmain= "select appointment.appoid,schedule.scheduleid,schedule.title,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate,appointment.status from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid where schedule.docid=$userid ";

if($_POST){
    if(!empty($_POST["sheduledate"])){
        $sheduledate=$_POST["sheduledate"];
        $sqlmain.=" and schedule.scheduledate='$sheduledate' ";
    }
}
$sqlmain.="order by schedule.scheduledate desc";
$result= $database->query($sqlmain);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments | DiagnomiX AI</title>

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

        .list-group-item i { margin-right: 15px; width: 20px; text-align: center; }

        .user-profile {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 10px;
        }
        
        .user-img {
            width: 60px; height: 60px; border-radius: 50%;
            border: 2px solid var(--secondary-color); margin-bottom: 10px;
        }

        #page-content-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 20px;
        }

        /* Navbar */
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

        /* Filter Card */
        .filter-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .btn-filter {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 50px;
            width: 100%;
            transition: transform 0.2s;
        }
        
        .btn-filter:hover { transform: translateY(-2px); color: white; box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3); }

        /* Table */
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .custom-table th {
            font-weight: 600;
            color: #546e7a;
            border-bottom: 2px solid #f0f0f0;
            padding: 15px;
        }
        
        .custom-table td { vertical-align: middle; padding: 15px; color: #333; }

        .form-control { border-radius: 50px; background-color: #f8f9fa; border: 1px solid #e0e0e0; padding: 10px 20px; }

        .btn-cancel {
            background-color: #ffebee;
            color: #c62828;
            padding: 6px 15px;
            border-radius: 5px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.2s;
            display: inline-block;
        }

        .btn-cancel:hover { background-color: #c62828; color: white; }
    </style>
</head>
<body>

    <div class="d-flex" id="wrapper">
        
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">DiagnomiX AI</div>
            <div class="user-profile">
                <img src="../img/user.png" class="user-img" alt="Doctor">
                <h6 class="mb-0 text-truncate" style="max-width: 200px; margin: 0 auto;"><?php echo substr($username,0,13).'..'; ?></h6>
                <small class="text-white-50"><?php echo substr($useremail,0,22); ?></small>
            </div>
            <div class="list-group list-group-flush mt-3">
                <a href="index.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                <a href="appointment.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-calendar-check"></i> My Appointments
                </a>
                <a href="schedule.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-clock"></i> My Sessions
                </a>
                <a href="patient.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-injured"></i> My Patients
                </a>
                <a href="settings.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <a href="../logout.php" class="list-group-item list-group-item-action mt-5 text-danger">
                    <i class="fas fa-sign-out-alt"></i> Log Out
                </a>
            </div>
        </div>

        <div id="page-content-wrapper">
            
            <div class="top-navbar">
                <div class="d-flex align-items-center">
                    <h4 class="mb-0 fw-bold">Appointment Manager</h4>
                </div>
                <div class="d-flex align-items-center">
                    <div class="text-end me-3">
                        <small class="text-muted d-block">Today's Date</small>
                        <span class="fw-bold">
                            <?php 
                                date_default_timezone_set('Asia/Kolkata');
                                echo date('Y-m-d');
                            ?>
                        </span>
                    </div>
                    <div class="bg-light p-2 rounded">
                        <img src="../img/calendar.svg" width="25px">
                    </div>
                </div>
            </div>

            <div class="filter-card">
                <form action="" method="post">
                    <div class="row align-items-end">
                        <div class="col-md-8">
                            <label class="form-label text-muted small fw-bold ms-2">Filter by Session Date</label>
                            <input type="date" name="sheduledate" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <input type="submit" name="filter" value="Filter Appointments" class="btn-filter shadow">
                        </div>
                    </div>
                </form>
            </div>

            <div class="content-card">
                <h5 class="fw-bold text-secondary mb-4">My Appointments (<?php echo $result->num_rows; ?>)</h5>

                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Patient Name</th>
                                <th>Appt No.</th>
                                <th>Session Title</th>
                                <th>Session Date & Time</th>
                                <th>Booking Date</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($result->num_rows==0){
                                    echo '<tr><td colspan="7" class="text-center py-5 text-muted">
                                        <img src="../img/notfound.svg" width="80px" class="mb-3"><br>
                                        No appointments found.
                                    </td></tr>';
                                } else {
                                    while($row=$result->fetch_assoc()){
                                        $appoid=$row["appoid"];
                                        $title=$row["title"];
                                        $pname=$row["pname"];
                                        $scheduledate=$row["scheduledate"];
                                        $scheduletime=$row["scheduletime"];
                                        $apponum=$row["apponum"];
                                        $appodate=$row["appodate"];
                                        $status=$row["status"] ?? 'pending';

                                        // Badge logic for status
                                        if($status == 'confirmed'){
                                            $status_badge = '<span class="badge bg-success">Confirmed</span>';
                                        } elseif($status == 'canceled'){
                                            $status_badge = '<span class="badge bg-danger">Canceled</span>';
                                        } else {
                                            $status_badge = '<span class="badge bg-warning text-dark">Pending</span>';
                                        }

                                        echo '<tr>
                                            <td class="fw-bold">'.substr($pname,0,30).'</td>
                                            <td class="text-center text-primary fw-bold" style="font-size:1.1rem;">'.$apponum.'</td>
                                            <td>'.substr($title,0,25).'</td>
                                            <td>
                                                '.substr($scheduledate,0,10).' <br>
                                                <span class="badge bg-light text-dark border mt-1">'.substr($scheduletime,0,5).'</span>
                                            </td>
                                            <td>'.$appodate.'</td>
                                            <td>'.$status_badge.'</td>
                                            <td class="text-center">';
                                            
                                            // Only show the cancel button if it is NOT already canceled
                                            if($status != 'canceled'){
                                                echo '<a href="?action=drop&id='.$appoid.'&name='.$pname.'&session='.$title.'&apponum='.$apponum.'" class="btn-cancel">
                                                    <i class="fas fa-trash-alt me-1"></i> Cancel
                                                </a>';
                                            } else {
                                                echo '<span class="text-muted small">Canceled</span>';
                                            }

                                        echo '</td>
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

    <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirm Cancellation</h5>
                    <a href="appointment.php" class="btn-close btn-close-white"></a>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="fas fa-exclamation-circle fa-4x text-danger mb-3"></i>
                    <h5 class="mb-3">Cancel Appointment?</h5>
                    <p class="text-muted">
                        Are you sure you want to cancel the appointment for <br>
                        <strong><span id="modalPatientName"></span></strong>?
                    </p>
                    <p class="small text-muted">
                        Session: <span id="modalSessionTitle"></span><br>
                        Appt No: <span id="modalApptNum"></span>
                    </p>
                </div>
                <div class="modal-footer justify-content-center">
                    <a href="appointment.php" class="btn btn-light">No, Keep It</a>
                    <a href="#" id="confirmDeleteBtn" class="btn btn-danger shadow">Yes, Cancel</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <?php
        // Check for 'drop' action in URL and trigger Modal via JS
        if(isset($_GET['action']) && $_GET['action']=='drop'){
            $id = $_GET['id'];
            $name = $_GET['name'];
            $session = $_GET['session'];
            $apponum = $_GET['apponum'];
            
            echo "<script>
                $(document).ready(function(){
                    $('#modalPatientName').text('$name');
                    $('#modalSessionTitle').text('$session');
                    $('#modalApptNum').text('$apponum');
                    $('#confirmDeleteBtn').attr('href', 'delete-appointment.php?id=$id');
                    var myModal = new bootstrap.Modal(document.getElementById('cancelModal'));
                    myModal.show();
                });
            </script>";
        }
    ?>
</body>
</html>