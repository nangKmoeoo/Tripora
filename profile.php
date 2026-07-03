<?php
session_start();
include('includes/configure.php');

// Check if user is logged in
if (!isset($_SESSION['user_name']) || !isset($_SESSION['user_email']) || !isset($_SESSION['u_ID'])) {
    header("Location: loginn.php");
    exit();
}

$uID = $_SESSION['u_ID'];
$username = $_SESSION['user_name'];
$email = $_SESSION['user_email'];

// Fetch user details
$userSql = "SELECT * FROM user WHERE uID = ?";
$userStmt = $conn->prepare($userSql);
$userStmt->bind_param("i", $uID);
$userStmt->execute();
$userResult = $userStmt->get_result();
$user = $userResult->fetch_assoc();

// Pagination setup for bookings
$limit = 5; // Number of bookings per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Get total count of bookings for this user
$countSql = "SELECT COUNT(*) AS total FROM tbbooking WHERE uID = ?";
$countStmt = $conn->prepare($countSql);
$countStmt->bind_param("i", $uID);
$countStmt->execute();
$total_result = $countStmt->get_result();
$total_row = $total_result->fetch_assoc();
$total_rows = $total_row['total'];
$total_pages = ceil($total_rows / $limit);

// Fetch user's bookings with package details (with pagination)
$bookingSql = "SELECT b.*, p.packTitle, p.packImage, l.locationName 
               FROM tbbooking b 
               JOIN tbtourpackages p ON b.packID = p.packID 
               JOIN location l ON p.locationID = l.locationID
               WHERE b.uID = ? 
               ORDER BY b.bookingDate DESC
               LIMIT ? OFFSET ?";
$bookingStmt = $conn->prepare($bookingSql);
$bookingStmt->bind_param("iii", $uID, $limit, $offset);
$bookingStmt->execute();
$bookingResult = $bookingStmt->get_result();
$bookings = [];

while ($row = $bookingResult->fetch_assoc()) {
    $bookings[] = $row;
}

// Get user's payment history
$paymentSql = "SELECT p.*, b.packID 
               FROM tbpayment p 
               JOIN tbbooking b ON p.bookingID = b.bookingID 
               WHERE p.uID = ? 
               ORDER BY p.paymentDate DESC 
               LIMIT 5";
$paymentStmt = $conn->prepare($paymentSql);
$paymentStmt->bind_param("i", $uID);
$paymentStmt->execute();
$paymentResult = $paymentStmt->get_result();
$payments = [];

while ($row = $paymentResult->fetch_assoc()) {
    $payments[] = $row;
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Profile - Tripora</title>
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
        
        .profile-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .profile-header {
            background: var(--primary-color);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: white;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: bold;
            margin: 0 auto 15px;
        }
        
        .profile-header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .profile-header p {
            opacity: 0.9;
        }
        
        .profile-body {
            padding: 30px;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: var(--light-gray);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: var(--light-gray);
            padding: 20px;
            border-radius: 8px;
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
            color: var(--text-color);
        }
        
        .booking-card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            gap: 15px;
        }
        
        .booking-image {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }
        
        .booking-content {
            flex: 1;
        }
        
        .booking-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--secondary-color);
        }
        
        .booking-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 8px;
            font-size: 14px;
            color: #666;
        }
        
        .booking-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }
        
        .status-completed {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .payment-card {
            background: var(--light-gray);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        
        .payment-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .payment-amount {
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .no-bookings, .no-payments {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .action-buttons {
            display: flex;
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
        
        .tab-container {
            margin-bottom: 30px;
        }
        
        .tab-buttons {
            display: flex;
            border-bottom: 2px solid var(--border-color);
            margin-bottom: 20px;
        }
        
        .tab-button {
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            background: none;
            font-weight: 500;
            color: #666;
            position: relative;
        }
        
        .tab-button.active {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary-color);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Pagination Styles */
        .pagination {
            margin-top: 30px;
            text-align: center;
        }
        
        .page-btn, .page-num {
            display: inline-block;
            margin: 0 3px;
            padding: 8px 16px;
            background-color: #cacdc7;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }
        
        .page-btn:hover, .page-num:hover {
            background-color: #5a981c;
        }
        
        .page-num.active {
            background-color: #73BD24;
            font-weight: bold;
        }
        
        .pagination-info {
            text-align: center;
            margin-bottom: 15px;
            color: #666;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .booking-card {
                flex-direction: column;
            }
            
            .booking-image {
                width: 100%;
                height: 150px;
            }
            
            .booking-meta {
                flex-direction: column;
                gap: 5px;
            }
            
            .page-btn, .page-num {
                padding: 6px 12px;
                font-size: 12px;
            }
        }

        .booking-card {
    position: relative;
    transition: all .3s ease;
}

.booking-actions {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;           /* bring above image */
}

.booking-image {
    position: relative;
    z-index: 1;
}


.delete-btn {
    background: #ff4d4f;
    border: none;
    color: white;
    padding: 8px 10px;
    border-radius: 50%;
    cursor: pointer;
    transition: 0.25s;
    pointer-events: auto;
}


.delete-btn:hover {
    background: #d9363e;
    transform: scale(1.12);
}

.booking-hidden {
    opacity: 0;
    transform: scale(.95);
    height: 0;
    margin: 0;
    padding: 0;
    overflow: hidden;
}

    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($username, 0, 1)); ?>
            </div>
            <h1><?php echo htmlentities($username); ?></h1>
            <p>Welcome to your travel profile</p>
        </div>
        
        <div class="profile-body">
            <div class="section-title">My Travel Dashboard</div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_rows; ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">$<?php 
                        $totalSpent = 0;
                        // We need to calculate total spent from all bookings, not just the current page
                        $totalSpentSql = "SELECT SUM(TotalPrice) as total_spent FROM tbbooking WHERE uID = ? AND (status = 'Paid')";
                        $totalSpentStmt = $conn->prepare($totalSpentSql);
                        $totalSpentStmt->bind_param("i", $uID);
                        $totalSpentStmt->execute();
                        $totalSpentResult = $totalSpentStmt->get_result();
                        $totalSpentRow = $totalSpentResult->fetch_assoc();
                        echo number_format($totalSpentRow['total_spent'] ?? 0, 2); 
                    ?></div>
                    <div class="stat-label">Total Spent</div>
                </div>
            </div>
            
            <div class="info-grid">
                <div class="info-card">
                    <div class="section-title">Account Information</div>
                    
                    <div class="info-group">
                        <div class="info-label">Full Name</div>
                        <div class="info-value"><?php echo htmlentities($user['uname']); ?></div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?php echo htmlentities($user['email']); ?></div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">User ID</div>
                        <div class="info-value">#<?php echo htmlentities($user['uID']); ?></div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Account Type</div>
                        <div class="info-value"><?php echo ucfirst($user['userType']); ?></div>
                    </div>
                </div>
            </div>
            
            <div class="tab-container">
                <div class="tab-buttons">
                    <button class="tab-button active" onclick="openTab('bookings')">My Bookings</button>
                    <button class="tab-button" onclick="openTab('payments')">Payment History</button>
                </div>
                
                <div id="bookings" class="tab-content active">
                    <div class="section-title">My Bookings</div>
                    
                    <?php if (count($bookings) > 0): ?>
                        <div class="pagination-info">
                            Showing <?php echo (($page - 1) * $limit) + 1; ?> - 
                            <?php echo min($page * $limit, $total_rows); ?> of <?php echo $total_rows; ?> bookings
                        </div>
                        
                        <?php foreach ($bookings as $booking): ?>
                            <div class="booking-card" data-booking-id="<?php echo $booking['bookingID']; ?>">

                                <div class="booking-actions">
                                <button class="delete-btn" onclick="hideBooking(<?php echo $booking['bookingID']; ?>)">
                                <i class="fas fa-trash"></i>
                                </button>
                                </div>

                                <img src="/tripplan/<?php echo htmlspecialchars($booking['packImage'], ENT_QUOTES, 'UTF-8'); ?>" 
                                     alt="<?php echo htmlspecialchars($booking['packTitle'], ENT_QUOTES, 'UTF-8'); ?>" 
                                     class="booking-image">
                                
                                <div class="booking-content">
                                    <h3 class="booking-title"><?php echo htmlentities($booking['packTitle']); ?></h3>
                                    
                                    <div class="booking-meta">
                                        <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlentities($booking['locationName']); ?></span>
                                        <span><i class="fas fa-calendar-alt"></i> <?php echo date('M j, Y', strtotime($booking['traveldate'])); ?></span>
                                        <span><i class="fas fa-users"></i> <?php echo htmlentities($booking['noOfPerson']); ?> persons</span>
                                        <span><i class="fas fa-hotel"></i> <?php echo htmlentities($booking['hotelType']); ?> Star</span>
                                    </div>
                                    
                                    <div class="booking-meta">
                                        <span><i class="fas fa-dollar-sign"></i> $<?php echo number_format($booking['TotalPrice'], 2); ?></span>
                                        <span><i class="fas fa-clock"></i> Booked on: <?php echo date('M j, Y', strtotime($booking['bookingDate'])); ?></span>
                                        <span class="booking-status status-<?php echo strtolower($booking['status']); ?>">
                                            <?php echo htmlentities($booking['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <!-- Pagination -->
                        <div class="pagination">        
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>" class="page-btn">Previous</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <a href="?page=<?php echo $i; ?>" class="page-num <?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>" class="page-btn">Next</a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-bookings">
                            <i class="fas fa-suitcase-rolling" style="font-size: 48px; margin-bottom: 15px;"></i>
                            <h3>No bookings yet</h3>
                            <p>Start your adventure by exploring our packages</p>
                            <a href="pakages.php" class="btn btn-primary" style="margin-top: 15px;">
                                <i class="fas fa-search"></i> Explore Packages
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div id="payments" class="tab-content">
                    <div class="section-title">Payment History</div>
                    
                    <?php if (count($payments) > 0): ?>
                        <?php foreach ($payments as $payment): ?>
                            <div class="payment-card">
                                <div class="payment-meta">
                                    <span><strong>Transaction ID:</strong> <?php echo htmlentities($payment['transactionID']); ?></span>
                                    <span class="payment-amount">$<?php echo number_format($payment['amount'], 2); ?></span>
                                </div>
                                <div class="payment-meta">
                                    <span><strong>Method:</strong> <?php echo htmlentities($payment['paymentMethod']); ?></span>
                                    <span><strong>Date:</strong> <?php echo date('M j, Y g:i A', strtotime($payment['paymentDate'])); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-payments">
                            <i class="fas fa-credit-card" style="font-size: 48px; margin-bottom: 15px;"></i>
                            <h3>No payment history</h3>
                            <p>Your payment history will appear here after making bookings</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="index.php" class="btn btn-outline">
                    <i class="fas fa-home"></i> Back to Home
                </a>
                <a href="pakages.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Book Another Trip
                </a>
            </div>
        </div>
    </div>
<?php $conn->close(); ?>
    <script>
        // Tab functionality
        function openTab(tabName) {
            // Hide all tab contents
            var tabContents = document.getElementsByClassName("tab-content");
            for (var i = 0; i < tabContents.length; i++) {
                tabContents[i].classList.remove("active");
            }
            
            // Remove active class from all buttons
            var tabButtons = document.getElementsByClassName("tab-button");
            for (var i = 0; i < tabButtons.length; i++) {
                tabButtons[i].classList.remove("active");
            }
            
            // Show the specific tab content and activate the button
            document.getElementById(tabName).classList.add("active");
            event.currentTarget.classList.add("active");
        }
        
        // Add slight animation when page loads
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.profile-container').style.opacity = 0;
            document.querySelector('.profile-container').style.transition = 'opacity 0.5s ease-in';
            
            setTimeout(function() {
                document.querySelector('.profile-container').style.opacity = 1;
            }, 100);
        });


/* Load hidden bookings from browser */
function getHiddenBookings(){
    return JSON.parse(localStorage.getItem("hiddenBookings") || "[]");
}

/* Save hidden bookings */
function setHiddenBookings(list){
    localStorage.setItem("hiddenBookings", JSON.stringify(list));
}

/* Delete button click */
function hideBooking(id){

    if(!confirm("Remove this booking from your profile?\n(This does NOT cancel the booking)"))
        return;

    let hidden = getHiddenBookings();

    if(!hidden.includes(id)){
        hidden.push(id);
        setHiddenBookings(hidden);
    }

    // smooth hide animation
    const card = document.querySelector(`[data-booking-id='${id}']`);
    if(card){
        card.classList.add("booking-hidden");
        setTimeout(()=>card.remove(),300);
    }

    updateBookingCounter();
}

/* On page load — remove hidden bookings */
document.addEventListener("DOMContentLoaded", function(){

    let hidden = getHiddenBookings();

    hidden.forEach(id=>{
        const el = document.querySelector(`[data-booking-id='${id}']`);
        if(el) el.remove();
    });

    updateBookingCounter();
});

/* Update showing X of Y bookings text */
function updateBookingCounter(){
    const visible = document.querySelectorAll(".booking-card").length;
    const counter = document.querySelector(".pagination-info");

    if(counter){
        counter.innerHTML = `Showing ${visible} bookings (hidden locally)`;
    }
}

    </script>
</body>
</html>