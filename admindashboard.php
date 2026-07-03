<?php
session_start();
include('includes/configure.php');

// ===== Year Filter (must be before SQL queries) =====
$currentYear = date("Y");
$startYear = 2025;
$selectedYear = isset($_GET['year']) ? (int)$_GET['year'] : $currentYear;


$currentPage = basename($_SERVER['PHP_SELF']);

// Users
$userCountQuery = "SELECT COUNT(*) AS total FROM user";
$userCount = $conn->query($userCountQuery)->fetch_assoc()['total'];

// Tour Packages
$packagesCountQuery = "SELECT COUNT(*) AS total FROM tbtourpackages";
$totalPackages = $conn->query($packagesCountQuery)->fetch_assoc()['total'];

// Fetch total counts
$enquiriesCount = $conn->query("SELECT COUNT(*) AS total FROM tbusermessages")->fetch_assoc()['total'];
$bookingsCount = $conn->query("SELECT COUNT(*) AS total FROM tbbooking")->fetch_assoc()['total'];
$paymentsCount = $conn->query("SELECT COUNT(*) AS total FROM tbpayment")->fetch_assoc()['total'];

// Fetch payment totals
$todayTotalQuery = "SELECT COALESCE(SUM(amount), 0) AS total_today FROM tbpayment WHERE DATE(paymentDate) = CURDATE()";
$todayTotal = $conn->query($todayTotalQuery)->fetch_assoc()['total_today'];

$monthTotalQuery = "SELECT COALESCE(SUM(amount), 0) AS total_month FROM tbpayment WHERE YEAR(paymentDate) = YEAR(CURDATE()) AND MONTH(paymentDate) = MONTH(CURDATE())";
$monthTotal = $conn->query($monthTotalQuery)->fetch_assoc()['total_month'];

$yearTotalQuery = "SELECT COALESCE(SUM(amount), 0) AS total_year FROM tbpayment WHERE YEAR(paymentDate) = YEAR(CURDATE())";
$yearTotal = $conn->query($yearTotalQuery)->fetch_assoc()['total_year'];

$monthlyTotalsQuery = "
    SELECT DATE_FORMAT(paymentDate, '%M %Y') AS month, 
           COALESCE(SUM(amount), 0) AS total
    FROM tbpayment
    WHERE YEAR(paymentDate) = $selectedYear
    GROUP BY YEAR(paymentDate), MONTH(paymentDate)
    ORDER BY MONTH(paymentDate)";

$monthlyTotalsResult = $conn->query($monthlyTotalsQuery);
$monthlyTotals = $monthlyTotalsResult ? $monthlyTotalsResult->fetch_all(MYSQLI_ASSOC) : [];



// Fetch unseen notifications for badges
$notif = $conn->query("SELECT type, COUNT(*) AS total FROM notifications WHERE is_seen = 0 GROUP BY type")->fetch_all(MYSQLI_ASSOC);

$notificationCounts = ['message'=>0, 'booking'=>0, 'payment'=>0, 'user'=>0, 'package'=>0, 'hotel'=>0];
foreach($notif as $n) {
    $notificationCounts[$n['type']] = $n['total'];
}


$hotelCountQuery = "SELECT COUNT(*) AS total FROM tbhotel";
$hotelCount = $conn->query($hotelCountQuery)->fetch_assoc()['total'];

// Get recently updated packages for highlighting
$recentlyUpdatedPackages = [];
$updatedPackagesQuery = $conn->query("SELECT n.reference_id, n.created_at FROM notifications n 
                                     WHERE n.type = 'package' AND n.is_seen = 0 
                                     ORDER BY n.created_at DESC");
if ($updatedPackagesQuery) {
    $recentlyUpdatedPackages = $updatedPackagesQuery->fetch_all(MYSQLI_ASSOC);
}

// Get recently updated package IDs
$updatedPackageIds = [];
$updatedQuery = $conn->query("SELECT reference_id FROM notifications WHERE type = 'package' AND is_seen = 0");
if ($updatedQuery) {
    while ($row = $updatedQuery->fetch_assoc()) {
        $updatedPackageIds[] = $row['reference_id'];
    }
}

// Get recently updated package IDs
$updatedHotelIds = [];
$updatedQuery1 = $conn->query("SELECT reference_id FROM notifications WHERE type = 'hotel' AND is_seen = 0");
if ($updatedQuery1) {
    while ($row = $updatedQuery1->fetch_assoc()) {
        $updatedHotelIds[] = $row['reference_id'];
    }
}
// If you want booking status notifications later,
// you can add a "status" column in tbbooking table.
// For now we just count all bookings:
$newBookingsCount = $bookingsCount;   // Or filter with WHERE bookingDate >= CURDATE()
$cancelledBookingsCount = 0;          // Placeholder until you add a "status" column
$confirmedBookingsCount = 0;          // Placeholder until you add a "status" column
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="icon" href="images/iconlg.png" type="x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime('css/style.css'); ?>">
>

    <!--<link rel="stylesheet" href="styles.css">  Link to your CSS file -->
    <!-- <script src="script.js" defer></script> Link to your JS file -->
     <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
}
.badge {
    background-color: red;
    color: white;
    font-size: 12px;
    padding: 3px 7px;
    border-radius: 50%;
    margin-left: 5px;
}

        .main-content {
            margin-left: 200px;
            padding: 20px;
            background-color: #f4f4f4;
            min-height: 100vh;
        }
        header {
            background-color: #73bd24;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav {
            margin: 20px 0;
            color: #888;
        }
        .form-section {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .form-section h1 {
            margin-bottom: 20px;
            color: #333;
        }
        .form-row {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        label {
            width: 150px;
            font-weight: bold;
            margin-right: 15px;
        }
        input, textarea {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        textarea {
            min-height: 100px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        button[type="submit"] {
            background-color: #2196F3;
        }
        button[type="reset"] {
            background-color: #f44336;
        }
        a { text-decoration: none; color: #ffffff;}

nav {
    padding: 10px;
}

.nav a {
    margin: 10px;
    text-decoration: none;
    color: #4CAF50;
}

.dashboard {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    padding: 20px;
}

.card {
    padding: 20px;
    border-radius: 8px;
    color: white;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 150px;
}
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card h2 {
            margin: 0 0 15px 0;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .card p {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
.red {
    background-color: #8cf585ff; /* red */
}

.green {
    background-color: #75baf7ff; /* green */
}

.blue {
    background-color: #7cbcfdff; /* blue */
}

.purple {
    background-color: #86fcbfff; /* purple */
}

.orange {
            background: linear-gradient(135deg, #ff9f43, #f39c12);
        }
        
        .teal {
            background: linear-gradient(135deg, #00d2d3, #01a3a4);
        }
        
        .payment-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .payment-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .payment-card:hover {
            transform: translateY(-5px);
        }
        
        .payment-card i {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .payment-card h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
            font-size: 18px;
        }
        
        .payment-card .amount {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .today {
            border-top: 5px solid #ff6b6b;
        }
        
        .month {
            border-top: 5px solid #54a0ff;
        }
        
        .year {
            border-top: 5px solid #1dd1a1;
        }
        
        .today i {
            color: #ff6b6b;
        }
        
        .month i {
            color: #54a0ff;
        }
        
        .year i {
            color: #1dd1a1;
        }
        
        .currency {
            font-size: 18px;
            vertical-align: super;
        }
.meo {

}
.center {
  margin-left: auto;
  margin-right: auto;
}
.update-badge {
            display: inline-block;
            background-color: #ff9f43;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
            margin-left: 8px;
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.6; }
            100% { opacity: 1; }
        }

        .monthly-table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.monthly-table th, .monthly-table td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}
.monthly-table th {
    background: #73bd24;
    color: white;
    font-size: 16px;
}
.monthly-table tr:nth-child(even) {
    background: #f9f9f9;
}
.monthly-table tr:hover {
    background: #f1f1f1;
}

.logout-btn {
    background-color: #f44336;
    color: white;
    padding: 8px 15px;
    margin-left: 20px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    transition: background-color 0.3s, transform 0.2s;
}

.logout-btn:hover {
    background-color: #d32f2f;
    transform: translateY(-2px);
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: bold;
    color: white;
}

.modal{
    display:none;
    position:fixed;
    z-index:999;
    left:0; top:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.5);
}

.modal-content{
    background:white;
    width:400px;
    margin:8% auto;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.2);
    text-align:center;
}

.close{
    float:right;
    font-size:24px;
    cursor:pointer;
}

.save-btn{
    background:#73bd24;
    padding:10px 20px;
    border-radius:6px;
    border:none;
    color:white;
    font-weight:bold;
}
.save-btn:hover{
    background:#5ea31d;
}

        </style>
</head>
<body>
    <?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<?php include('includes/admsidebar.php'); ?>
    <div class="main-content">
        <div class="top_header">
   
            <div class="sign">       
              <span style="width: 70px;"><img src="images/logo (2).png" type="x-icon"/></span>
                <div class="header-title">Welcome, Administrator</div>
            </div>
    
            <div style="padding-left:930px;">
               <span><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></span>
            </div>

        </div>

    <nav>
            <div class="header">
                <h1 style="text-align: center;">TOURISM MANAGEMENT SYSTEM</h1>
            </div>
    </nav>

    <div class="dashboard">
        <a href="manageuser.php">
<div class="card red">
    <h2>User
        <?php if($notificationCounts['user'] > 0): ?>
            <span class="badge"><?= $notificationCounts['user'] ?></span>
        <?php endif; ?></h2>
    <p id="userCount"><?php echo $userCount; ?></p>
    View Users
</div>
</a>

<a href="viewmessage.php"><div class="card blue">
    <h2>
        Messages
        <?php if($notificationCounts['message'] > 0): ?>
            <span class="badge"><?= $notificationCounts['message'] ?></span>
        <?php endif; ?>
    </h2>
    <p id="messageCount"><?php echo $enquiriesCount; ?></p>
    View Messages
</div></a>

<a href="viewbooking.php"><div class="card blue">
    <h2>
        Bookings
        <?php if($notificationCounts['booking'] > 0): ?>
            <span class="badge"><?= $notificationCounts['booking'] ?></span>
        <?php endif; ?>
    </h2>
    <p id="bookingCount"><?php echo $bookingsCount; ?></p>
    View Bookings
</div></a>

<a href="viewpayment.php"><div class="card red">
    <h2>
        Payments
        <?php if($notificationCounts['payment'] > 0): ?>
            <span class="badge"><?= $notificationCounts['payment'] ?></span>
        <?php endif; ?>
    </h2>
    <p id="paymentCount"><?php echo $paymentsCount; ?></p>
    View Payments
</div></a>

<a href="managepk.php" class="card-link" data-type="package"><div class="card purple">
<?php if(count($updatedPackageIds) > 0): ?>
                <span class="update-badge"><?= count($updatedPackageIds) ?> updated</span>
            <?php endif; ?><br>
    <h2>Total Packages</h2>
    <p id="packageCount"><?php echo $totalPackages; ?></p>
</div></a>

<a href="updatehotels.php" class="card-link" data-type="hotel"><div class="card blue">
<?php if(count($updatedHotelIds) > 0): ?>
                <span class="update-badge"><?= count($updatedHotelIds) ?> updated</span>
            <?php endif; ?><br>
    <h2>Hotels</h2>
    <p id="hotelCount"><?php echo $hotelCount; ?></p>
</div></a>
    </div>


    <a href="#" onclick="openRateModal()">
<div class="card orange" onclick="openRateModal()" style="cursor:pointer;">
    <h2><i class="fas fa-coins"></i> Exchange Rate</h2>
    <p id="currentRate">Loading...</p>
    Update USD → MMK
</div>
</a>
<br>

            <h2 style="color: #2c3e50; margin-bottom: 20px; text-align: center; font-weight:bold;">Payment Summary</h2>
        
        <div class="payment-cards">
            <div class="payment-card today">
                <i class="fas fa-calendar-day"></i>
                <h3>Today's Revenue</h3>
                <div class="amount"><span class="currency">$</span><?php echo number_format($todayTotal, 2); ?></div>
                <p>Total payments today</p>
            </div>
            
            <div class="payment-card month">
                <i class="fas fa-calendar-alt"></i>
                <h3>This Month's Revenue</h3>
                <div class="amount"><span class="currency">$</span><?php echo number_format($monthTotal, 2); ?></div>
                <p>Total payments this month</p>
            </div>
            
            <div class="payment-card year">
                <i class="fas fa-calendar"></i>
                <h3>This Year's Revenue</h3>
                <div class="amount"><span class="currency">$</span><?php echo number_format($yearTotal, 2); ?></div>
                <p>Total payments this year</p>
            </div>
        </div>
        <h2 style="color: #2c3e50; margin: 40px 0 20px 0; text-align: center; font-weight:bold;">Monthly Payment History</h2>
<?php
$currentYear = date("Y"); // Always current year
$startYear = 2025;

// Get selected year from GET request, default to current year
$selectedYear = isset($_GET['year']) ? (int)$_GET['year'] : $currentYear;
?>
<form method="GET" style="text-align:center; margin-bottom:20px;">
    <label for="year">Filter by Year: </label>
    <select name="year" id="year" onchange="this.form.submit()">
        <?php
        for ($year = $startYear; $year <= $currentYear; $year++) {
            $selected = ($year === $selectedYear) ? "selected" : "";
            echo "<option value='$year' $selected>$year</option>";
        }
        ?>
    </select>
</form>

<table class="center monthly-table">
    <thead>
        <tr>
            <th>Month</th>
            <th>Total Payments</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($monthlyTotals)): ?>
            <?php foreach($monthlyTotals as $row): ?>
                <tr>
                    <td><?php echo $row['month']; ?></td>
                    <td>$<?php echo number_format($row['total'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="2">No payment data for <?= $selectedYear ?></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>


    </div>

    <!-- Exchange Rate Modal -->
<div id="rateModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeRateModal()">&times;</span>

        <h2 style="text-align:center;color:#2c3e50;">
            Update Currency Exchange
        </h2>

        <form id="rateForm">
            <label>1 USD = </label>
            <input type="number" name="rate" id="rateInput" required>
            <span style="font-weight:bold;">MMK</span>

            <br><br>
            <button type="submit" class="save-btn">Save Rate</button>
        </form>
    </div>
</div>
<?php include('includes/admfooter.php'); ?>

<script>
function refreshCounts() {
    fetch("getCounts.php")
    .then(res => res.json())
    .then(data => {
        document.getElementById("userCount").innerText = data.users;
        document.getElementById("messageCount").innerText = data.messages;
        document.getElementById("bookingCount").innerText = data.bookings;
        document.getElementById("packageCount").innerText = data.packages;
        document.getElementById("paymentCount").innerText = data.payments;
        document.getElementById("hotelCount").innerText = data.hotels;
    });
}


function openRateModal(){
    document.getElementById("rateModal").style.display="block";
    loadRate();
}

function closeRateModal(){
    console.log("closing");
    document.getElementById("rateModal").style.display="none";
}


function loadRate(){
    fetch("getRate.php")
    .then(res=>res.text())
    .then(rate=>{
        document.getElementById("rateInput").value = rate;
        document.getElementById("currentRate").innerText = rate + " MMK";
    });
}

document.getElementById("rateForm").addEventListener("submit",function(e){
    e.preventDefault();
    let formData = new FormData(this);

    fetch("exchangeRate.php",{
        method:"POST",
        body:formData
    })
    .then(res=>res.text())
    .then(()=>{
        alert("Exchange rate updated!");
        closeRateModal();
        loadRate();
    });
});

window.onclick = function(event) {
    const modal = document.getElementById("rateModal");
    if (event.target === modal) {
        closeRateModal();
    }
}


</script>

</body>
</html>


