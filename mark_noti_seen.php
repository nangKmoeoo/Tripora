<?php
session_start();
include('includes/configure.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    //if (in_array($type, ['package','hotel'])) {
    // Mark notifications as seen for the specific type
    $stmt = $conn->prepare("UPDATE notifications SET is_seen = 1 WHERE type = ?");
    $stmt->bind_param("s", $type);
    $stmt->execute();
    
    echo "Notifications marked as seen";
}
//}
?>