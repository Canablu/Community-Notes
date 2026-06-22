<?php
    SESSION_START();
    error_reporting(E_ALL);
ini_set('display_errors', 1);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Sign Up</title>
</head>
<body>
<div class="container">
<div class="box form-box">

    <?php
    include("config.php");
    if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $firstlove = $_POST['firstlove'];

    if (empty($username) || empty($email) || empty($password) || empty($firstlove)) {
        echo "All fields are required!";
        exit;
    }

    
    $verify_query = mysqli_query($con, "SELECT Email FROM users WHERE Email='$email'");

    if (mysqli_num_rows($verify_query) != 0) {
        echo "<div class='message'>
                  <p>This email is used, Try another one please!</p>
              </div> <br>";
        echo "<a href='javascript:self.history.back()'><button class='btn'>Go Back</button>";
    } else {
        
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $result = mysqli_query($con, "INSERT INTO users(Username, Email, Password, firstlove) VALUES('$username', '$email', '$hashed_password', '$firstlove')");

        if (!$result) {
            die("Query Error: " . mysqli_error($con));
        }

        echo "<div class='message'>
                  <p>Registration successful!</p>
              </div> <br>";
        echo "<a href='index.php'><button class='btn'>Login Now</button>";
    }
}


    ?>

    <div class="container">
        <div class="box form-box">
            <header> Sign Up </header>
            <form action="register.php" method="post">
                <div class="field input">
                    <label for="username"> Username</label>
                    <input type="text" name="username" id="username" required>
                </div>

                <div class="field input">
                    <label for="Email"> Email</label>
                    <input type="text" name="email" id="email" required>
                </div>

                <div class="field input">
                    <label for="password"> Password</label>
                    <input type="password" name="password" id="password" required>
                </div>

                <div class="field input">
                    <label for="firstlove"> First Love</label>
                    <input type="text" name="firstlove" id="firstlove" required>
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Register" required>
                </div>
                <div class="links">
                    Already a member? <a href="index.php">Sign In</a>
                </div>
            </form>
            </div>
        
      </div>
    
</body>
</html>