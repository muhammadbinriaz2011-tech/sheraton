<?php
$host = "localhost";
$user = "ukrfhh29eellf"; // your db username
$pass = "jua2ursxz7gb"; // your db password
$dbname = "dbmiyvszhhnffq"; // your database name
 
$conn = new mysqli($host, $user, $pass, $dbname);
 
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
 
$conn->set_charset("utf8mb4");
?>
