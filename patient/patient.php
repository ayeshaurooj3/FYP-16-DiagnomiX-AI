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
$userrow = $database->query("select * from patient where pemail='$useremail'");
$userfetch=$userrow->fetch_assoc();
$userid= $userfetch["pid"];
$username=$userfetch["pname"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | DiagnomiX AI</title>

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

        #sidebar-wrapper .list-group-item {
            background-color: transparent;
            color: rgba(255,255,255,0.8);
            border: none;
            padding: 15px 25px;
            font-weight: 500;
            transition: all 0.3s;
        }

        #sidebar-wrapper .list-group-item:hover, 
        #sidebar-wrapper .list-group-item.active {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
            border-left: 4px solid var(--secondary-color);
        }

        #sidebar-wrapper .list-group-item i { margin-right: 15px; width: 20px; text-align: center; }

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

        /* Profile Card */
        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
        }

        .profile-header-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-color: #e3f2fd;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 20px;
            font-weight: bold;
        }

        .profile-info-list {
            text-align: left;
            margin-top: 30px;
        }

        .profile-info-item {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
        }

        .profile-info-item:last-child { border-bottom: none; }
        .profile-label { color: #7f8c8d; font-weight: 500; }
        .profile-value { color: #2c3e50; font-weight: 600; }

        .btn-edit-profile {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 50px;
            transition: transform 0.2s;
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
        }

        .btn-edit-profile:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3);
        }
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
                <a href="index.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="doctors.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-md"></i> Find Specialists
                </a>
                <a href="schedule.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-clock"></i> Scheduled Sessions
                </a>
                <a href="appointment.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-calendar-check"></i> My Bookings
                </a>
                <a href="patient.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-user-circle"></i> My Profile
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
                    <h4 class="mb-0 fw-bold">My Profile</h4>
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

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="profile-card">
                        <div class="profile-header-img">
                            <?php echo substr($username,0,1); ?>
                        </div>
                        <h3 class="fw-bold"><?php echo $username; ?></h3>
                        <p class="text-muted mb-4"><?php echo $useremail; ?></p>
                        
                        <div class="profile-info-list">
                            <div class="profile-info-item">
                                <span class="profile-label">Patient ID</span>
                                <span class="profile-value">P-<?php echo $userid; ?></span>
                            </div>
                            <div class="profile-info-item">
                                <span class="profile-label">National ID (NIC)</span>
                                <span class="profile-value"><?php echo $userfetch["pnic"]; ?></span>
                            </div>
                            <div class="profile-info-item">
                                <span class="profile-label">Phone Number</span>
                                <span class="profile-value"><?php echo $userfetch["ptel"]; ?></span>
                            </div>
                            <div class="profile-info-item">
                                <span class="profile-label">Date of Birth</span>
                                <span class="profile-value"><?php echo $userfetch["pdob"]; ?></span>
                            </div>
                            <div class="profile-info-item">
                                <span class="profile-label">Address</span>
                                <span class="profile-value"><?php echo $userfetch["paddress"]; ?></span>
                            </div>
                        </div>

                        <a href="settings.php?action=edit&id=<?php echo $userid ?>&error=0" class="btn-edit-profile">
                            <i class="fas fa-edit me-2"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>