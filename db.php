<?php
$host = "localhost";
$user = "root";   // your MySQL username
$pass = "1234";       // your MySQL password
$dbname = "tasklist_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
