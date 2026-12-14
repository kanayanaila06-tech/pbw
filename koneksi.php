<?php
date_default_timezone_set('Asia/Jakarta');

$servername = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "webdailyjournal";

$conn = new mysqli($servername, $dbUsername, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
