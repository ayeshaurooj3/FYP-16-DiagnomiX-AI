<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
    }
}else{
    header("location: ../login.php");
}

// Import database
include("../connection.php");
date_default_timezone_set('Asia/Karachi');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors | DiagnomiX AI</title>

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

        /* --- SIDEBAR STYLING --- */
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

        /* FIXED: Targeted these styles only to #sidebar-wrapper so they don't affect Modals */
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

        /* --- PAGE CONTENT --- */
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
            width: 350px;
            background-color: #f8f9fa;
        }

        /* Content Container */
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            min-height: 80vh;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* Table Styling */
        .custom-table th {
            font-weight: 600;
            color: #546e7a;
            border-bottom: 2px solid #f0f0f0;
            padding: 15px;
        }
        
        .custom-table td {
            vertical-align: middle;
            padding: 15px;
            color: var(--text-dark);
        }

        .btn-action {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-right: 5px;
            border: none;
            transition: 0.3s;
        }

        .btn-edit { background-color: #e3f2fd; color: var(--primary-color); }
        .btn-edit:hover { background-color: var(--primary-color); color: white; }
        
        .btn-view { background-color: #e8f5e9; color: #2e7d32; }
        .btn-view:hover { background-color: #2e7d32; color: white; }

        .btn-delete { background-color: #ffebee; color: #c62828; }
        .btn-delete:hover { background-color: #c62828; color: white; }

        /* Modal Styles */
        .modal-header {
            background: var(--primary-color);
            color: white;
        }
        .btn-close { filter: invert(1); }
        
        /* Modal List Items Fix */
        .modal-body .list-group-item {
            color: #333 !important; /* Force dark text for modal list */
            border-color: #f0f0f0;
        }

        .btn-add-new {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            box-shadow: 0 4px 10px rgba(13, 71, 161, 0.2);
        }
        .btn-add-new:hover { color: white; transform: translateY(-2px); }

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
                <a href="doctors.php" class="list-group-item list-group-item-action active">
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
                    <h4 class="mb-0 fw-bold">Doctor Management</h4>
                </div>
                
                <div class="d-flex align-items-center">
                    <form action="" method="post" class="search-bar me-4">
                        <input type="search" name="search" placeholder="Search by Name or Email..." value="<?php echo isset($_POST['search']) ? $_POST['search'] : ''; ?>">
                    </form>
                    
                    <div class="text-end me-3">
                        <small class="text-muted d-block">Today's Date</small>
                        <span class="fw-bold">
                            <?php echo date('Y-m-d'); ?>
                        </span>
                    </div>
                    <div class="bg-light p-2 rounded">
                        <img src="../img/calendar.svg" width="25px">
                    </div>
                </div>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h5 class="text-primary fw-bold">All Doctors List</h5>
                    <button type="button" class="btn btn-add-new" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                        <i class="fas fa-plus me-2"></i> Add New Doctor
                    </button>
                </div>

                <?php
                    // Secure Search Logic with JOIN for Specialty Name
                    if(isset($_POST['search']) && !empty($_POST['search'])){
                        $keyword = $_POST['search'];
                        $search_term = "%" . $keyword . "%";
                        
                        $stmt = $database->prepare("SELECT doctor.*, specialties.sname FROM doctor LEFT JOIN specialties ON doctor.specialties = specialties.id WHERE docemail LIKE ? OR docname LIKE ? ORDER BY docid DESC");
                        $stmt->bind_param("ss", $search_term, $search_term);
                    } else {
                        $stmt = $database->prepare("SELECT doctor.*, specialties.sname FROM doctor LEFT JOIN specialties ON doctor.specialties = specialties.id ORDER BY docid DESC");
                    }
                    
                    $stmt->execute();
                    $result = $stmt->get_result();
                ?>

                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Doctor Name</th>
                                <th>Email</th>
                                <th>Specialty</th>
                                <th>Telephone</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($result->num_rows==0){
                                    echo '<tr><td colspan="5" class="text-center py-5 text-muted">
                                        <img src="../img/notfound.svg" width="100px" class="mb-3 opacity-50"><br>
                                        <p>No doctors found.</p>
                                    </td></tr>';
                                } else {
                                    while($row=$result->fetch_assoc()){
                                        $docid = $row["docid"];
                                        $name = $row["docname"];
                                        $email = $row["docemail"];
                                        $spe_name = $row["sname"];
                                        $tel = $row["doctel"];
                                        
                                        echo '<tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle p-2 me-3 text-primary fw-bold text-center" style="width:40px;height:40px; line-height:24px;">
                                                        '.substr($name,0,1).'
                                                    </div>
                                                    <span class="fw-bold">'.substr($name,0,30).'</span>
                                                </div>
                                            </td>
                                            <td>'.$email.'</td>
                                            <td><span class="badge bg-light text-primary">'.$spe_name.'</span></td>
                                            <td>'.$tel.'</td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center">
                                                    <a href="?action=edit&id='.$docid.'" class="btn-action btn-edit"><i class="fas fa-edit"></i></a>
                                                    <a href="?action=view&id='.$docid.'" class="btn-action btn-view"><i class="fas fa-eye"></i></a>
                                                    <a href="?action=drop&id='.$docid.'&name='.$name.'" class="btn-action btn-delete"><i class="fas fa-trash"></i></a>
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

    <div class="modal fade" id="addDoctorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Doctor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="add-new.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" required placeholder="Dr. Name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIC Number</label>
                                <input type="text" name="nic" class="form-control" required placeholder="00000-0000000-0">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Telephone</label>
                                <input type="tel" name="Tele" class="form-control" required placeholder="0300-0000000">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Specialty</label>
                                <select name="spec" class="form-select" required>
                                    <option value="" disabled selected>Select Specialty</option>
                                    <?php
                                        $list11 = $database->query("select * from specialties order by sname asc;");
                                        while($row00=$list11->fetch_assoc()){
                                            echo "<option value='".$row00["id"]."'>".$row00["sname"]."</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required placeholder="doctor@example.com">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="cpassword" class="form-control" required>
                            </div>
                        </div>
                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-add-new">Add Doctor</button>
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
            <div class="modal fade show" id="actionModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Confirm Deletion</h5>
                            <a href="doctors.php" class="btn-close"></a>
                        </div>
                        <div class="modal-body text-center p-4">
                            <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                            <p>Are you sure you want to delete <br><strong>'.$nameget.'</strong>?</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <a href="doctors.php" class="btn btn-light">Cancel</a>
                            <a href="delete-doctor.php?id='.$id.'" class="btn btn-danger">Yes, Delete</a>
                        </div>
                    </div>
                </div>
            </div>';
        } 
        elseif($action == 'view'){
            // Secure Prepared Statement
            $stmt = $database->prepare("SELECT doctor.*, specialties.sname FROM doctor LEFT JOIN specialties ON doctor.specialties = specialties.id WHERE docid = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            
            $name = $row["docname"];
            $email = $row["docemail"];
            $spe_name = $row["sname"];
            $nic = $row['docnic'];
            $tele = $row['doctel'];

            echo '
            <div class="modal fade show" id="actionModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Doctor Details</h5>
                            <a href="doctors.php" class="btn-close"></a>
                        </div>
                        <div class="modal-body p-4">
                            <div class="text-center mb-4">
                                <div class="bg-light rounded-circle mx-auto p-3 mb-2 text-primary fw-bold display-4" style="width:80px;height:80px; display:flex; align-items:center; justify-content:center;">
                                    '.substr($name,0,1).'
                                </div>
                                <h5 class="fw-bold text-dark">'.$name.'</h5>
                                <span class="badge bg-info text-dark">'.$spe_name.'</span>
                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between"><span>Email:</span> <strong class="text-dark">'.$email.'</strong></li>
                                <li class="list-group-item d-flex justify-content-between"><span>Phone:</span> <strong class="text-dark">'.$tele.'</strong></li>
                                <li class="list-group-item d-flex justify-content-between"><span>NIC:</span> <strong class="text-dark">'.$nic.'</strong></li>
                                <li class="list-group-item d-flex justify-content-between"><span>ID:</span> <strong class="text-dark">D-'.$id.'</strong></li>
                            </ul>
                        </div>
                        <div class="modal-footer">
                            <a href="doctors.php" class="btn btn-secondary">Close</a>
                        </div>
                    </div>
                </div>
            </div>';
        }
        elseif($action == 'edit'){
            // Secure Prepared Statement
            $stmt = $database->prepare("SELECT * FROM doctor WHERE docid = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            $name = $row["docname"];
            $email = $row["docemail"];
            $spe = $row["specialties"];
            $nic = $row['docnic'];
            $tele = $row['doctel'];

            echo '
            <div class="modal fade show" id="actionModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Doctor</h5>
                            <a href="doctors.php" class="btn-close"></a>
                        </div>
                        <div class="modal-body p-4">
                            <form action="edit-doc.php" method="POST">
                                <input type="hidden" value="'.$id.'" name="id00">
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
                                        <label class="form-label">Phone</label>
                                        <input type="tel" name="Tele" class="form-control" value="'.$tele.'" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">New Password (Optional)</label>
                                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" name="cpassword" class="form-control" placeholder="Confirm">
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>';
        }
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php
    if(isset($_GET["error"])){
        $err = $_GET["error"];
        $msg = "";
        $type = "success";
        
        if($err == '1'){ $msg = "Email already exists!"; $type="danger"; }
        elseif($err == '2'){ $msg = "Password Mismatch!"; $type="warning"; }
        elseif($err == '4'){ $msg = "Doctor Added Successfully!"; }
        elseif($err == '3'){ $msg = "Record Deleted Successfully!"; }
        elseif($err == '0'){ $msg = "Doctor Updated Successfully!"; }
        
        if($msg != ""){
            echo '
            <div class="position-fixed top-0 start-50 translate-middle-x mt-4" style="z-index: 1060;">
                <div class="alert alert-'.$type.' alert-dismissible fade show shadow" role="alert">
                    '.$msg.'
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>';
        }
    }
    ?>

</body>
</html>