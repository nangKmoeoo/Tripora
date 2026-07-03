<?php
include('includes/configure.php');

$counts = [
    'users' => $conn->query("SELECT COUNT(*) AS total FROM user")->fetch_assoc()['total'],
    'messages' => $conn->query("SELECT COUNT(*) AS total FROM notifications WHERE type = 'message' AND is_seen = 0")->fetch_assoc()['total'],
    'bookings' => $conn->query("SELECT COUNT(*) AS total FROM notifications WHERE type = 'booking' AND is_seen = 0")->fetch_assoc()['total'],
    'packages' => $conn->query("SELECT COUNT(*) AS total FROM tbtourpackages")->fetch_assoc()['total'],
    'payments' => $conn->query("SELECT COUNT(*) AS total FROM notifications WHERE type = 'payment' AND is_seen = 0")->fetch_assoc()['total'],
    'hotels' => $conn->query("SELECT COUNT(*) AS total FROM tbhotel")->fetch_assoc()['total']
];

header('Content-Type: application/json');
echo json_encode($counts);
?>