<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "tourpack";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}
?>