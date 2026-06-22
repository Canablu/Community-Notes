<?php
session_start();
include("config.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();


if (isset($_POST['submit'])) {
   $email = mysqli_real_escape_string($con, $_POST['email']);
    $firstlove = mysqli_real_escape_string($con, $_POST['firstlove']);

    
    // Validation
    if (empty($email) || empty($firstlove)) {
        echo "<div class='message'><p>Please fill in both fields.</p></div>";
    } else {
    
        $query = mysqli_query($con, "SELECT * FROM users WHERE Email='$email'");
       
          if (!$query) {
            die("Query Error: " . mysqli_error($con));
        }

        $user = mysqli_fetch_assoc($query);
        
        if ($user) {
            
            if (strtolower($user['firstlove']) === strtolower($firstlove)) {             
                $_SESSION['reset_email'] = $email;
                                
                header("Location: reset_password.php"); 
                exit();
            } else {
                echo "<div class='message'><p>Incorrect First Love answer!</p></div>";
            }
        } else {
            echo "<div class='message'><p>Email not registered!</p></div>";
        }
    }
}



ob_end_flush(); 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Forgot Password</title>
</head>
<body>
    <div class="container">
        <div class="box form-box">
            <header>Forgot Password</header>
            <form action="forgotpw.php" method="post">
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" required>
                </div>

                <div class="field input">
                    <label for="firstlove">First Love</label>
                    <input type="text" name="firstlove" id="firstlove" placeholder="Enter your first love name" required>
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Submit" required>
                </div>
                <div class="links">
                    Remember your password? <a href="index.php">Sign In</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
