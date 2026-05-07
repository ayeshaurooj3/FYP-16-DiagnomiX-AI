<?php
session_start();

$_SESSION["user"]="";
$_SESSION["usertype"]="";

// Set the new timezone
date_default_timezone_set('Asia/Karachi');
$date = date('Y-m-d');

$_SESSION["date"]=$date;

// import database
include("connection.php");

$error = ''; // Initialize error variable

if($_POST){

    $email=$_POST['useremail'];
    $password=$_POST['userpassword'];
    
    // Default error message
    $error='<div class="alert alert-danger" role="alert">Error</div>';

    $result= $database->query("select * from webuser where email='$email'");
    if($result->num_rows==1){
        $utype=$result->fetch_assoc()['usertype'];
        if ($utype=='p'){
            $checker = $database->query("select * from patient where pemail='$email' and ppassword='$password'");
            if ($checker->num_rows==1){
                // Patient dashbord
                $_SESSION['user']=$email;
                $_SESSION['usertype']='p';
                header('location: patient/index.php');
                exit(); // Always exit after header redirect
            }else{
                $error='<div class="alert alert-danger text-center" role="alert">Wrong credentials: Invalid email or password</div>';
            }

        }elseif($utype=='a'){
            $checker = $database->query("select * from admin where aemail='$email' and apassword='$password'");
            if ($checker->num_rows==1){
                // Admin dashbord
                $_SESSION['user']=$email;
                $_SESSION['usertype']='a';
                header('location: admin/index.php');
                exit();
            }else{
                $error='<div class="alert alert-danger text-center" role="alert">Wrong credentials: Invalid email or password</div>';
            }

        }elseif($utype=='d'){
            $checker = $database->query("select * from doctor where docemail='$email' and docpassword='$password'");
            if ($checker->num_rows==1){
                // Doctor dashbord
                $_SESSION['user']=$email;
                $_SESSION['usertype']='d';
                header('location: doctor/index.php');
                exit();
            }else{
                $error='<div class="alert alert-danger text-center" role="alert">Wrong credentials: Invalid email or password</div>';
            }
        }
        
    }else{
        $error='<div class="alert alert-danger text-center" role="alert">We cannot find an account for this email.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | DiagnomiX AI</title>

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
            --dark-blue: #0a2540;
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

        h1, h2, h3, h4, .navbar-brand { font-family: 'Poppins', sans-serif; }

        /* --- Navigation --- */
        nav { background: linear-gradient(90deg, #0a2540 0%, #0d47a1 100%); box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 1rem 1rem !important; }
        nav .navbar-brand { color: #fff !important; font-weight: 700; font-size: 26px; letter-spacing: 0.5px; }
        nav .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 500; font-size: 18px; margin-left: 20px; transition: color 0.3s; }
        nav .nav-link:hover, nav .nav-link.active { color: #fff !important; }

        .dropdown-menu .dropdown-item { font-size: 16px; color: var(--text-dark) !important; padding: 10px 20px; }
        .dropdown-menu .dropdown-item:hover { background-color: var(--secondary-color); color: white !important; }

        /* --- Login Card --- */
        .login-container { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 0; }
        .login-card { background: white; padding: 40px; border-radius: 15px; box-shadow: var(--card-shadow); width: 100%; max-width: 500px; }
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header h2 { font-weight: 700; color: var(--primary-color); }
        
        .form-control { border-radius: 8px; padding: 12px; border: 1px solid #ced4da; margin-bottom: 20px; }
        .form-control:focus { border-color: var(--secondary-color); box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25); }

        .btn-login { background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); border: none; color: white; font-weight: 600; padding: 12px; border-radius: 50px; width: 100%; font-size: 1.1rem; transition: transform 0.2s; }
        .btn-login:hover { transform: translateY(-2px); color: white; box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3); }

        .hover-link { color: var(--secondary-color); text-decoration: none; font-weight: 500; }
        .hover-link:hover { text-decoration: underline; }

        /* --- Footer --- */
        footer { background-color: var(--dark-blue); color: rgba(255,255,255,0.7); padding: 60px 0; margin-top: auto; font-size: 1.1rem; }
        footer h5 { color: white; font-weight: 600; margin-bottom: 1.5rem; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; transition: 0.3s; }
        footer a:hover { color: var(--secondary-color); padding-left: 5px; }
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
                    <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:5000">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="diseaseDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Disease Detection
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="diseaseDropdown">
                            <li><a class="dropdown-item" href="http://127.0.0.1:5000/covid">Covid-19</a></li>
                            <li><a class="dropdown-item" href="http://127.0.0.1:5000/braintumor">Brain Tumor</a></li>
                            <li><a class="dropdown-item" href="http://127.0.0.1:5000/alzheimer">Alzheimer</a></li>
                            <li><a class="dropdown-item" href="http://127.0.0.1:5000/pneumonia">Pneumonia</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link active" href="login.php">Login</a></li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-3 rounded-pill px-4" href="signup.php" style="font-weight: 500;">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="login-container">
        <div class="login-card" data-aos="zoom-in">
            <div class="login-header">
                <h2>Welcome Back</h2>
                <p class="text-muted">Login with your details to continue</p>
            </div>

            <form action="" method="POST">
                
                <div class="mb-3">
                    <label for="useremail" class="form-label fw-bold text-secondary">Email</label>
                    <input type="email" name="useremail" id="useremail" class="form-control" placeholder="Email Address" required>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="userpassword" class="form-label fw-bold text-secondary mb-0">Password</label>
                        <a href="forgot-password.php" class="hover-link" style="font-size: 0.9rem;">Forgot Password?</a>
                    </div>
                    <input type="password" name="userpassword" id="userpassword" class="form-control" placeholder="Password" required>
                </div>

                <?php 
                    if(!empty($error)){
                        echo $error;
                    }
                ?>

                <div class="mb-3 mt-3">
                    <input type="submit" value="Login" class="btn-login shadow">
                </div>

                <div class="text-center mt-4">
                    <p class="mb-0">Don't have an account?</p>
                    <a href="signup.php" class="hover-link">Sign Up</a>
                </div>

            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>DiagnomiX AI</h5>
                    <p>Pioneering the future of healthcare through advanced Artificial Intelligence. We provide accurate, real-time analysis of medical imaging to assist professionals in early disease diagnosis.</p>
                </div>
                <div class="col-lg-2 offset-lg-1 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="http://127.0.0.1:5000">Home</a></li>
                        <li class="mb-2"><a href="http://127.0.0.1:5000/covid">Covid Detection</a></li>
                        <li class="mb-2"><a href="http://127.0.0.1:5000/braintumor">Brain Tumor</a></li>
                        <li class="mb-2"><a href="http://127.0.0.1:5000/alzheimer">Alzheimer</a></li>
                        <li class="mb-2"><a href="http://127.0.0.1:5000/pneumonia">Pneumonia</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-info"></i> Superior University, Lahore</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2 text-info"></i> support@diagnomix.ai</li>
                        <li class="mb-2"><i class="fas fa-phone-alt me-2 text-info"></i> +92 42 111 00 00</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom text-center mt-4 border-top pt-4" style="border-color: rgba(255,255,255,0.1) !important;">
                <p class="mb-0">&copy; 2025 <b>DiagnomiX AI</b>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({duration: 800, once: true});</script>
</body>
</html>