<?php
// Database configuration
$servername = "localhost";
$username = "root";  // default in XAMPP
$password = "";      // default in XAMPP
$dbname = "madras_masal"; // your database name

function getDBConnection() {
    global $servername, $username, $password, $dbname;
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
?>
