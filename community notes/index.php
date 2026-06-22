<?php
session_start();
include("config.php");

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    if (empty($email) || empty($password)) {
        echo "<div class='message'>
                <p>Email and Password cannot be empty</p>
              </div><br>";
    } else {
        // Query to find user by email
        $query = "SELECT * FROM users WHERE Email='$email'";
        $result = mysqli_query($con, $query) or die("Query Error: " . mysqli_error($con));

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            // Verifying password with hashed password
            if (password_verify($password, $row['password'])) {
                $_SESSION['valid'] = $row['Email'];
                $_SESSION['username'] = $row['Username'];
                $_SESSION['id'] = $row['Id'];
                 $_SESSION['user_logged_in'] = true;

                header("Location: communitynotes/submit.php");
                exit;
            } else {
                echo "<div class='message'>
                        <p>Incorrect Password</p>
                      </div><br>";
                echo "<a href='login.php'><button class='btn'>Go Back</button></a>";
                echo "<a href='forgotpw.php'><button class='btn'>Forgot Password</button></a>";
            }
        } else {
            echo "<div class='message'>
                    <p>User with this email does not exist</p>
                  </div><br>";
            echo "<a href='index.php'><button class='btn'>Go Back</button></a>";
            echo "<a href='forgotpw.php'><button class='btn'>Forgot Password</button></a>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>

    <div class="container">
        <div class="box form-box">
            <header> Login </header>
            <form action="" method="post">
                <div class="field input">
                    <label for="email"> Email</label>
                    <input type="text" name="email" id="email" required>
                </div>

                <div class="field input">
                    <label for="password"> Password</label>
                    <input type="password" name="password" id="password" required>
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Login">
                </div>

                <div class="links">
                    Don't have an account? <a href="register.php">Sign Up</a><br>
                    Forgot password? <a href="forgotpw.php">Reset Password</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
