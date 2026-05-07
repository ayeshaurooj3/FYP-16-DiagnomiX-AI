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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Doctors | DiagnomiX AI</title>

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

        .search-bar input {
            border-radius: 50px;
            border: 1px solid #e0e0e0;
            padding: 8px 20px;
            width: 300px;
            background-color: #f8f9fa;
        }

        /* Content Card */
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        /* Table Styling */
        .custom-table th {
            font-weight: 600;
            color: #546e7a;
            border-bottom: 2px solid #f0f0f0;
            padding: 15px;
        }
        
        .custom-table td { vertical-align: middle; padding: 15px; color: #333; }

        .btn-view {
            background-color: #e3f2fd;
            color: var(--primary-color);
            padding: 6px 15px;
            border-radius: 5px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-view:hover { background-color: var(--primary-color); color: white; }

        /* Modal Header */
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
                <img src="../img/user.png" class="user-img" alt="Doctor">
                <h6 class="mb-0 text-truncate" style="max-width: 200px; margin: 0 auto;"><?php echo substr($username,0,13).'..'; ?></h6>
                <small class="text-white-50"><?php echo substr($useremail,0,22); ?></small>
            </div>
            <div class="list-group list-group-flush mt-3">
                <a href="index.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                <a href="appointment.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-calendar-check"></i> My Appointments
                </a>
                <a href="schedule.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-clock"></i> My Sessions
                </a>
                <a href="patient.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-injured"></i> My Patients
                </a>
                <a href="doctors.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-user-md"></i> All Doctors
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
                    <h4 class="mb-0 fw-bold">All Doctors</h4>
                </div>
                <div class="d-flex align-items-center">
                    <form action="" method="post" class="search-bar me-4">
                        <input type="search" name="search" placeholder="Search Doctor Name or Email..." value="<?php echo isset($_POST['search']) ? $_POST['search'] : ''; ?>">
                    </form>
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

            <div class="content-card">
                <?php
                    // Search Logic
                    $sqlmain = "select * from doctor order by docid desc";
                    if(isset($_POST['search']) && !empty($_POST['search'])){
                        $keyword = $_POST['search'];
                        $sqlmain = "select * from doctor where docemail='$keyword' or docname='$keyword' or docname like '$keyword%' or docname like '%$keyword%'";
                    }
                    $result = $database->query($sqlmain);
                ?>

                <h5 class="fw-bold text-secondary mb-4">Doctor List (<?php echo $result->num_rows; ?>)</h5>

                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Specialties</th>
                                <th>Events</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($result->num_rows==0){
                                    echo '<tr><td colspan="4" class="text-center py-5 text-muted">
                                        <img src="../img/notfound.svg" width="80px" class="mb-3"><br>
                                        No doctors found.
                                    </td></tr>';
                                } else {
                                    while($row=$result->fetch_assoc()){
                                        $docid = $row["docid"];
                                        $name = $row["docname"];
                                        $email = $row["docemail"];
                                        $spe = $row["specialties"];
                                        
                                        // Get Specialty Name
                                        $spcil_res = $database->query("select sname from specialties where id='$spe'");
                                        $spcil_array = $spcil_res->fetch_assoc();
                                        $spcil_name = $spcil_array["sname"];

                                        echo '<tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle p-2 me-3 text-primary fw-bold text-center" style="width:40px;height:40px;">
                                                        '.substr($name,0,1).'
                                                    </div>
                                                    <span class="fw-bold">'.substr($name,0,30).'</span>
                                                </div>
                                            </td>
                                            <td>'.substr($email,0,30).'</td>
                                            <td><span class="badge bg-light text-primary">'.substr($spcil_name,0,20).'</span></td>
                                            <td>
                                                <a href="?action=view&id='.$docid.'" class="btn-view"><i class="fas fa-eye me-1"></i> View</a>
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

    <?php
    if(isset($_GET["id"]) && isset($_GET["action"]) && $_GET["action"] == 'view'){
        $id = $_GET["id"];
        $sqlmain = "select * from doctor where docid='$id'";
        $result = $database->query($sqlmain);
        $row = $result->fetch_assoc();
        
        $name = $row["docname"];
        $email = $row["docemail"];
        $spe = $row["specialties"];
        $nic = $row['docnic'];
        $tele = $row['doctel'];
        
        $spcil_res = $database->query("select sname from specialties where id='$spe'");
        $spcil_array = $spcil_res->fetch_assoc();
        $spcil_name = $spcil_array["sname"];

        echo '
        <div class="modal fade show" id="viewModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Doctor Details</h5>
                        <a href="doctors.php" class="btn-close btn-close-white"></a>
                    </div>
                    <div class="modal-body p-4">
                        <div class="text-center mb-4">
                            <div class="bg-light rounded-circle mx-auto p-3 mb-2 text-primary fw-bold" style="width:80px;height:80px;font-size:2rem;display:flex;align-items:center;justify-content:center;">
                                '.substr($name,0,1).'
                            </div>
                            <h5>'.$name.'</h5>
                            <span class="badge bg-info text-dark">'.$spcil_name.'</span>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between"><span>Email:</span> <strong>'.$email.'</strong></li>
                            <li class="list-group-item d-flex justify-content-between"><span>Phone:</span> <strong>'.$tele.'</strong></li>
                            <li class="list-group-item d-flex justify-content-between"><span>NIC:</span> <strong>'.$nic.'</strong></li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <a href="doctors.php" class="btn btn-secondary">Close</a>
                    </div>
                </div>
            </div>
        </div>';
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>