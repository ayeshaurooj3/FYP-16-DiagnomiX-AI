<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sessions | DiagnomiX AI</title>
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
        
        .search-bar input { border-radius: 50px; border: 1px solid #e0e0e0; padding: 8px 20px; width: 300px; background-color: #f8f9fa; }
        
        .table-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .custom-table th { font-weight: 600; color: #546e7a; border-bottom: 2px solid #f0f0f0; padding: 15px; }
        .custom-table td { vertical-align: middle; padding: 15px; color: #333; }
        
        .btn-book { background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); color: white; padding: 8px 25px; border-radius: 50px; text-decoration: none; border: none; transition: 0.3s; }
        .btn-book:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3); color: white; }
    </style>
</head>
<body>
    <?php
    session_start();
    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){ header("location: ../login.php"); } else { $useremail=$_SESSION["user"]; }
    }else{ header("location: ../login.php"); }
    include("../connection.php");
    $userrow = $database->query("select * from patient where pemail='$useremail'");
    $userfetch=$userrow->fetch_assoc();
    $userid= $userfetch["pid"];
    $username=$userfetch["pname"];
    date_default_timezone_set('Asia/Kolkata');
    $today = date('Y-m-d');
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
                <a href="index.php" class="list-group-item list-group-item-action"><i class="fas fa-home"></i> Home</a>
                <a href="doctors.php" class="list-group-item list-group-item-action"><i class="fas fa-user-md"></i> Find Specialists</a>
                <a href="schedule.php" class="list-group-item list-group-item-action active"><i class="fas fa-clock"></i> Scheduled Sessions</a>
                <a href="appointment.php" class="list-group-item list-group-item-action"><i class="fas fa-calendar-check"></i> My Bookings</a>
                <a href="settings.php" class="list-group-item list-group-item-action"><i class="fas fa-cog"></i> Settings</a>
                <a href="../logout.php" class="list-group-item list-group-item-action mt-5 text-danger"><i class="fas fa-sign-out-alt"></i> Log Out</a>
            </div>
        </div>

        <div id="page-content-wrapper">
            <div class="top-navbar">
                <div class="d-flex align-items-center">
                    <h4 class="mb-0 fw-bold">Scheduled Sessions</h4>
                </div>
                
                <div class="d-flex align-items-center">
                    <form action="" method="post" class="search-bar me-4">
                        <input type="search" name="search" placeholder="Search Doctor, Session or Date..." list="doctors" value="<?php echo isset($_POST['search']) ? $_POST['search'] : ''; ?>">
                        <datalist id="doctors">
                            <?php
                                $list11 = $database->query("select DISTINCT * from doctor;");
                                $list12 = $database->query("select DISTINCT * from schedule GROUP BY title;");
                                while($row00=$list11->fetch_assoc()){ echo "<option value='".$row00["docname"]."'>"; }
                                while($row00=$list12->fetch_assoc()){ echo "<option value='".$row00["title"]."'>"; }
                            ?>
                        </datalist>
                        <input type="Submit" value="Search" class="btn btn-primary rounded-pill btn-sm px-3 ms-2">
                    </form>
                    
                    <div class="text-end me-3">
                        <small class="text-muted d-block">Today's Date</small>
                        <span class="fw-bold"><?php echo $today; ?></span>
                    </div>
                    <div class="bg-light p-2 rounded"><img src="../img/calendar.svg" width="25px"></div>
                </div>
            </div>

            <div class="table-container">
                <?php
                    $sqlmain= "select * from schedule inner join doctor on schedule.docid=doctor.docid where schedule.scheduledate>='$today' order by schedule.scheduledate asc";
                    $insertkey="";
                    $q='';
                    $searchtype="All";
                    if($_POST){
                        if(!empty($_POST["search"])){
                            $keyword=$_POST["search"];
                            $sqlmain= "select * from schedule inner join doctor on schedule.docid=doctor.docid where schedule.scheduledate>='$today' and (doctor.docname='$keyword' or doctor.docname like '$keyword%' or schedule.title='$keyword' or schedule.title like '$keyword%' or schedule.scheduledate like '$keyword%' or schedule.scheduledate like '%$keyword' or schedule.scheduledate like '%$keyword%' or schedule.scheduledate='$keyword' )  order by schedule.scheduledate asc";
                            $insertkey=$keyword;
                            $searchtype="Search Result : ";
                            $q='"';
                        }
                    }
                    $result= $database->query($sqlmain);
                ?>
                <h5 class="fw-bold text-secondary mb-4"><?php echo $searchtype." Sessions (".$result->num_rows.")"; ?> <?php echo $q.$insertkey.$q ; ?></h5>
                
                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th>Session Title</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($result->num_rows==0){
                                    echo '<tr><td colspan="4" class="text-center py-5 text-muted">No sessions found matching your search.</td></tr>';
                                } else {
                                    for ($x=0; $x<($result->num_rows);$x++){
                                        $row=$result->fetch_assoc();
                                        $scheduleid=$row["scheduleid"];
                                        $title=$row["title"];
                                        $docname=$row["docname"];
                                        $scheduledate=$row["scheduledate"];
                                        $scheduletime=$row["scheduletime"];
                                        
                                        echo '<tr>
                                            <td class="fw-bold text-primary">'.substr($title,0,25).'</td>
                                            <td>'.substr($docname,0,30).'</td>
                                            <td>'.$scheduledate.' <span class="badge bg-light text-dark">'.substr($scheduletime,0,5).'</span></td>
                                            <td class="text-center">
                                                <a href="booking.php?id='.$scheduleid.'" class="btn-book">Book Now</a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>