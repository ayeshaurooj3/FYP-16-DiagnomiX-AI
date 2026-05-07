<?php
// PHP LOGIC MUST BE AT THE VERY TOP
session_start();

// Ensure session variables are initialized to avoid warnings
if(!isset($_SESSION["user"])) $_SESSION["user"]="";
if(!isset($_SESSION["usertype"])) $_SESSION["usertype"]="";

// Set timezone
date_default_timezone_set('Asia/Karachi');
$_SESSION["date"] = date('Y-m-d');

// Import database connection
include("connection.php");

$error = ''; // Initialize error variable

if($_POST){

    // Retrieve personal details from session (set in signup.php)
    // Check if session keys exist to avoid undefined index warnings
    $fname = $_SESSION['personal']['fname'] ?? '';
    $lname = $_SESSION['personal']['lname'] ?? '';
    $name = $fname . " " . $lname;
    $address = $_SESSION['personal']['address'] ?? '';
    $nic = $_SESSION['personal']['nic'] ?? '';
    $dob = $_SESSION['personal']['dob'] ?? '';

    // Get form data
    $email = $_POST['newemail'];
    $tele = $_POST['tele'];
    $newpassword = $_POST['newpassword'];
    $cpassword = $_POST['cpassword'];
    
    if ($newpassword == $cpassword){
        // Check if email already exists
        $result = $database->query("select * from webuser where email='$email';");
        
        if($result->num_rows == 1){
            $error = '<div class="alert alert-danger text-center" role="alert">An account with this email already exists.</div>';
        } else {
            // Insert into patient table
            $sql1 = "insert into patient(pemail, pname, ppassword, paddress, pnic, pdob, ptel) values('$email','$name','$newpassword','$address','$nic','$dob','$tele');";
            $database->query($sql1);
            
            // Insert into webuser table
            $sql2 = "insert into webuser values('$email','p')";
            $database->query($sql2);

            // Set session variables
            $_SESSION["user"] = $email;
            $_SESSION["usertype"] = "p";
            $_SESSION["username"] = $fname;

            // Redirect to patient dashboard
            header('Location: patient/index.php');
            exit();
        }
        
    } else {
        $error = '<div class="alert alert-danger text-center" role="alert">Passwords do not match! Please try again.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | DiagnomiX AI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

    <style>
        :root {
            --primary-color: #0d47a1; 
            --secondary-color: #00bcd4; 
            --light-bg: #f4f7f6;
            --text-dark: #2c3e50;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-dark);
            font-size: 16px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3, h4, .navbar-brand {
            font-family: 'Poppins', sans-serif;
        }

        /* --- Navigation --- */
        nav {
            background: linear-gradient(90deg, #0a2540 0%, #0d47a1 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 1rem !important;
        }

        nav .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            font-size: 26px;
            letter-spacing: 0.5px;
        }

        nav .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            font-size: 18px;
            margin-left: 20px;
            transition: color 0.3s;
        }

        nav .nav-link:hover, nav .nav-link.active {
            color: #fff !important;
        }

        /* Dropdown Styles */
        .dropdown-menu .dropdown-item {
            font-size: 16px;
            color: var(--text-dark) !important;
            padding: 10px 20px;
        }
        
        .dropdown-menu .dropdown-item:hover {
            background-color: var(--secondary-color);
            color: white !important;
        }

        /* --- Account Card --- */
        .account-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }

        .account-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            width: 100%;
            max-width: 550px;
        }

        .account-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .account-header h2 {
            font-weight: 700;
            color: var(--primary-color);
        }

        .form-label {
            font-weight: 500;
            color: #546e7a;
            margin-bottom: 5px;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #ced4da;
            margin-bottom: 15px;
        }

        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25);
        }

        .btn-register {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 1.1rem;
            transition: transform 0.2s;
            width: 100%;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3);
        }

        .btn-reset {
            background-color: #e0e0e0;
            color: #333;
            border: none;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 1.1rem;
            transition: background 0.2s;
            width: 100%;
        }

        .btn-reset:hover {
            background-color: #d5d5d5;
        }

        .hover-link {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        .hover-link:hover {
            text-decoration: underline;
        }

        /* --- Footer --- */
        footer {
            background-color: #0a2540;
            color: rgba(255,255,255,0.7);
            padding: 30px 0;
            margin-top: auto;
            font-size: 1rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">DiagnomiX AI</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="diseaseDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Disease Detection
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="diseaseDropdown">
                            <li><a class="dropdown-item" href="/covid">Covid-19</a></li>
                            <li><a class="dropdown-item" href="/braintumor">Brain Tumor</a></li>
                            <li><a class="dropdown-item" href="/alzheimer">Alzheimer</a></li>
                            <li><a class="dropdown-item" href="/pneumonia">Pneumonia</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-3 rounded-pill px-4" href="signup.php" style="font-weight: 500;">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="account-container">
        <div class="account-card" data-aos="fade-up">
            <div class="account-header">
                <h2>Finalize Account</h2>
                <p class="text-muted">Create your secure login credentials</p>
            </div>

            <form action="" method="POST">
                
                <div class="mb-3">
                    <label for="newemail" class="form-label">Email Address</label>
                    <input type="email" name="newemail" id="newemail" class="form-control" placeholder="Email Address" required>
                </div>

                <div class="mb-3">
                    <label for="tele" class="form-label">Mobile Number</label>
                    <input type="tel" name="tele" id="tele" class="form-control" placeholder="03001234567" pattern="[0-9]{11}" required>
                </div>

                <div class="mb-3">
                    <label for="newpassword" class="form-label">Create Password</label>
                    <input type="password" name="newpassword" id="newpassword" class="form-control" placeholder="New Password" required>
                </div>

                <div class="mb-4">
                    <label for="cpassword" class="form-label">Confirm Password</label>
                    <input type="password" name="cpassword" id="cpassword" class="form-control" placeholder="Confirm Password" required>
                </div>

                <?php 
                    if(!empty($error)){
                        echo $error;
                    }
                ?>

                <div class="row gx-3">
                    <div class="col-6">
                        <input type="reset" value="Reset" class="btn-reset">
                    </div>
                    <div class="col-6">
                        <input type="submit" value="Sign Up" class="btn-register shadow">
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="mb-0">Already have an account?</p>
                    <a href="login.php" class="hover-link">Login Here</a>
                </div>

            </form>
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <div class="row">
                <div class="col-12">
                    <h5>DiagnomiX AI</h5>
                    <p class="small text-muted mb-0">
                        &copy; 2025 DiagnomiX AI. Powered by Deep Learning & Medical Intelligence.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>