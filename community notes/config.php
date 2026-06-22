<?php
$host = "local"; 
$user = "mseet_38197793";      // Default XAMPP user
$pass = "p457xCMqkSza";          // Default XAMPP password (empty)
$dbname = "mseet_38197793_login"; // database name

$con = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($con->connect_error) {
    die("Database connection failed: " . $con->connect_error);
}
?>
