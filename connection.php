<?php
// Database connection for XAMPP
$host = "localhost";   // if MySQL is on port 3306, leave it
$user = "root";
$password = "";
$database = "myproject1";  // your database name

// Connect to MySQL
$connection = mysqli_connect($host, $user, $password, $database);

// Check connection
if(!$connection){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
