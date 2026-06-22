<?php
session_start();
include("config.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgotpw.php"); 
    exit();
}

if (isset($_POST['submit'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    
    if (empty($new_password) || empty($confirm_password)) {
        echo "<div class='message'><p>Please fill in both fields.</p></div>";
    } elseif ($new_password !== $confirm_password) {
        echo "<div class='message'><p>Passwords do not match!</p></div>";
    } else {
        
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $email = $_SESSION['reset_email'];

        
        $query = mysqli_query($con, "UPDATE users SET Password='$hashed_password' WHERE Email='$email'");

        if ($query) {
            echo "<div class='message'><p>Password successfully updated!</p></div>";
            
            unset($_SESSION['reset_email']);
            echo '<a href="index.php"><button class="btn">Login Now</button></a>';
        } else {
            echo "<div class='message'><p>There was an error. Please try again later.</p></div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Reset Password</title>
</head>
<body>
    <div class="container">
        <div class="box form-box">
            <header>Reset Password</header>
            <form action="reset_password.php" method="post">
                <div class="field input">
                    <label for="new_password">New Password</label>
                    <input type="password" name="new_password" id="new_password" required>
                </div>

                <div class="field input">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" required>
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Reset Password" required>
                </div>
                <div class="links">
                    Remember your password? <a href="index.php">Sign In</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
