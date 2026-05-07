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

date_default_timezone_set('Asia/Karachi');
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Sessions | DiagnomiX AI</title>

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

        .custom-table th {
            font-weight: 600;
            color: #546e7a;
            border-bottom: 2px solid #f0f0f0;
            padding: 15px;
        }
        
        .custom-table td { vertical-align: middle; padding: 15px; color: #333; }

        .btn-book {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.2s;
            border: none;
        }

        .btn-book:hover { transform: translateY(-2px); color: white; box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3); }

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
                <img src="../img/user.png" class="user-img" alt="Patient">
                <h6 class="mb-0 text-truncate" style="max-width: 200px; margin: 0 auto;"><?php echo substr($username,0,13).'..'; ?></h6>
                <small class="text-white-50"><?php echo substr($useremail,0,22); ?></small>
            </div>
            <div class="list-group list-group-flush mt-3">
                <a href="index.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="doctors.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-md"></i> All Doctors
                </a>
                <a href="schedule.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-clock"></i> Scheduled Sessions
                </a>
                <a href="appointment.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-calendar-check"></i> My Bookings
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
                    <h4 class="mb-0 fw-bold">Available Sessions</h4>
                </div>
                <div class="d-flex align-items-center">
                    <form action="" method="post" class="search-bar me-4">
                        <input type="search" name="search" placeholder="Search Doctor, Session or Date..." list="doctors" value="<?php echo isset($_POST['search']) ? $_POST['search'] : ''; ?>">
                        <?php
                            echo '<datalist id="doctors">';
                            $list11 = $database->query("select DISTINCT * from doctor;");
                            $list12 = $database->query("select DISTINCT * from schedule GROUP BY title;");
                            while($row00=$list11->fetch_assoc()){ echo "<option value='".$row00["docname"]."'>"; }
                            while($row00=$list12->fetch_assoc()){ echo "<option value='".$row00["title"]."'>"; }
                            echo '</datalist>';
                        ?>
                    </form>
                    <div class="text-end me-3">
                        <small class="text-muted d-block">Today's Date</small>
                        <span class="fw-bold"><?php echo $today; ?></span>
                    </div>
                    <div class="bg-light p-2 rounded">
                        <img src="../img/calendar.svg" width="25px">
                    </div>
                </div>
            </div>

            <div class="content-card">
                <?php
                    $sqlmain = "select * from schedule inner join doctor on schedule.docid=doctor.docid where schedule.scheduledate>='$today' order by schedule.scheduledate asc";
                    if(isset($_POST["search"]) && !empty($_POST["search"])){
                        $search = $_POST["search"];
                        $sqlmain = "select * from schedule inner join doctor on schedule.docid=doctor.docid where schedule.scheduledate>='$today' and (doctor.docname like '%$search%' or schedule.title like '%$search%' or schedule.scheduledate like '%$search%') order by schedule.scheduledate asc";
                    }
                    $result = $database->query($sqlmain);
                ?>

                <h5 class="fw-bold text-secondary mb-4">Upcoming Sessions (<?php echo $result->num_rows; ?>)</h5>

                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Session Title</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($result->num_rows==0){
                                    echo '<tr><td colspan="4" class="text-center py-5 text-muted">
                                        <img src="../img/notfound.svg" width="80px" class="mb-3"><br>
                                        No sessions found matching your search.
                                    </td></tr>';
                                } else {
                                    while($row=$result->fetch_assoc()){
                                        $scheduleid = $row["scheduleid"];
                                        $title = $row["title"];
                                        $docname = $row["docname"];
                                        $scheduledate = $row["scheduledate"];
                                        $scheduletime = $row["scheduletime"];

                                        echo '<tr>
                                            <td class="fw-bold text-primary">'.substr($title,0,30).'</td>
                                            <td>'.substr($docname,0,25).'</td>
                                            <td>
                                                '.substr($scheduledate,0,10).' 
                                                <span class="badge bg-light text-dark border ms-1">'.substr($scheduletime,0,5).'</span>
                                            </td>
                                            <td>
                                                <a href="?action=booking&id='.$scheduleid.'" class="btn-book">
                                                    Book Now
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
    if(isset($_GET['id']) && isset($_GET['action']) && $_GET['action'] == 'booking'){
        $id = $_GET['id'];
        $sqlmain= "select * from schedule inner join doctor on schedule.docid=doctor.docid where schedule.scheduleid=$id";
        $result= $database->query($sqlmain);
        $row=$result->fetch_assoc();
        $scheduleid=$row["scheduleid"];
        $title=$row["title"];
        $docname=$row["docname"];
        $docemail=$row["docemail"];
        $scheduledate=$row["scheduledate"];
        $scheduletime=$row["scheduletime"];
        
        $sql2="select * from appointment where scheduleid=$id";
        $result12= $database->query($sql2);
        $apponum=($result12->num_rows)+1;

        echo '
        <div class="modal fade show" id="bookingModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Booking</h5>
                        <a href="schedule.php" class="btn-close btn-close-white"></a>
                    </div>
                    <div class="modal-body p-4">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold text-primary">'.$title.'</h4>
                            <p class="text-muted">Appointment Number: <span class="fw-bold fs-4 text-dark">'.$apponum.'</span></p>
                        </div>
                        
                        <div class="card bg-light border-0 mb-3">
                            <div class="card-body">
                                <p class="mb-1"><strong>Doctor:</strong> '.$docname.'</p>
                                <p class="mb-1"><strong>Date:</strong> '.$scheduledate.'</p>
                                <p class="mb-1"><strong>Time:</strong> '.$scheduletime.'</p>
                                <p class="mb-0"><strong>Fee:</strong> LKR 2,000.00</p>
                            </div>
                        </div>

                        <form action="booking-complete.php" method="post">
                            <input type="hidden" name="scheduleid" value="'.$scheduleid.'">
                            <input type="hidden" name="apponum" value="'.$apponum.'">
                            <input type="hidden" name="date" value="'.$today.'">
                            
                            <div class="d-grid gap-2">
                                <button type="submit" name="booknow" class="btn btn-primary shadow-sm py-2">Confirm Booking</button>
                                <a href="schedule.php" class="btn btn-light">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>';
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>