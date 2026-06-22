<?php
session_start();
if (isset($_SESSION['test'])) {
    echo "Session is working! Value: " . $_SESSION['test'];
} else {
    echo "Session is NOT working!";
}
?>
