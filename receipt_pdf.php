<?php
session_start();
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

include('includes/configure.php');

// Security check
if (!isset($_SESSION['u_ID'])) {
    die("Unauthorized access");
}

$bookingID = isset($_GET['bookingid']) ? intval($_GET['bookingid']) : 0;
if (!$bookingID) {
    die("Invalid booking ID");
}

// Fetch booking
$sql = "SELECT b.*, p.*, l.locationName
        FROM tbbooking b
        JOIN tbtourpackages p ON b.packID = p.packID
        JOIN location l ON p.locationID = l.locationID
        WHERE b.bookingID = ? AND b.uID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $bookingID, $_SESSION['u_ID']);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    die("Booking not found");
}

// Fetch payment
$sql2 = "SELECT * FROM tbpayment WHERE bookingID = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $bookingID);
$stmt2->execute();
$payment = $stmt2->get_result()->fetch_assoc();

$conn->close();

// -------- RELATIVE PATH FOR LOGO --------
// Use relative path from this PHP file
$logoPath = 'images/kalaw.jpg';

// -------- HTML FOR PDF --------
$html = '
<!DOCTYPE html>
<html>
<head>
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
h1 { color: #73BD24; text-align: center; }
.table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.table th, .table td { border: 1px solid #ddd; padding: 8px; }
.table th { background: #f4f4f4; text-align: left; }
.total { font-weight: bold; font-size: 14px; }
.footer { margin-top: 30px; text-align: center; font-size: 11px; color: #555; }
</style>
</head>
<body>



<h1>Tripora Booking Receipt</h1>

<table class="table">
<tr><th>Booking ID</th><td>#'.$booking['bookingID'].'</td></tr>
<tr><th>Name</th><td>'.$booking['fullName'].'</td></tr>
<tr><th>Email</th><td>'.$booking['touristEmail'].'</td></tr>
<tr><th>Phone</th><td>'.$booking['phNo'].'</td></tr>
<tr><th>Travel Date</th><td>'.date('F j, Y', strtotime($booking['traveldate'])).'</td></tr>
<tr><th>Persons</th><td>'.$booking['noOfPerson'].'</td></tr>
<tr><th>Package</th><td>'.$booking['packTitle'].'</td></tr>
<tr><th>Location</th><td>'.$booking['locationName'].'</td></tr>
<tr><th>Status</th><td>'.$booking['status'].'</td></tr>
</table>

<table class="table">
<tr>
<th>Total Price</th>
<td class="total">$'.number_format($booking['TotalPrice'], 2).'</td>
</tr>
</table>';

if ($payment) {
$html .= '
<table class="table">
<tr><th>Payment Method</th><td>'.$payment['paymentMethod'].'</td></tr>
<tr><th>Transaction ID</th><td>'.$payment['transactionID'].'</td></tr>
<tr><th>Payment Date</th><td>'.date('F j, Y', strtotime($payment['paymentDate'])).'</td></tr>
</table>';
}

$html .= '
<div class="footer">
<p>Tripora Tourism Service</p>
<p>Email: tripora@gmail.com | Phone: +95 9954345678</p>
<p>© '.date('Y').' Tripora</p>
</div>

</body>
</html>';

// -------- GENERATE PDF --------
$dompdf = new Dompdf();
$dompdf->set_option('isRemoteEnabled', true); // Allow local images

// Set base path to project folder (so relative paths work)
$dompdf->setBasePath(__DIR__);

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Download PDF
$dompdf->stream("Tripora_Receipt_{$bookingID}.pdf", [
    "Attachment" => true
]);
