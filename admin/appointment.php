<?php
session_start();

// 1. Authenticate Admin
if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
        exit();
    }else{
        $useremail=$_SESSION["user"];
    }
}else{
    header("location: ../login.php");
    exit();
}

include("../connection.php");

// 2. Handle Admin Actions (Confirm & Cancel Status Updates)
if(isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];
    
    // Status updates
    if($action == 'confirm') {
        $database->query("UPDATE appointment SET status='confirmed' WHERE appoid='$id'");
        header("location: appointment.php");
        exit();
    }
    if($action == 'cancel') {
        $database->query("UPDATE appointment SET status='canceled' WHERE appoid='$id'");
        header("location: appointment.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | DiagnomiX AI</title>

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

        body { font-family: 'Poppins', sans-serif; background-color: var(--light-bg); overflow-x: hidden; }

        /* Sidebar */
        #sidebar-wrapper { min-height: 100vh; width: var(--sidebar-width); margin-left: 0; background: linear-gradient(180deg, #0a2540 0%, #0d47a1 100%); color: white; position: fixed; z-index: 1000; }
        .sidebar-heading { padding: 1.5rem 1.25rem; font-size: 1.5rem; font-weight: 700; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        
        .list-group-item { background: transparent; color: rgba(255,255,255,0.8); border: none; padding: 15px 25px; font-weight: 500; transition: all 0.3s; }
        .list-group-item:hover, .list-group-item.active { background: rgba(255,255,255,0.1); color: #fff; border-left: 4px solid var(--secondary-color); }
        .list-group-item i { margin-right: 15px; width: 20px; text-align: center; }

        .user-profile { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 10px; }
        .user-img { width: 60px; height: 60px; border-radius: 50%; border: 2px solid var(--secondary-color); margin-bottom: 10px; }

        #page-content-wrapper { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 20px; }

        /* Top Navbar */
        .top-navbar { background: white; padding: 15px 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }

        /* Filter Card */
        .filter-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .form-control, .form-select { border-radius: 50px; background-color: #f8f9fa; border: 1px solid #e0e0e0; padding: 10px 20px; }
        .btn-filter { background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); color: white; border: none; padding: 10px 30px; border-radius: 50px; font-weight: 500; transition: transform 0.2s; width: 100%; }
        .btn-filter:hover { transform: translateY(-2px); color: white; box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3); }

        /* Table Styling */
        .content-card { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .custom-table th { font-weight: 600; color: #546e7a; border-bottom: 2px solid #f0f0f0; padding: 15px; }
        .custom-table td { vertical-align: middle; padding: 15px; color: #333; }
        
        .modal-header { border-bottom: 0; }
        .modal-footer { border-top: 0; }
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
                <a href="index.php" class="list-group-item list-group-item-action"><i class="fas fa-th-large"></i> Dashboard</a>
                <a href="doctors.php" class="list-group-item list-group-item-action"><i class="fas fa-user-md"></i> Doctors</a>
                <a href="schedule.php" class="list-group-item list-group-item-action"><i class="fas fa-clock"></i> Schedule</a>
                <a href="appointment.php" class="list-group-item list-group-item-action active"><i class="fas fa-calendar-check"></i> Appointments</a>
                <a href="patient.php" class="list-group-item list-group-item-action"><i class="fas fa-user-injured"></i> Patients</a>
                <a href="../logout.php" class="list-group-item list-group-item-action mt-5 text-danger"><i class="fas fa-sign-out-alt"></i> Log Out</a>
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
                    <div class="bg-light p-2 rounded"><img src="../img/calendar.svg" width="25px"></div>
                </div>
            </div>

            <div class="filter-card">
                <form action="" method="post">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold ms-2">Filter by Date</label>
                            <input type="date" name="sheduledate" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold ms-2">Filter by Doctor</label>
                            <select name="docid" class="form-select">
                                <option value="" disabled selected>Choose Doctor</option>
                                <?php 
                                    $list11 = $database->query("select * from doctor order by docname asc;");
                                    for ($y=0;$y<$list11->num_rows;$y++){
                                        $row00=$list11->fetch_assoc();
                                        $sn=$row00["docname"];
                                        $id00=$row00["docid"];
                                        echo "<option value=".$id00.">$sn</option>";
                                    };
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="submit" name="filter" value="Apply Filters" class="btn-filter shadow">
                        </div>
                    </div>
                </form>
            </div>

            <div class="content-card">
                
                <?php
                    // Logic to handle SQL Filters
                    $sqlpt1="";
                    if($_POST){
                        if(!empty($_POST["sheduledate"])){
                            $sheduledate=$_POST["sheduledate"];
                            $sqlpt1=" schedule.scheduledate='$sheduledate' ";
                        }
                        $sqlpt2="";
                        if(!empty($_POST["docid"])){
                            $docid=$_POST["docid"];
                            $sqlpt2=" doctor.docid=$docid ";
                        }
                        
                        $sqlmain= "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate,appointment.status from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid";
                        $sqllist=array($sqlpt1,$sqlpt2);
                        $sqlkeywords=array(" where "," and ");
                        $key2=0;
                        foreach($sqllist as $key){
                            if(!empty($key)){
                                $sqlmain.=$sqlkeywords[$key2].$key;
                                $key2++;
                            };
                        };
                    }else{
                        $sqlmain= "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate,appointment.status from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid order by schedule.scheduledate desc";
                    }
                    
                    $result= $database->query($sqlmain);
                ?>

                <h5 class="fw-bold text-secondary mb-4">All Appointments (<?php echo $result->num_rows; ?>)</h5>

                <div class="table-responsive">
                    <table class="table custom-table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Appt No.</th>
                                <th>Patient Name</th>
                                <th>Doctor</th>
                                <th>Session Title</th>
                                <th>Session Date & Time</th>
                                <th>Status</th>
                                <th class="text-center">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($result->num_rows==0){
                                    echo '<tr><td colspan="7" class="text-center py-5 text-muted">
                                        <img src="../img/notfound.svg" width="80px" class="mb-3"><br>
                                        No appointments found based on your filters.
                                    </td></tr>';
                                } else {
                                    while($row=$result->fetch_assoc()){
                                        $appoid=$row["appoid"];
                                        $title=$row["title"];
                                        $docname=$row["docname"];
                                        $scheduledate=$row["scheduledate"];
                                        $scheduletime=$row["scheduletime"];
                                        $pname=$row["pname"];
                                        $apponum=$row["apponum"];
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
                                            <td class="fw-bold text-primary text-center">'.$apponum.'</td>
                                            <td class="fw-bold">'.substr($pname,0,25).'</td>
                                            <td>'.substr($docname,0,25).'</td>
                                            <td>'.substr($title,0,15).'</td>
                                            <td>
                                                '.substr($scheduledate,0,10).' <br>
                                                <span class="badge bg-light text-dark border">'.substr($scheduletime,0,5).'</span>
                                            </td>
                                            <td>'.$status_badge.'</td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-2">';
                                                
                                                // Status Update Buttons
                                                if($status != 'confirmed') {
                                                    echo '<a href="?action=confirm&id='.$appoid.'" class="btn btn-sm btn-outline-success" title="Confirm Appointment"><i class="fas fa-check"></i></a>';
                                                }
                                                if($status != 'canceled') {
                                                    echo '<a href="?action=cancel&id='.$appoid.'" class="btn btn-sm btn-outline-warning" title="Cancel Appointment"><i class="fas fa-ban"></i></a>';
                                                }
                                                
                                                // Hard Delete Button (triggers modal)
                                                echo '<a href="?action=drop&id='.$appoid.'&name='.$pname.'&session='.$title.'&apponum='.$apponum.'" class="btn btn-sm btn-outline-danger" title="Delete Permanently"><i class="fas fa-trash-alt"></i></a>';

                                        echo '</div>
                                            </td>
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

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirm Permanent Deletion</h5>
                    <a href="appointment.php" class="btn-close btn-close-white"></a>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="fas fa-exclamation-triangle fa-4x text-danger mb-3"></i>
                    <h5 class="mb-3">Are you sure?</h5>
                    <p class="text-muted">
                        You are about to <b>permanently delete</b> Appointment No: <span id="modalAppNum" class="fw-bold text-dark"></span> from the database.<br>
                        Patient: <span id="modalPatient" class="fw-bold text-dark"></span><br>
                    </p>
                    <p class="text-danger small fw-bold">This action cannot be undone.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <a href="appointment.php" class="btn btn-light">No, Go Back</a>
                    <a href="#" id="confirmDeleteBtn" class="btn btn-danger shadow">Yes, Delete Permanently</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <?php
        if(isset($_GET['action']) && $_GET['action']=='drop'){
            $id = $_GET['id'];
            $name = $_GET['name'];
            $apponum = $_GET['apponum'];
            
            // Inject JS to open modal for permanent delete
            // Note: This routes to delete-appointment.php which executes the DELETE query
            echo "<script>
                $(document).ready(function(){
                    $('#modalAppNum').text('$apponum');
                    $('#modalPatient').text('$name');
                    $('#confirmDeleteBtn').attr('href', 'delete-appointment.php?id=$id');
                    $('#deleteModal').modal('show');
                });
            </script>";
        }
    ?>

</body>
</html>