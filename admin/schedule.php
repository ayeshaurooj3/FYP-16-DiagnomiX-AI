<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
    }
}else{
    header("location: ../login.php");
}

include("../connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Manager | DiagnomiX AI</title>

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

        /* Filter Card */
        .filter-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .form-control, .form-select {
            border-radius: 50px;
            background-color: #f8f9fa;
            border: 1px solid #e0e0e0;
            padding: 10px 20px;
        }

        .btn-filter {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 500;
            transition: transform 0.2s;
            width: 100%;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3);
        }

        /* Content Card & Table */
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .btn-add-session {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 500;
            transition: transform 0.2s;
        }

        .btn-add-session:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3);
        }

        .custom-table th {
            font-weight: 600;
            color: #546e7a;
            border-bottom: 2px solid #f0f0f0;
            padding: 15px;
        }
        
        .custom-table td {
            vertical-align: middle;
            padding: 15px;
            color: #333;
        }

        .btn-action {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.85rem;
            text-decoration: none;
            margin-right: 5px;
        }

        .btn-view { background-color: #e3f2fd; color: var(--primary-color); }
        .btn-view:hover { background-color: var(--primary-color); color: white; }
        
        .btn-delete { background-color: #ffebee; color: #c62828; }
        .btn-delete:hover { background-color: #c62828; color: white; }

        .modal-header {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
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
                <a href="index.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                <a href="doctors.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-md"></i> Doctors
                </a>
                <a href="schedule.php" class="list-group-item list-group-item-action active">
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
                    <h4 class="mb-0 fw-bold">Schedule Manager</h4>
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
                                    while($row00=$list11->fetch_assoc()){
                                        echo "<option value='".$row00["docid"]."'>".$row00["docname"]."</option>";
                                    }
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-secondary">All Sessions</h5>
                    <button type="button" class="btn btn-add-session" data-bs-toggle="modal" data-bs-target="#addSessionModal">
                        <i class="fas fa-plus me-2"></i> Create Session
                    </button>
                </div>

                <?php
                    // SQL Filter Logic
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
                        $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid ";
                        $sqllist=array($sqlpt1,$sqlpt2);
                        $sqlkeywords=array(" where "," and ");
                        $key2=0;
                        foreach($sqllist as $key){
                            if(!empty($key)){
                                $sqlmain.=$sqlkeywords[$key2].$key;
                                $key2++;
                            }
                        }
                    } else {
                        $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid order by schedule.scheduledate desc";
                    }
                    
                    $result= $database->query($sqlmain);
                ?>

                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Session Title</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Max Booking</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($result->num_rows==0){
                                    echo '<tr><td colspan="5" class="text-center py-5 text-muted">
                                        <img src="../img/notfound.svg" width="80px" class="mb-3"><br>
                                        No sessions found.
                                    </td></tr>';
                                } else {
                                    while($row=$result->fetch_assoc()){
                                        $scheduleid=$row["scheduleid"];
                                        $title=$row["title"];
                                        $docname=$row["docname"];
                                        $scheduledate=$row["scheduledate"];
                                        $scheduletime=$row["scheduletime"];
                                        $nop=$row["nop"];
                                        
                                        echo '<tr>
                                            <td class="fw-bold text-primary">'.substr($title,0,30).'</td>
                                            <td>'.substr($docname,0,20).'</td>
                                            <td>
                                                '.substr($scheduledate,0,10).' 
                                                <span class="badge bg-light text-dark border ms-1">'.substr($scheduletime,0,5).'</span>
                                            </td>
                                            <td>'.$nop.'</td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="?action=view&id='.$scheduleid.'" class="btn-action btn-view"><i class="fas fa-eye"></i> View</a>
                                                    <a href="?action=drop&id='.$scheduleid.'&name='.$title.'" class="btn-action btn-delete"><i class="fas fa-trash"></i></a>
                                                </div>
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

    <div class="modal fade" id="addSessionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Session</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="add-session.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Session Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Heart Checkup Camp" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Doctor</label>
                            <select name="docid" class="form-select" required>
                                <option value="" disabled selected>Choose Doctor</option>
                                <?php
                                    $list11 = $database->query("select * from doctor order by docname asc;");
                                    // Reset pointer if needed, or query again
                                    // For safety, re-query or store in array previously. Re-querying here for simplicity.
                                    $list11 = $database->query("select * from doctor order by docname asc;"); 
                                    while($row00=$list11->fetch_assoc()){
                                        echo "<option value='".$row00["docid"]."'>".$row00["docname"]."</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Max Patients</label>
                            <input type="number" name="nop" class="form-control" min="1" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" name="date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Time</label>
                                <input type="time" name="time" class="form-control" required>
                            </div>
                        </div>
                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-add-session shadow">Create Session</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php
    if($_GET){
        $id = $_GET["id"];
        $action = $_GET["action"];

        if($action == 'drop'){
            $nameget = $_GET["name"];
            echo '
            <div class="modal fade show" id="deleteModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Confirm Cancellation</h5>
                            <a href="schedule.php" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body text-center p-4">
                            <i class="fas fa-exclamation-circle fa-4x text-danger mb-3"></i>
                            <p>Are you sure you want to delete session:<br><strong>'.$nameget.'</strong>?</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <a href="schedule.php" class="btn btn-light">No</a>
                            <a href="delete-session.php?id='.$id.'" class="btn btn-danger">Yes, Delete</a>
                        </div>
                    </div>
                </div>
            </div>';
        }
        elseif($action == 'view'){
            // Get Session Details
            $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid where schedule.scheduleid=$id";
            $result= $database->query($sqlmain);
            $row=$result->fetch_assoc();
            $docname=$row["docname"];
            $title=$row["title"];
            $scheduledate=$row["scheduledate"];
            $scheduletime=$row["scheduletime"];
            $nop=$row['nop'];

            // Get Patients for this session
            $sqlmain12= "select * from appointment inner join patient on patient.pid=appointment.pid inner join schedule on schedule.scheduleid=appointment.scheduleid where schedule.scheduleid=$id;";
            $result12= $database->query($sqlmain12);

            echo '
            <div class="modal fade show" id="viewModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Session Details</h5>
                            <a href="schedule.php" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body p-4">
                            <div class="card mb-4 border-0 bg-light">
                                <div class="card-body">
                                    <h5 class="fw-bold text-primary">'.$title.'</h5>
                                    <div class="row mt-3">
                                        <div class="col-md-6"><p class="mb-1"><strong>Doctor:</strong> '.$docname.'</p></div>
                                        <div class="col-md-6"><p class="mb-1"><strong>Date:</strong> '.$scheduledate.' at '.$scheduletime.'</p></div>
                                    </div>
                                    <p class="mb-0 mt-2"><strong>Occupancy:</strong> '.$result12->num_rows.' / '.$nop.' patients</p>
                                </div>
                            </div>

                            <h6 class="fw-bold mb-3">Registered Patients</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Patient ID</th>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Appt No.</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
                                        if($result12->num_rows==0){
                                            echo '<tr><td colspan="4" class="text-center text-muted">No patients registered yet.</td></tr>';
                                        } else {
                                            while($row12=$result12->fetch_assoc()){
                                                echo '<tr>
                                                    <td>'.$row12["pid"].'</td>
                                                    <td>'.$row12["pname"].'</td>
                                                    <td>'.$row12["ptel"].'</td>
                                                    <td class="text-center fw-bold">'.$row12["apponum"].'</td>
                                                </tr>';
                                            }
                                        }
            echo '                  </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="schedule.php" class="btn btn-secondary">Close</a>
                        </div>
                    </div>
                </div>
            </div>';
        }
        elseif($action == 'session-added'){
            echo '<script>alert("Session Created Successfully!"); window.location.href="schedule.php";</script>';
        }
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>