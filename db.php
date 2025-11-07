<?php
$con = new mysqli("localhost", "root", "", "stories");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>
