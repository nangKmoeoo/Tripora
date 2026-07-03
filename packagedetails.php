<?php
session_start();
error_reporting(0);
include('includes/configure.php'); // mysqli connection


$uID = $_SESSION['u_ID'];
$username = $_SESSION['user_name'];
$email = $_SESSION['user_email'];

$pid = intval($_GET['pkgid']); // Get the ID from URL
//$lid = intval($_GET['pkgid']); // Get the LID from URL

// Prepare query using mysqli
$sql = "SELECT p.*, l.locationName 
        FROM tbtourpackages p 
        JOIN location l ON p.locationID = l.locationID
        WHERE p.packID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $pid);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

// Destination Query (fetch all destinations for this package's location)
$sql1 = "SELECT destinationName 
         FROM tbdestinaton
         WHERE locationID = ?";
$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param("i", $package['locationID']); 
$stmt1->execute();
$destResult = $stmt1->get_result();
$destinations = [];
while ($rowDest = $destResult->fetch_assoc()) {
    $destinations[] = $rowDest['destinationName'];
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tripora</title>
    <link rel="icon" href="images/iconlg.png" type="x-icon">
    <link rel="icon" href="images/fevicon.png" type="image/gif" />
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="css/niceCountryInput.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            color: #333;
            line-height: 1.6;
        }
        
        
        /* Main container */
        .details-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Tour title */
        .tour-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #222;
        }
        
        /* Image gallery */
        .image-gallery {
            display: grid;
            grid-template-columns: 2fr 1fr;
            grid-gap: 10px;
            margin-bottom: 30px;
        }
        
        .main-image {
            grid-row: span 2;
            height: 400px;
            background-color: #f5f5f5;
            overflow: hidden;
        }
        
        .sub-image {
            height: 195px;
            background-color: #f5f5f5;
            overflow: hidden;
        }
        
        /* Replace these with actual images */
        .main-image img, .sub-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Tour info section */
        .tour-info {
            display: flex;
            margin-bottom: 30px;
        }
        
        .tour-details {
            flex: 2;
            padding-right: 30px;
        }
        
        .tour-price {
            flex: 1;
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
        }
        
        /* Destination section */
        .destinations {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .start{
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0 15px;
        }
        
        .start span {
            font-size: 12px;
            color: #666;
        }
        
	.end{
            display: flex;
            flex-direction: column;
		justify-content;
		flex-end;
		margin-left: auto;
            
        }
        
        .end span {
            font-size: 12px;
            color: #666;
        }
        .destination-list {
            display: flex;
            flex: 1;
            justify-content: space-between;
            align-items: center;
        }
        
        .destination {
            text-align: center;
            padding: 0 10px;
        }
        
        .destination-name {
            font-weight: bold;
        }
        
        .plus-destinations {
            color: #666;
            font-size: 14px;
        }
        
        /* Overview tabs */
        .tabs {
            display: flex;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }
        
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            font-weight: bold;
        }
	.tab-exclude {
            padding: 10px 20px;
            cursor: pointer;
            font-weight: bold;
		margin-right: auto;
        }
	
        
        .tab.active {
            border-bottom: 3px solid #4CAF50;
            color: #4CAF50;
        }
	  .tab-exclude.active {
            border-bottom: 3px solid #4CAF50;
            color: #4CAF50;
        }

	.tab-destination {
            padding: 10px 20px;
            cursor: pointer;
            font-weight: bold;
		margin: 10px 400px;
        }
	
	  .tab-destination.active {
            
            color: #73BD24;
        }
    .subdestinations { display: flex; gap: 5px;justify-content: center; margin:0 0 0 0; }
    .subdestinations span { background-color: #e0e0e0; padding: 5px 10px; border-radius: 10px; }

        
        /* Price box */
        .price-from {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .price-amount {
            font-size: 28px;
            font-weight: bold;
            color: #73BD24;
            margin-bottom: 20px;
        }
        
        .days {
display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .days span {
            margin-left: 10px;
        }
        
        /* Features list */
        .features {
            list-style-type: none;
            margin-bottom: 20px;
        }
        
        .features li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .features li:before {
            content: "✓";
            color: #73BD24;
            margin-right: 10px;
        }
	/* price include list */
        .price-include {
            list-style-type: none;
            margin-bottom: 20px;
        }
        
        .price-include li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .price-include li:before {
            content: "✓";
            color: #73BD24;
            margin-right: 10px;
        }
	/* price exclude list */
        .price-exclude {
            list-style-type: none;
            margin-bottom: 20px;
        }
        
        .price-exclude li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .price-exclude li:before {
            content: "✗";
            color: #73BD24;
            margin-right: 10px;
        }
        
        /* Button */
        .book-btn {
            display: inline-block;
            background-color: #73BD24;
            color: white;
            padding: 12px 20px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            width: 100%;
            border: none;
            cursor: pointer;
        }
        
        .book-btn:hover {
            background-color: #45a049;            
        }

       .back-btn {
    display: inline-block;
    padding: 8px 16px;
    margin-bottom: 15px;
    font-size: 14px;
    font-weight: 500;
    color: #333;
    text-decoration: none;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #f8f8f8;
    transition: all 0.2s ease-in-out;
}

.back-btn:hover {
    background-color: #73BD24;
    color: #fff;
    border-color: #73BD24;
}
 
 /* Additional styles for the improved logout design */
 .user-menu {
            position: relative;
            display: inline-block;
         }
         
         .user-toggle {
            display: flex;
            align-items: center;
            color: #ffffff;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
         }
         
         .user-toggle:hover {
            background-color: rgba(255, 255, 255, 0.1);
         }
         
         .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #f8f9fa;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
            font-weight: bold;
         }
         
         .user-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background-color: white;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            z-index: 1000;
            border-radius: 4px;
            padding: 10px 0;
            margin-top: 5px;
            display: none;
         }
         
         .user-dropdown.show {
            display: block;
         }
         
         .user-info {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
            color: #333;
         }
         
         .user-info .username {
            font-weight: bold;
            margin-bottom: 5px;
         }
         
         .user-info .email {
            font-size: 12px;
            color: #666;
         }
         
         .dropdown-item {
            display: block;
            padding: 8px 15px;
            color: #333;
            text-decoration: none;
            transition: background-color 0.2s;
         }
         
         .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #007bff;
         }
         
         .dropdown-divider {
            height: 1px;
            background-color: #eee;
            margin: 5px 0;
         }
         
         .logout-item {
            color: #dc3545;
         }
         
         .logout-item:hover {
            background-color: #f8d7da;
            color: #dc3545;
         }

    </style>
</head>
<body class="main-layout inner_page">

<?php include('includes/header.php'); ?>
<div class="package-wrapper">
<div class="details-container">
    <a href="pakages.php" class="back-btn">← Back to Packages</a>
<?php if($package): ?>

    <h1 class="tour-title"><?php echo htmlentities($package['packTitle']); ?></h1>
   <input type="hidden" name="uID" value="<?php echo $uID ?>">
    <div class="image-gallery">
        <div class="main-image">
            <img src="/tripplan/<?php echo htmlspecialchars($package['packImage'], ENT_QUOTES, 'UTF-8'); ?>"
     alt="<?php echo htmlspecialchars($package['packTitle'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="sub-image">
            <img src="/tripplan/<?php echo htmlspecialchars($package['topLeftImage'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($package['packTitle'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="sub-image">
            <img src="/tripplan/<?php echo htmlspecialchars($package['buttomLeftImage'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($package['packTitle'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>

    <div class="destinations">
        <div class="start">
            <span>Start</span>
            <div class="destination-name"><?php echo htmlentities($package['locationName']); ?></div>
        </div>

        <div class="tabs">
            <div class="tab-destination active">Destinations</div>
        </div>


        <div class="end">
            <span>End</span>
            <div class="destination-name"><?php echo htmlentities($package['locationName']); ?></div>
        </div>
    </div>

<div class="subdestinations">
    <?php if (!empty($destinations)): ?>
        <?php foreach ($destinations as $dest): ?>
            <span><?php echo htmlentities($dest); ?></span>
        <?php endforeach; ?>
    <?php else: ?>
        <span>No destinations available</span>
    <?php endif; ?>
</div>



    <div class="detail-tabs">
        <div class="tab active">Description</div>
    </div>

    <div class="tour-info">
        <div class="tour-details">
            <p><?php echo htmlentities(strtolower($package['packDetails'])); ?></p>

            <div class="tabs"><div class="tab active">Price Include</div></div>
            <ul class="price-include">
                <li>Domestic Flights</li>
                <li>Daily breakfast at selected hotels</li>
                <li>Services of a private driver and air-conditioned vehicles</li>
                <li>Entrance fees for all mentioned sights</li>
                <li>Service of English speaking tour leader or professional tour consultant</li>
            </ul>

            <div class="tabs"><div class="tab-exclude active">Price Exclude</div></div>
            <ul class="price-exclude">
                <li>International flights</li>
                <li>Meals other than breakfast in hotel</li>
                <li>Personal expenses (laundry, telephone, drinks, etc.)</li>
                <li>Tips for guides and drivers</li>
                <li>Personal travel insurance</li>
            </ul>
        </div>

        <div class="tour-price">
            <div class="price-from">PRICE FROM</div>
            <div class="price-amount">USD <?php echo htmlentities($package['pricePerPerson']); ?> <span style="font-size: 14px; font-weight: normal;">/person</span></div>

            <div class="days">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span><strong><?php echo htmlentities($package['packDuration']); ?> Days</strong></span>
            </div>

            <ul class="features">
                <li>Accommodation</li>
                <li>Transportation</li>
                <li>24/7 Customer Support</li>
                <li>Online Secure Payment</li>
            </ul>

            <?php if (!isset($_SESSION['u_ID'])): ?>
    <a href="login.php?pkgid=<?php echo $package['packID']; ?>" class="book-btn">BOOK TOUR</a>
     <?php else: ?>
    <a href="touristinfo.php?pkgid=<?php echo $package['packID']; ?>" class="book-btn">BOOK TOUR</a>
     <?php endif; ?>

        </div>
    </div>

<?php else: ?>
    <p>No package found.</p>
<?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.nice-select.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="js/bootstrap-datepicker.min.js"></script>
<script src="js/niceCountryInput.js"></script>
<script src="js/custom.js"></script>
<script> AOS.init(); </script>
</body>
</html>
