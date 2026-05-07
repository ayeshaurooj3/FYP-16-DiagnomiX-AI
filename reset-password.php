<?php
session_start();
include("connection.php");

$error = '';
$success = '';

// Check if the user went through forgot-password.php first
if(!isset($_SESSION['reset_email'])){
    header("location: forgot-password.php");
    exit();
}

$email = $_SESSION['reset_email'];

if($_POST){
    $new_password = $_POST['newpassword'];
    $confirm_password = $_POST['cpassword'];
    
    if($new_password === $confirm_password){
        
        // Find which table the user belongs to
        $result = $database->query("SELECT usertype FROM webuser WHERE email='$email'");
        $utype = $result->fetch_assoc()['usertype'];

        // Update the password in the appropriate table
        if($utype == 'p'){
            $database->query("UPDATE patient SET ppassword='$new_password' WHERE pemail='$email'");
        } elseif($utype == 'd'){
            $database->query("UPDATE doctor SET docpassword='$new_password' WHERE docemail='$email'");
        } elseif($utype == 'a'){
            $database->query("UPDATE admin SET apassword='$new_password' WHERE aemail='$email'");
        }

        // Clear the reset session variable
        unset($_SESSION['reset_email']);
        
        $success = "Password successfully reset! You can now login.";
        
    } else {
        $error = '<div class="alert alert-danger text-center" role="alert">Passwords do not match. Try again.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | DiagnomiX AI</title>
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
        
        .form-control { border-radius: 8px; padding: 12px; margin-bottom: 20px;}
        .form-control:focus { border-color: var(--secondary-color); box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25); }
        
        .btn-login { background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); border: none; color: white; font-weight: 600; padding: 12px; border-radius: 50px; width: 100%; transition: transform 0.2s; }
        .btn-login:hover { transform: translateY(-2px); color: white; box-shadow: 0 5px 15px rgba(13, 71, 161, 0.3); }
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
            
            <?php if(!empty($success)): ?>
                <div class="text-center">
                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                    <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700;">Success!</h3>
                    <p class="text-muted mb-4"><?php echo $success; ?></p>
                    <a href="login.php" class="btn btn-login shadow">Proceed to Login</a>
                </div>
            <?php else: ?>
                <div class="text-center mb-4">
                    <i class="fas fa-key fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--primary-color);">Create New Password</h2>
                    <p class="text-muted">Enter a new secure password for <b><?php echo htmlspecialchars($email); ?></b></p>
                </div>

                <form action="" method="POST">
                    <div>
                        <label class="form-label fw-bold text-secondary">New Password</label>
                        <input type="password" name="newpassword" class="form-control" placeholder="Enter new password" required>
                    </div>

                    <div>
                        <label class="form-label fw-bold text-secondary">Confirm Password</label>
                        <input type="password" name="cpassword" class="form-control" placeholder="Confirm new password" required>
                    </div>

                    <?php if(!empty($error)) { echo $error; } ?>

                    <div class="mt-2">
                        <input type="submit" value="Reset Password" class="btn-login shadow">
                    </div>
                </form>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>