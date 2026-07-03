<?php
session_start();
include('includes/configure.php');

// Check if user is logged in
if (!isset($_SESSION['user_name']) || !isset($_SESSION['user_email']) || !isset($_SESSION['u_ID'])) {
    header("Location: login.php");
    exit();
}

// Get booking ID from URL
$bookingID = isset($_GET['bookingid']) ? intval($_GET['bookingid']) : 0;

if (!$bookingID) {
    die("Invalid booking ID");
}

// Fetch booking details
$sql = "SELECT b.*, p.*, l.*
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
    die("Booking not found or you don't have permission to view this receipt");
}

// Fetch destinations for this package
$sql1 = "SELECT d.destinationName 
         FROM tbdestinaton d 
         JOIN tbtourpackages p ON d.locationID = p.locationID 
         WHERE p.packID = ?";
$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param("i", $booking['packID']);
$stmt1->execute();
$destResult = $stmt1->get_result();
$destinations = [];
while ($rowDest = $destResult->fetch_assoc()) {
    $destinations[] = $rowDest['destinationName'];
}

// Fetch payment details
$sql2 = "SELECT * FROM tbpayment WHERE bookingID = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $bookingID);
$stmt2->execute();
$paymentResult = $stmt2->get_result();
$payment = $paymentResult->fetch_assoc();




// ✅ Fetch hotel details accurately based on packID (tour package) and hotelType (user choice)
$sql5 = "SELECT h.hotelName, h.hotelType
         FROM tbhotel h
         INNER JOIN tbtourpackages p ON h.locationID = p.locationID
         WHERE p.packID = ? AND h.hotelType = ?";
$stmt5 = $conn->prepare($sql5);
$stmt5->bind_param("ii", $booking['packID'], $booking['hotelType']);
$stmt5->execute();
$result5 = $stmt5->get_result();
$hotel = $result5->fetch_assoc();

 


$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Booking Receipt - Tripora</title>
    <link rel="icon" href="images/iconlg.png" type="x-icon">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #73BD24;
            --secondary-color: #2c3e50;
            --light-gray: #f8f9fa;
            --border-color: #dee2e6;
            --text-color: #333;
            --success-color: #28a745;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--text-color);
            line-height: 1.6;
            padding: 20px;
        }
        
        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .receipt-header {
            background: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }
        
        .receipt-header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .receipt-status {
            position: absolute;
            top: 20px;
            right: 20px;
            background: white;
            color: var(--primary-color);
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .receipt-body {
            padding: 30px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .booking-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-group {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 600;
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
             font-weight: bold;
            color: var(--value-color);
        }
         .highlight-value {
            font-weight: bold;
            color: var(--highlight-color);
        }

        .package-details {
            display: flex;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .package-image {
            width: 200px;
            height: 150px;
            object-fit: cover;
        }
        
        .package-content {
            padding: 20px;
            flex: 1;
        }
        
        .package-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--secondary-color);
        }
        
        .destinations-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 10px 0;
        }
        
        .destination-tag {
            background: var(--light-gray);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            color: var(--value-color);
        }
        
        .price-summary {
            background: var(--light-gray);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .price-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 18px;
            color: var(--primary-color);
        }
        
                .price-amount {
            font-weight: bold;
            color: var(--value-color);
        }
        .payment-details {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .payment-status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            background: var(--success-color);
            color: white;
            margin-bottom: 15px;
        }
        
        .action-buttons {
           /* display: flex;*/
           text-align:center;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            margin: 5px;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a951c;
        }
        
        .btn-outline {
            border: 1px solid var(--border-color);
            color: var(--text-color);
        }
        
        .btn-outline:hover {
            background: var(--light-gray);
        }
        
        .btn i {
            margin-right: 8px;
        }
        
        .receipt-footer {
            text-align: center;
            padding: 20px;
            background: var(--light-gray);
            color: #666;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .booking-info {
                grid-template-columns: 1fr;
            }
            
            .package-details {
                flex-direction: column;
            }
            
            .package-image {
                width: 100%;
                height: 200px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-header">
            <h1>Booking Confirmation</h1>
            <p>Thank you for booking with Tripora</p>
            <div class="receipt-status"><?php echo htmlentities($booking['status']); ?></div>
        </div>
        
        <div class="receipt-body">
            <div class="section-title">Booking Information</div>
            
            <div class="booking-info">
                <div class="info-group">
                    <div class="info-label">Booking Reference</div>
                    <div class="info-value highlight-value">#<?php echo htmlentities($booking['bookingID']); ?></div>
                </div>
                
                <div class="info-group">
                    <div class="info-label">Booking Date</div>
                    <div class="info-value"><?php echo date('F j, Y', strtotime($booking['bookingDate'])); ?></div>
                </div>
                
                <div class="info-group">
                    <div class="info-label">Traveler Name</div>
                    <div class="info-value highlight-value"><?php echo htmlentities($booking['fullName']); ?></div>
                </div>
                
                <div class="info-group">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlentities($booking['touristEmail']); ?></div>
                </div>
                
                <div class="info-group">
                    <div class="info-label">Phone Number</div>
                    <div class="info-value"><?php echo htmlentities($booking['phNo']); ?></div>
                </div>
                
                <div class="info-group">
                    <div class="info-label">Travel Date</div>
                    <div class="info-value highlight-value"><?php echo date('F j, Y', strtotime($booking['traveldate'])); ?></div>
                </div>
                
                <div class="info-group">
                    <div class="info-label">Number of Persons</div>
                    <div class="info-value highlight-value"><?php echo htmlentities($booking['noOfPerson']); ?> person(s)</div>
                </div>
                
                <div class="info-group">
                    <div class="info-label">Hotel</div>
                <div class="info-value highlight-value">
    <?php 
        if ($hotel && !empty($hotel['hotelName'])) {
            echo htmlentities($hotel['hotelName']) . ' - ' . htmlentities($hotel['hotelType']) . ' Star';
        } else {
            echo "No hotel found for the selected location (" . htmlentities($booking['hotelType']) . " Star)";
        }
    ?>
</div>
    </div>

            </div>
            
            <div class="section-title">Package Details</div>
            
            <div class="package-details">
                <img src="/tripplan/<?php echo htmlspecialchars($booking['packImage'], ENT_QUOTES, 'UTF-8'); ?>" 
                     alt="<?php echo htmlspecialchars($booking['packTitle'], ENT_QUOTES, 'UTF-8'); ?>" 
                     class="package-image">
                
                <div class="package-content">
                    <h3 class="package-title highlight-value"><?php echo htmlentities($booking['packTitle']); ?></h3>
                    
                    <div class="info-group">
                        <div class="info-label">Location</div>
                        <div class="info-value highlight-value"><?php echo htmlentities($booking['locationName']); ?></div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Duration</div>
                        <div class="info-value highlight-value"><?php echo htmlentities($booking['packDuration']); ?> days</div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Destinations</div>
                        <div class="destinations-list">
                            <?php if (!empty($destinations)): ?>
                                <?php foreach ($destinations as $dest): ?>
                                    <span class="destination-tag"><?php echo htmlentities($dest); ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="destination-tag">No destinations specified</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section-title">Price Summary</div>
            
            <div class="price-summary">
                <div class="price-row">
                    <span>Package Price (<?php echo htmlentities($booking['noOfPerson']); ?> person(s))</span>
                    <span class="price-amount">$<?php echo number_format($booking['TotalPrice'], 2); ?></span>
                </div>
                <div class="price-row">
                    <span>Taxes & Fees</span>
                    <span>$0.00</span>
                </div>
                <div class="price-row">
                    <span>Total Amount</span>
                    <span class="price-amount highlight-value">$<?php echo number_format($booking['TotalPrice'], 2); ?></span>
                </div>
            </div>
            
            <?php if ($payment): ?>
            <div class="section-title">Payment Information</div>
            
            <div class="payment-details">
                <span class="payment-status">Paid</span>
                
                <div class="booking-info">
                    <div class="info-group">
                        <div class="info-label">Payment Method</div>
                        <div class="info-value highlight-value"><?php echo htmlentities($payment['paymentMethod']); ?></div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Transaction ID</div>
                        <div class="info-value highlight-value"><?php echo htmlentities($payment['transactionID']); ?></div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Payment Date</div>
                        <div class="info-value"><?php echo date('F j, Y g:i A', strtotime($payment['paymentDate'])); ?></div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Amount Paid</div>
                        <div class="info-value highlight-value">$<?php echo number_format($payment['amount'], 2); ?></div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

                    <div class="receipt-footer">
            <p>If you have any questions about this receipt, please contact our customer service at tripora@gmail.com or call +95 9954345678</p>
            <p>© <?php echo date('Y'); ?> Tripora. All rights reserved.</p>
        </div>
            

        </div>
        


    </div>
            <div class="action-buttons">
<a href="receipt_pdf.php?bookingid=<?php echo $booking['bookingID']; ?>" class="btn btn-primary">
    <i class="fas fa-file-pdf"></i> Download PDF
</a>

                <a href="index.php" class="btn btn-outline">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
    <script>
        // Add slight animation when page loads
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.receipt-container').style.opacity = 0;
            document.querySelector('.receipt-container').style.transition = 'opacity 0.5s ease-in';
            
            setTimeout(function() {
                document.querySelector('.receipt-container').style.opacity = 1;
            }, 100);
        });
    </script>
</body>
</html>