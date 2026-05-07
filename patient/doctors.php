<?php
session_start();

// 1. Session Check
if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'p') {
        header("location: ../login.php");
    } else {
        $useremail = $_SESSION["user"];
    }
} else {
    header("location: ../login.php");
}

// 2. Database Connection & User Info
include("../connection.php");
$userrow = $database->query("select * from patient where pemail='$useremail'");
$userfetch = $userrow->fetch_assoc();
$userid = $userfetch["pid"];
$username = $userfetch["pname"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Doctors | DiagnomiX AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --primary-color: #0d47a1; --secondary-color: #00bcd4; --light-bg: #f4f7f6; --text-dark: #2c3e50; --sidebar-width: 250px; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--light-bg); overflow-x: hidden; }
        
        /* Sidebar */
        #sidebar-wrapper { min-height: 100vh; width: var(--sidebar-width); margin-left: 0; background: linear-gradient(180deg, #0a2540 0%, #0d47a1 100%); color: white; position: fixed; z-index: 1000; }
        .sidebar-heading { padding: 1.5rem 1.25rem; font-size: 1.5rem; font-weight: 700; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        
        /* Sidebar Links - Targeted to Sidebar Only */
        #sidebar-wrapper .list-group-item { background: transparent; color: rgba(255,255,255,0.8); border: none; padding: 15px 25px; font-weight: 500; transition: 0.3s; }
        #sidebar-wrapper .list-group-item:hover, #sidebar-wrapper .list-group-item.active { background: rgba(255,255,255,0.1); color: #fff; border-left: 4px solid var(--secondary-color); }
        #sidebar-wrapper .list-group-item i { margin-right: 15px; width: 20px; text-align: center; }
        
        .user-profile { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 10px; }
        .user-img { width: 60px; height: 60px; border-radius: 50%; border: 2px solid var(--secondary-color); margin-bottom: 10px; }
        
        /* Content */
        #page-content-wrapper { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 20px; }
        .top-navbar { background: white; padding: 15px 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        .search-bar input { border-radius: 50px; border: 1px solid #e0e0e0; padding: 8px 20px; width: 300px; background-color: #f8f9fa; }
        
        .table-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .custom-table th { font-weight: 600; color: #546e7a; border-bottom: 2px solid #f0f0f0; padding: 15px; }
        .custom-table td { vertical-align: middle; padding: 15px; color: #333; }
        
        /* Buttons */
        .btn-view { background-color: #e3f2fd; color: var(--primary-color); padding: 5px 15px; border-radius: 5px; font-size: 0.85rem; text-decoration: none; transition: 0.2s; border: none; }
        .btn-view:hover { background-color: var(--primary-color); color: white; }
        
        .btn-session { background-color: #e8f5e9; color: #2e7d32; padding: 5px 15px; border-radius: 5px; font-size: 0.85rem; text-decoration: none; transition: 0.2s; border: none; }
        .btn-session:hover { background-color: #2e7d32; color: white; }
        
        /* Modal Styles */
        .modal-header { background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); color: white; }
        .btn-close { filter: invert(1); }
        
        /* *** FIX: Ensure Modal List Items are Visible *** */
        .modal-body .list-group-item {
            color: var(--text-dark) !important;
            background-color: #fff !important;
            border: 1px solid rgba(0,0,0,0.125);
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
                <a href="index.php" class="list-group-item list-group-item-action"><i class="fas fa-home"></i> Home</a>
                <a href="doctors.php" class="list-group-item list-group-item-action active"><i class="fas fa-user-md"></i> Find Specialists</a>
                <a href="schedule.php" class="list-group-item list-group-item-action"><i class="fas fa-clock"></i> Scheduled Sessions</a>
                <a href="appointment.php" class="list-group-item list-group-item-action"><i class="fas fa-calendar-check"></i> My Appointments</a>
                <a href="settings.php" class="list-group-item list-group-item-action"><i class="fas fa-cog"></i> Settings</a>
                <a href="../logout.php" class="list-group-item list-group-item-action mt-5 text-danger"><i class="fas fa-sign-out-alt"></i> Log Out</a>
            </div>
        </div>

        <div id="page-content-wrapper">
            
            <div class="top-navbar">
                <div class="d-flex align-items-center">
                    <h4 class="mb-0 fw-bold">Find Specialists</h4>
                </div>
                
                <div class="d-flex align-items-center">
                    <form action="" method="post" class="search-bar me-4">
                        <input type="search" name="search" placeholder="Search Specialist Name or Email" list="doctors" value="<?php echo isset($_POST['search']) ? $_POST['search'] : ''; ?>">
                        <datalist id="doctors">
                            <?php
                                $list11 = $database->query("select docname,docemail from doctor;");
                                while($row00=$list11->fetch_assoc()){
                                    echo "<option value='".$row00["docname"]."'>";
                                    echo "<option value='".$row00["docemail"]."'>";
                                }
                            ?>
                        </datalist>
                        <input type="Submit" value="Search" class="btn btn-primary rounded-pill btn-sm px-3 ms-2">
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

            <div class="table-container">
                <?php
                    if($_POST){
                        $keyword = $_POST["search"];
                        $sqlmain = "select * from doctor where docemail='$keyword' or docname='$keyword' or docname like '$keyword%' or docname like '%$keyword' or docname like '%$keyword%'";
                    } else {
                        $sqlmain = "select * from doctor order by docid desc";
                    }
                    $result = $database->query($sqlmain);
                ?>

                <h5 class="fw-bold text-secondary mb-4">DiagnomiX Medical Specialists (<?php echo $result->num_rows; ?>)</h5>
                
                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Specialist Name</th>
                                <th>Email</th>
                                <th>Specialties</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($result->num_rows==0){
                                    echo '<tr><td colspan="4" class="text-center py-5 text-muted">
                                        <img src="../img/notfound.svg" width="80px" class="mb-3"><br>
                                        No specialists found.<br>
                                        <a href="doctors.php" class="btn btn-sm btn-primary mt-2 rounded-pill">Show All</a>
                                    </td></tr>';
                                } else {
                                    for ($x=0; $x<$result->num_rows; $x++){
                                        $row = $result->fetch_assoc();
                                        $docid = $row["docid"];
                                        $name = $row["docname"];
                                        $email = $row["docemail"];
                                        $spe = $row["specialties"];
                                        
                                        $spcil_res = $database->query("select sname from specialties where id='$spe'");
                                        $spcil_array = $spcil_res->fetch_assoc();
                                        $spcil_name = $spcil_array["sname"];
                                        
                                        echo '<tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle p-2 me-3 text-primary fw-bold text-center" style="width:40px;height:40px;line-height:24px;">
                                                        '.substr($name,0,1).'
                                                    </div>
                                                    <span class="fw-bold">'.substr($name,0,30).'</span>
                                                </div>
                                            </td>
                                            <td>'.substr($email,0,20).'</td>
                                            <td><span class="badge bg-light text-primary">'.substr($spcil_name,0,20).'</span></td>
                                            <td class="text-center">
                                                <a href="?action=view&id='.$docid.'" class="btn-view me-2">
                                                    <i class="fas fa-eye me-1"></i> View
                                                </a>
                                                <a href="?action=session&id='.$docid.'&name='.$name.'" class="btn-session">
                                                    <i class="fas fa-calendar-alt me-1"></i> Book
                                                </a>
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
    if($_GET){
        $id = $_GET["id"];
        $action = $_GET["action"];
        
        if($action == 'view'){
            $sqlmain = "SELECT * FROM doctor WHERE docid='$id'";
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
            <div class="modal fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Specialist Details</h5>
                            <a href="doctors.php" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body p-4">
                            <div class="text-center mb-4">
                                <div class="bg-light rounded-circle mx-auto p-3 mb-2 text-primary fw-bold display-4" style="width:80px;height:80px; display:flex; align-items:center; justify-content:center;">
                                    '.substr($name,0,1).'
                                </div>
                                <h5 class="fw-bold">'.$name.'</h5>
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
        elseif($action == 'session'){
            $name = $_GET["name"];
            echo '
            <div class="modal fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Book Session</h5>
                            <a href="doctors.php" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body text-center p-4">
                            <i class="fas fa-calendar-check fa-4x text-primary mb-3"></i>
                            <p>Do you want to view all available sessions for <br><strong>'.$name.'</strong>?</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <form action="schedule.php" method="post">
                                <input type="hidden" name="search" value="'.$name.'">
                                <button type="submit" class="btn btn-primary px-4">Yes, Show Sessions</button>
                            </form>
                            <a href="doctors.php" class="btn btn-light">Cancel</a>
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