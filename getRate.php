<?php
include('includes/configure.php');

$result = $conn->query("SELECT setting_value FROM settings WHERE setting_key='usd_to_mmk'");
$row = $result->fetch_assoc();

echo $row['setting_value'];
?>
