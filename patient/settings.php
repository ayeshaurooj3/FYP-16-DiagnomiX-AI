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
    <title>Settings | DiagnomiX AI</title>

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

        /* Settings Cards */
        .settings-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 100%;
            transition: transform 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .settings-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            color: inherit;
        }

        .settings-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 20px;
        }

        .bg-icon-blue { background-color: #e3f2fd; color: #0d47a1; }
        .bg-icon-green { background-color: #e8f5e9; color: #2e7d32; }
        .bg-icon-red { background-color: #ffebee; color: #c62828; }

        .modal-header {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .modal-body .list-group-item {
            color: var(--text-dark) !important;
            background-color: #fff !important;
            border: 1px solid rgba(0,0,0,0.125);
        }

        .form-control { border-radius: 50px; padding: 10px 20px; border: 1px solid #ddd; }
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
                <a href="settings.php" class="list-group-item list-group-item-action active">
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
                    <h4 class="mb-0 fw-bold">Settings</h4>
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

            <div class="row g-4">
                
                <div class="col-md-4">
                    <a href="?action=edit&id=<?php echo $userid ?>&error=0" class="settings-card">
                        <div class="settings-icon bg-icon-blue">
                            <i class="fas fa-user-cog"></i>
                        </div>
                        <h4 class="fw-bold">Account Settings</h4>
                        <p class="text-muted">Edit your personal details & change password.</p>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="?action=view&id=<?php echo $userid ?>" class="settings-card">
                        <div class="settings-icon bg-icon-green">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h4 class="fw-bold">View Details</h4>
                        <p class="text-muted">View your current account information.</p>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="?action=drop&id=<?php echo $userid.'&name='.$username ?>" class="settings-card">
                        <div class="settings-icon bg-icon-red">
                            <i class="fas fa-user-times"></i>
                        </div>
                        <h4 class="fw-bold text-danger">Delete Account</h4>
                        <p class="text-muted">Permanently delete your account.</p>
                    </a>
                </div>

            </div>
        </div>
    </div>

    <?php
    if(isset($_GET["id"]) && isset($_GET["action"])){
        $id = $_GET["id"];
        $action = $_GET["action"];

        if($action == 'view'){
            $sqlmain= "select * from patient where pid='$id'";
            $result= $database->query($sqlmain);
            $row=$result->fetch_assoc();
            $name=$row["pname"];
            $email=$row["pemail"];
            $address=$row["paddress"];
            $dob=$row["pdob"];
            $nic=$row['pnic'];
            $tele=$row['ptel'];

            echo '
            <div class="modal fade show" id="viewModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Account Details</h5>
                            <a href="settings.php" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body p-4">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between"><span>Name:</span> <strong>'.$name.'</strong></li>
                                <li class="list-group-item d-flex justify-content-between"><span>Email:</span> <strong>'.$email.'</strong></li>
                                <li class="list-group-item d-flex justify-content-between"><span>NIC:</span> <strong>'.$nic.'</strong></li>
                                <li class="list-group-item d-flex justify-content-between"><span>Phone:</span> <strong>'.$tele.'</strong></li>
                                <li class="list-group-item d-flex justify-content-between"><span>Address:</span> <strong>'.$address.'</strong></li>
                                <li class="list-group-item d-flex justify-content-between"><span>DOB:</span> <strong>'.$dob.'</strong></li>
                            </ul>
                        </div>
                        <div class="modal-footer">
                            <a href="settings.php" class="btn btn-secondary">Close</a>
                        </div>
                    </div>
                </div>
            </div>';
        }
        elseif($action == 'edit'){
            $sqlmain= "select * from patient where pid='$id'";
            $result= $database->query($sqlmain);
            $row=$result->fetch_assoc();
            $name=$row["pname"];
            $email=$row["pemail"];
            $address=$row["paddress"];
            $nic=$row['pnic'];
            $tele=$row['ptel'];

            $error_1=$_GET["error"];
            $error_msg = "";
            if($error_1 == '1'){ $error_msg = "Email already exists!"; }
            elseif($error_1 == '2'){ $error_msg = "Password mismatch!"; }

            echo '
            <div class="modal fade show" id="editModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Account</h5>
                            <a href="settings.php" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body p-4">
                            '.($error_msg ? '<div class="alert alert-danger text-center">'.$error_msg.'</div>' : '').'
                            <form action="edit-user.php" method="POST">
                                <input type="hidden" value="'.$id.'" name="id00">
                                <input type="hidden" name="oldemail" value="'.$email.'">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name" class="form-control" value="'.$name.'" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" value="'.$email.'" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">NIC</label>
                                        <input type="text" name="nic" class="form-control" value="'.$nic.'" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Telephone</label>
                                        <input type="tel" name="Tele" class="form-control" value="'.$tele.'" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control" value="'.$address.'" required>
                                </div>
                                <hr>
                                <h6 class="mb-3">Change Password (Optional)</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">New Password</label>
                                        <input type="password" name="password" class="form-control" placeholder="New Password">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Confirm Password</label>
                                        <input type="password" name="cpassword" class="form-control" placeholder="Confirm Password">
                                    </div>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary shadow">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>';
        }
        elseif($action == 'drop'){
            $nameget = $_GET["name"];
            echo '
            <div class="modal fade show" id="deleteModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Delete Account</h5>
                            <a href="settings.php" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body text-center p-4">
                            <i class="fas fa-exclamation-triangle fa-4x text-danger mb-3"></i>
                            <h5>Are you sure?</h5>
                            <p>You want to delete your account <strong>'.$nameget.'</strong>?<br>This action cannot be undone.</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <a href="settings.php" class="btn btn-light">Cancel</a>
                            <a href="delete-account.php?id='.$id.'" class="btn btn-danger">Yes, Delete My Account</a>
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