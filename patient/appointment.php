<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){
        header("location: ../login.php");
    }else{
        $useremail=$_SESSION["user"];
    }
}else{
    header("location: ../login.php");
}

// Import database
include("../connection.php");
$sqlmain= "select * from patient where pemail=?";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s",$useremail);
$stmt->execute();
$userrow = $stmt->get_result();
$userfetch=$userrow->fetch_assoc();
$userid= $userfetch["pid"];
$username=$userfetch["pname"];

// Fetch appointments query - NOW INCLUDES `appointment.status`
$sqlmain= "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate,appointment.status from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid where patient.pid=$userid ";

if($_POST){
    if(!empty($_POST["sheduledate"])){
        $sheduledate=$_POST["sheduledate"];
        $sqlmain.=" and schedule.scheduledate='$sheduledate' ";
    };
}

$sqlmain.="order by appointment.appodate asc";
$result= $database->query($sqlmain);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | DiagnomiX AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --primary-color: #0d47a1; --secondary-color: #00bcd4; --light-bg: #f4f7f6; --text-dark: #2c3e50; --sidebar-width: 250px; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--light-bg); overflow-x: hidden; }
        
        #sidebar-wrapper { min-height: 100vh; width: var(--sidebar-width); margin-left: 0; background: linear-gradient(180deg, #0a2540 0%, #0d47a1 100%); color: white; position: fixed; z-index: 1000; }
        .sidebar-heading { padding: 1.5rem 1.25rem; font-size: 1.5rem; font-weight: 700; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        
        .list-group-item { background: transparent; color: rgba(255,255,255,0.8); border: none; padding: 15px 25px; font-weight: 500; transition: 0.3s; }
        .list-group-item:hover, .list-group-item.active { background: rgba(255,255,255,0.1); color: #fff; border-left: 4px solid var(--secondary-color); }
        .list-group-item i { margin-right: 15px; width: 20px; text-align: center; }
        
        .user-profile { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 10px; }
        .user-img { width: 60px; height: 60px; border-radius: 50%; border: 2px solid var(--secondary-color); margin-bottom: 10px; }
        
        #page-content-wrapper { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 20px; }
        .top-navbar { background: white; padding: 15px 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        .filter-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .table-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        
        .custom-table th { font-weight: 600; color: #546e7a; border-bottom: 2px solid #f0f0f0; padding: 15px; }
        .custom-table td { vertical-align: middle; padding: 15px; color: #333; }
        
        .btn-cancel { background-color: #ffebee; color: #c62828; padding: 6px 15px; border-radius: 5px; font-size: 0.85rem; text-decoration: none; transition: 0.2s; border: none;}
        .btn-cancel:hover { background-color: #c62828; color: white; }
        
        .modal-header { background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); color: white; }
        .btn-close { filter: invert(1); }
        .form-control { border-radius: 50px; padding: 10px 20px; border: 1px solid #ddd; background-color: #f8f9fa; }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">DiagnomiX AI</div>
            <div class="user-profile">
                <img src="../img/user.png" class="user-img" alt="Patient">
                <h6 class="mb-0 text-truncate" style="max-width: 200px; margin: 0 auto;"><?php echo substr($username,0,13).'..'; ?></h6>
                <small class="text-white-50"><?php echo substr($useremail,0,22); ?></small>
            </div>
            <div class="list-group list-group-flush mt-3">
                <a href="index.php" class="list-group-item list-group-item-action"><i class="fas fa-home"></i> Home</a>
                <a href="doctors.php" class="list-group-item list-group-item-action"><i class="fas fa-user-md"></i> All Doctors</a>
                <a href="schedule.php" class="list-group-item list-group-item-action"><i class="fas fa-clock"></i> Scheduled Sessions</a>
                <a href="appointment.php" class="list-group-item list-group-item-action active"><i class="fas fa-calendar-check"></i> My Bookings</a>
                <a href="settings.php" class="list-group-item list-group-item-action"><i class="fas fa-cog"></i> Settings</a>
                <a href="../logout.php" class="list-group-item list-group-item-action mt-5 text-danger"><i class="fas fa-sign-out-alt"></i> Log Out</a>
            </div>
        </div>

        <div id="page-content-wrapper">
            
            <div class="top-navbar">
                <h4 class="mb-0 fw-bold">My Bookings</h4>
                <div class="d-flex align-items-center">
                    <div class="text-end me-3">
                        <small class="text-muted d-block">Today's Date</small>
                        <span class="fw-bold"><?php date_default_timezone_set('Asia/Kolkata'); echo date('Y-m-d'); ?></span>
                    </div>
                    <div class="bg-light p-2 rounded"><img src="../img/calendar.svg" width="25px"></div>
                </div>
            </div>

            <div class="filter-card">
                <form action="" method="post" class="row g-3 align-items-center">
                    <div class="col-auto"><label class="col-form-label fw-bold text-muted">Filter by Date:</label></div>
                    <div class="col-auto flex-grow-1">
                        <input type="date" name="sheduledate" class="form-control w-100" id="date">
                    </div>
                    <div class="col-auto">
                        <input type="submit" name="filter" value="Filter" class="btn btn-primary rounded-pill px-5 btn-filter">
                    </div>
                </form>
            </div>

            <div class="table-container">
                <h5 class="fw-bold text-secondary mb-4">My Booking History (<?php echo $result->num_rows; ?>)</h5>
                
                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Appt No.</th>
                                <th>Session Title</th>
                                <th>Doctor</th>
                                <th>Scheduled Date & Time</th>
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
                                        No bookings found.<br>
                                        <a href="schedule.php" class="btn btn-primary mt-3 rounded-pill">Book Now</a>
                                    </td></tr>';
                                } else {
                                    for ($x=0; $x<($result->num_rows);$x++){
                                        $row=$result->fetch_assoc();
                                        $appoid=$row["appoid"];
                                        $scheduleid=$row["scheduleid"];
                                        $title=$row["title"];
                                        $docname=$row["docname"];
                                        $scheduledate=$row["scheduledate"];
                                        $scheduletime=$row["scheduletime"];
                                        $apponum=$row["apponum"];
                                        $appodate=$row["appodate"];
                                        $status= isset($row["status"]) ? $row["status"] : 'pending';
                                        
                                        // Formatting the status badge
                                        if($status == 'confirmed'){
                                            $status_badge = '<span class="badge bg-success">Confirmed</span>';
                                        } elseif($status == 'canceled'){
                                            $status_badge = '<span class="badge bg-danger">Canceled</span>';
                                        } else {
                                            $status_badge = '<span class="badge bg-warning text-dark">Pending</span>';
                                        }

                                        echo '<tr>
                                            <td class="text-center fw-bold text-primary" style="font-size:1.1rem;">'.$apponum.'</td>
                                            <td>'.substr($title,0,20).'</td>
                                            <td>'.substr($docname,0,20).'</td>
                                            <td>'.substr($scheduledate,0,10).' <span class="badge bg-light text-dark border">'.substr($scheduletime,0,5).'</span></td>
                                            <td>'.$appodate.'</td>
                                            <td>'.$status_badge.'</td>
                                            <td class="text-center">';
                                            
                                            // Only show the cancel button if the appointment is NOT already canceled
                                            if($status != 'canceled'){
                                                echo '<a href="?action=drop&id='.$appoid.'&title='.$title.'&doc='.$docname.'" class="btn-cancel">
                                                    <i class="fas fa-times me-1"></i> Cancel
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

    <?php 
    if($_GET){
        $id=$_GET["id"];
        $action=$_GET["action"];
        
        // 1. Success Modal
        if($action=='booking-added'){
            echo '
            <div class="modal fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">Booking Confirmed!</h5>
                            <a href="appointment.php" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body text-center p-4">
                            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                            <h5>Your Appointment Number is <strong>'.$id.'</strong></h5>
                            <p class="text-muted">Your appointment status is <b>Pending</b>. Thank you for booking with DiagnomiX AI.</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <a href="appointment.php" class="btn btn-success px-4">OK</a>
                        </div>
                    </div>
                </div>
            </div>';
        } 
        
        // 2. Cancellation Confirmation Modal
        elseif($action=='drop'){
            $title=$_GET["title"];
            $docname=$_GET["doc"];
            echo '
            <div class="modal fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Confirm Cancellation</h5>
                            <a href="appointment.php" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body text-center p-4">
                            <i class="fas fa-exclamation-triangle fa-4x text-danger mb-3"></i>
                            <p>Are you sure you want to cancel this appointment?</p>
                            <div class="card bg-light border-0 text-start p-3">
                                <p class="mb-1"><strong>Session:</strong> '.substr($title,0,40).'</p>
                                <p class="mb-0"><strong>Doctor:</strong> '.substr($docname,0,40).'</p>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <a href="appointment.php" class="btn btn-light">No, Keep it</a>
                            <a href="delete-appointment.php?id='.$id.'" class="btn btn-danger">Yes, Cancel</a>
                        </div>
                    </div>
                </div>
            </div>'; 
        }
    }
    ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>