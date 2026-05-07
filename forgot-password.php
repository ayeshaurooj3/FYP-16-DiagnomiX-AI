<?php
session_start();
include("connection.php");

$error = '';

if($_POST){
    $email = $_POST['useremail'];
    
    // Check if the email exists in webuser table
    $result = $database->query("SELECT * FROM webuser WHERE email='$email'");
    
    if($result->num_rows == 1){
        // Email found, store it in session and move to reset step
        $_SESSION['reset_email'] = $email;
        header("location: reset-password.php");
        exit();
    } else {
        $error = '<div class="alert alert-danger text-center" role="alert">No account associated with this email address.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | DiagnomiX AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --primary-color: #0d47a1; --secondary-color: #00bcd4; --light-bg: #f4f7f6; --text-dark: #2c3e50; --dark-blue: #0a2540;}
        body { font-family: 'Roboto', sans-serif; background-color: var(--light-bg); display: flex; flex-direction: column; min-height: 100vh; }
        nav { background: linear-gradient(90deg, #0a2540 0%, #0d47a1 100%); padding: 1rem !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar-brand { color: #fff !important; font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 26px; }
        
        .login-container { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 0; }
        .login-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 500px; }
        
        .form-control { border-radius: 8px; padding: 12px; }
        .form-control:focus { border-color: var(--secondary-color); box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25); }
        
        .btn-login { background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); border: none; color: white; font-weight: 600; padding: 12px; border-radius: 50px; width: 100%; transition: transform 0.2s; }
        .btn-login:hover { transform: translateY(-2px); color: white; box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3); }
        .hover-link { color: var(--secondary-color); text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">DiagnomiX AI</a>
        </div>
    </nav>

    <div class="login-container">
        <div class="login-card">
            <div class="text-center mb-4">
                <i class="fas fa-lock fa-3x mb-3" style="color: var(--primary-color);"></i>
                <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--primary-color);">Forgot Password?</h2>
                <p class="text-muted">Enter your registered email address to reset your password.</p>
            </div>

            <form action="" method="POST">
                <div class="mb-4">
                    <label for="useremail" class="form-label fw-bold text-secondary">Email Address</label>
                    <input type="email" name="useremail" id="useremail" class="form-control" placeholder="Enter your email" required>
                </div>

                <?php if(!empty($error)) { echo $error; } ?>

                <div class="mb-3">
                    <input type="submit" value="Verify Email" class="btn-login shadow">
                </div>

                <div class="text-center mt-3">
                    <a href="login.php" class="hover-link"><i class="fas fa-arrow-left me-1"></i> Back to Login</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>