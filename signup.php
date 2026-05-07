<?php
// PHP LOGIC MUST BE AT THE VERY TOP
session_start();

$_SESSION["user"]="";
$_SESSION["usertype"]="";

// Set the new timezone
date_default_timezone_set('Asia/Karachi');
$date = date('Y-m-d');

$_SESSION["date"]=$date;

if($_POST){

    $_SESSION["personal"]=array(
        'fname'=>$_POST['fname'],
        'lname'=>$_POST['lname'],
        'address'=>$_POST['address'],
        'nic'=>$_POST['nic'],
        'dob'=>$_POST['dob']
    );

    // print_r($_SESSION["personal"]); // Removed to prevent header errors
    header("location: create-account.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | DiagnomiX AI</title>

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

        /* --- Signup Card --- */
        .signup-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }

        .signup-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            width: 100%;
            max-width: 600px;
        }

        .signup-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .signup-header h2 {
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

        .btn-next {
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

        .btn-next:hover {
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
            background-color: var(--dark-blue);
            color: rgba(255,255,255,0.7);
            padding: 60px 0;
            margin-top: auto;
            font-size: 1.1rem;
        }
        
        footer h5 {
            color: white;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: 0.3s;
        }

        footer a:hover {
            color: var(--secondary-color);
            padding-left: 5px;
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
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-3 rounded-pill px-4" href="signup.php" style="font-weight: 500;">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="signup-container">
        <div class="signup-card" data-aos="zoom-in">
            <div class="signup-header">
                <h2>Create Account</h2>
                <p class="text-muted">Enter your personal details to get started</p>
            </div>

            <form action="" method="POST">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fname" class="form-label">First Name</label>
                        <input type="text" name="fname" class="form-control" placeholder="First Name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="lname" class="form-label">Last Name</label>
                        <input type="text" name="lname" class="form-control" placeholder="Last Name" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" placeholder="123 Medical Lane, Lahore" required>
                </div>

                <div class="mb-3">
                    <label for="nic" class="form-label">CNIC / ID Number</label>
                    <input type="text" name="nic" class="form-control" placeholder="00000-0000000-0" required>
                </div>

                <div class="mb-4">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control" required>
                </div>

                <div class="row gx-3">
                    <div class="col-6">
                        <input type="reset" value="Reset" class="btn-reset">
                    </div>
                    <div class="col-6">
                        <input type="submit" value="Next" class="btn-next shadow">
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
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>DiagnomiX AI</h5>
                    <p>
                        Pioneering the future of healthcare through advanced Artificial Intelligence. 
                        We provide accurate, real-time analysis of medical imaging to assist professionals in early disease diagnosis.
                    </p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook-f me-3"></i></a>
                        <a href="#"><i class="fab fa-twitter me-3"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in me-3"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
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
                
                <div class="col-lg-2 mb-4">
                    <h5>Legal</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#">Terms of Use</a></li>
                        <li class="mb-2"><a href="#">Disclaimer</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom text-center mt-4 border-top pt-4" style="border-color: rgba(255,255,255,0.1) !important;">
                <p class="mb-0">&copy; 2025 <b>DiagnomiX AI</b>. All Rights Reserved. <br> <span class="text-muted small">Powered by Deep Learning & Medical Intelligence.</span></p>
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