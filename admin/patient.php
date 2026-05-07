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
date_default_timezone_set('Asia/Karachi'); // Synced timezone
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients | DiagnomiX AI</title>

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

        .list-group-item i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        .user-profile {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 10px;
        }
        
        .user-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 2px solid var(--secondary-color);
            margin-bottom: 10px;
        }

        /* Page Content */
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

        /* Table Container */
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

        .custom-table th {
            font-weight: 600;
            color: #546e7a;
            border-bottom: 2px solid #f0f0f0;
            background-color: #fff;
        }
        
        .custom-table td {
            vertical-align: middle;
            padding: 15px 10px;
            color: var(--text-dark);
        }

        .btn-action {
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        /* Modal Styling Fixes */
        .modal-header {
            background-color: var(--primary-color);
            color: white;
        }
        .modal-title { font-weight: 600; }
        .btn-close { filter: invert(1); }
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
                <a href="schedule.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-clock"></i> Schedule
                </a>
                <a href="appointment.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-calendar-check"></i> Appointments
                </a>
                <a href="patient.php" class="list-group-item list-group-item-action active">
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
                    <h4 class="mb-0 fw-bold">Patients</h4>
                </div>
                
                <div class="d-flex align-items-center">
                    <form action="" method="post" class="search-bar me-4">
                        <input type="search" name="search" placeholder="Search Patient Name or Email" list="patient_list">
                        <button type="submit" class="btn btn-primary rounded-pill btn-sm ms-2 px-3">Search</button>
                        
                        <?php
                            echo '<datalist id="patient_list">';
                            $list11 = $database->query("select pname,pemail from patient;");
                            for ($y=0;$y<$list11->num_rows;$y++){
                                $row00=$list11->fetch_assoc();
                                $d=$row00["pname"];
                                $c=$row00["pemail"];
                                echo "<option value='$d'>";
                                echo "<option value='$c'>";
                            };
                            echo '</datalist>';
                        ?>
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
                
                <?php
                    // Secure Search Logic
                    if($_POST){
                        $keyword = $_POST["search"];
                        $search_term = "%" . $keyword . "%";
                        
                        $stmt = $database->prepare("SELECT * FROM patient WHERE pemail = ? OR pname = ? OR pname LIKE ?");
                        $stmt->bind_param("sss", $keyword, $keyword, $search_term);
                        $stmt->execute();
                        $result = $stmt->get_result();
                    }else{
                        $sqlmain= "select * from patient order by pid desc";
                        $result= $database->query($sqlmain);
                    }
                ?>

                <div class="table-header">
                    <h5 class="text-primary">All Patients List <span class="badge bg-light text-dark ms-2"><?php echo $result->num_rows; ?></span></h5>
                    <a href="patient.php" class="btn btn-outline-primary btn-sm rounded-pill"><i class="fas fa-sync-alt me-1"></i> Reset</a>
                </div>

                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>NIC</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>DOB</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($result->num_rows==0){
                                    echo '<tr>
                                    <td colspan="6" class="text-center py-5">
                                        <img src="../img/notfound.svg" width="100px" class="mb-3 opacity-50">
                                        <p class="text-muted fw-bold">No patients found matching your search.</p>
                                    </td>
                                    </tr>';
                                }
                                else{
                                    while($row=$result->fetch_assoc()){
                                        $pid=$row["pid"];
                                        $name=$row["pname"];
                                        $email=$row["pemail"];
                                        $nic=$row["pnic"];
                                        $dob=$row["pdob"];
                                        $tel=$row["ptel"];
                                        
                                        echo '<tr>
                                            <td class="fw-bold text-dark">'.substr($name,0,35).'</td>
                                            <td>'.substr($nic,0,12).'</td>
                                            <td>'.substr($tel,0,10).'</td>
                                            <td>'.substr($email,0,20).'</td>
                                            <td>'.substr($dob,0,10).'</td>
                                            <td class="text-center">
                                                <a href="?action=view&id='.$pid.'" class="btn btn-outline-info btn-action">
                                                    <i class="fas fa-eye me-1"></i> View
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

    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <?php 
                if($_GET && $_GET['action'] == 'view'){
                    $id = $_GET["id"];
                    // Secure View Logic
                    $stmt = $database->prepare("SELECT * FROM patient WHERE pid = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $row = $result->fetch_assoc();

                    if($row){
                        $name=$row["pname"];
                        $email=$row["pemail"];
                        $nic=$row["pnic"];
                        $dob=$row["pdob"];
                        $tele=$row["ptel"];
                        $address=$row["paddress"];
                ?>
                <div class="modal-header">
                    <h5 class="modal-title">Patient Details</h5>
                    <a href="patient.php" class="btn-close"></a>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div class="bg-light rounded-circle d-inline-flex p-3 mb-2">
                             <i class="fas fa-user-injured fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold mb-0"><?php echo $name; ?></h5>
                        <small class="text-muted">ID: P-<?php echo $id; ?></small>
                    </div>
                    
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-muted">Email</span>
                            <span class="fw-bold text-dark"><?php echo $email; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-muted">NIC Number</span>
                            <span class="fw-bold text-dark"><?php echo $nic; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-muted">Phone</span>
                            <span class="fw-bold text-dark"><?php echo $tele; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-muted">Date of Birth</span>
                            <span class="fw-bold text-dark"><?php echo $dob; ?></span>
                        </li>
                         <li class="list-group-item">
                            <span class="text-muted d-block mb-1">Address</span>
                            <span class="fw-bold text-dark"><?php echo $address; ?></span>
                        </li>
                    </ul>
                </div>
                <div class="modal-footer bg-light">
                    <a href="patient.php" class="btn btn-secondary rounded-pill px-4">Close</a>
                </div>
                <?php 
                    }
                } 
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if(isset($_GET['action']) && $_GET['action'] == 'view') : ?>
    <script>
        var myModal = new bootstrap.Modal(document.getElementById('viewModal'), {
            keyboard: false
        });
        myModal.show();
    </script>
    <?php endif; ?>

</body>
</html>