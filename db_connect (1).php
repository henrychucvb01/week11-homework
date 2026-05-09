<?php
$servername = "localhost";
$username = "lokzkbmy_WPbvC";
$password = "EZpa[123456789]";
$dbname = "lokzkbmy_WPbvC";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

