<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DiagnomiX AI - Dashboard</title>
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
        
        .welcome-banner { background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); color: white; padding: 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 10px 20px rgba(13, 71, 161, 0.2); }
        
        .stat-card { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; height: 100%; transition: 0.3s; color: inherit; text-decoration: none; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .bg-blue-light { background: #e3f2fd; color: #0d47a1; }
        .bg-green-light { background: #e8f5e9; color: #2e7d32; }
        .bg-purple-light { background: #f3e5f5; color: #7b1fa2; }
        
        .table-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .custom-table th { font-weight: 600; color: #546e7a; border-bottom: 2px solid #f0f0f0; padding: 15px; }
        .custom-table td { vertical-align: middle; padding: 15px; color: #333; }
        
        .search-bar input { border-radius: 50px; border: 1px solid #e0e0e0; padding: 8px 20px; width: 300px; background-color: #f8f9fa; }
    </style>
</head>
<body>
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
    
    include("../connection.php");
    $sqlmain= "select * from patient where pemail=?";
    $stmt = $database->prepare($sqlmain);
    $stmt->bind_param("s",$useremail);
    $stmt->execute();
    $userrow = $stmt->get_result();
    $userfetch=$userrow->fetch_assoc();
    $userid= $userfetch["pid"];
    $username=$userfetch["pname"];
    ?>

    <div class="d-flex" id="wrapper">
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">DiagnomiX AI</div>
            <div class="user-profile">
                <img src="../img/user.png" class="user-img" alt="Patient">
                <h6 class="mb-0 text-truncate" style="max-width: 200px; margin: 0 auto;"><?php echo substr($username,0,13).'..'; ?></h6>
                <small class="text-white-50"><?php echo substr($useremail,0,22); ?></small>
            </div>
            <div class="list-group list-group-flush mt-3">
                <a href="index.php" class="list-group-item list-group-item-action active"><i class="fas fa-home"></i> Home</a>
                <a href="doctors.php" class="list-group-item list-group-item-action"><i class="fas fa-user-md"></i> Find Specialists</a>
                <a href="schedule.php" class="list-group-item list-group-item-action"><i class="fas fa-clock"></i> Scheduled Sessions</a>
                <a href="appointment.php" class="list-group-item list-group-item-action"><i class="fas fa-calendar-check"></i> My Bookings</a>
                <a href="settings.php" class="list-group-item list-group-item-action"><i class="fas fa-cog"></i> Settings</a>
                <a href="../logout.php" class="list-group-item list-group-item-action mt-5 text-danger"><i class="fas fa-sign-out-alt"></i> Log Out</a>
            </div>
        </div>

        <div id="page-content-wrapper">
            <div class="top-navbar">
                <h4 class="mb-0 fw-bold">Dashboard</h4>
                <div class="d-flex align-items-center">
                    <div class="text-end me-3">
                        <small class="text-muted d-block">Today's Date</small>
                        <span class="fw-bold">
                            <?php 
                                date_default_timezone_set('Asia/Kolkata');
                                $today = date('Y-m-d');
                                echo $today;
                                $patientrow = $database->query("select  * from  patient;");
                                $doctorrow = $database->query("select  * from  doctor;");
                                $appointmentrow = $database->query("select  * from  appointment where appodate>='$today';");
                                $schedulerow = $database->query("select  * from  schedule where scheduledate='$today';");
                            ?>
                        </span>
                    </div>
                    <div class="bg-light p-2 rounded"><img src="../img/calendar.svg" width="25px"></div>
                </div>
            </div>

            <div class="welcome-banner">
                <h2>Welcome, <?php echo $username ?>!</h2>
                <p>Track your past and future appointments history. Find expected arrival time of your doctor or medical consultant.<br>
                Jump to <b>"Find Specialists"</b> or view your <b>"Sessions"</b>.</p>
                
                <div class="mt-4">
                    <form action="schedule.php" method="post" class="d-flex" style="max-width: 500px;">
                        <input type="search" name="search" class="form-control rounded-pill me-2" placeholder="Search Doctor or Specialty..." list="doctors">
                        <datalist id="doctors">
                            <?php
                                $list11 = $database->query("select docname,docemail from doctor;");
                                while($row00=$list11->fetch_assoc()){
                                    echo "<option value='".$row00["docname"]."'>";
                                }
                            ?>
                        </datalist>
                        <button type="submit" class="btn btn-light rounded-pill px-4 text-primary fw-bold">Search</button>
                    </form>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div>
                            <h2 class="fw-bold mb-1"><?php echo $doctorrow->num_rows ?></h2>
                            <p class="text-muted mb-0">Specialists</p>
                        </div>
                        <div class="stat-icon bg-blue-light"><i class="fas fa-user-md"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div>
                            <h2 class="fw-bold mb-1"><?php echo $appointmentrow->num_rows ?></h2>
                            <p class="text-muted mb-0">New Bookings</p>
                        </div>
                        <div class="stat-icon bg-green-light"><i class="fas fa-calendar-check"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div>
                            <h2 class="fw-bold mb-1"><?php echo $schedulerow->num_rows ?></h2>
                            <p class="text-muted mb-0">Today's Sessions</p>
                        </div>
                        <div class="stat-icon bg-purple-light"><i class="fas fa-clock"></i></div>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <h5 class="fw-bold text-secondary mb-4">Your Upcoming Consultations</h5>
                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Appt. No</th>
                                <th>Session Title</th>
                                <th>Doctor</th>
                                <th>Scheduled Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $nextweek=date("Y-m-d",strtotime("+1 week"));
                                $sqlmain= "select * from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid  where  patient.pid=$userid  and schedule.scheduledate>='$today' order by schedule.scheduledate asc";
                                $result= $database->query($sqlmain);

                                if($result->num_rows==0){
                                    echo '<tr><td colspan="4" class="text-center py-5 text-muted"><img src="../img/notfound.svg" width="80px" class="mb-3"><br>Nothing to show here!</td></tr>';
                                } else {
                                    for ($x=0; $x<$result->num_rows;$x++){
                                        $row=$result->fetch_assoc();
                                        $apponum=$row["apponum"];
                                        $title=$row["title"];
                                        $docname=$row["docname"];
                                        $scheduledate=$row["scheduledate"];
                                        $scheduletime=$row["scheduletime"];
                                        echo '<tr>
                                            <td class="text-center fw-bold text-primary" style="font-size:1.2rem;">'.$apponum.'</td>
                                            <td>'.substr($title,0,30).'</td>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>