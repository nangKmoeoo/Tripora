<?php
session_start();
include('includes/configure.php'); // DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $locationID      = trim($_POST['locationid']);
    $packTitle      = trim($_POST['package_title']);
    $packType       = trim($_POST['package_type']);
    $actType        = trim($_POST['actType']);
    $pricePerPerson = trim($_POST['package_price']);
    $packDuration   = trim($_POST['package_duration']);
    $packFeatures   = trim($_POST['package_features']);
    $packDetails    = trim($_POST['package_details']);

    // Collect destinations
    $destinations = array();
    for ($i = 1; $i <= 5; $i++) {
        $destField = "destination" . $i;
        if (!empty(trim($_POST[$destField]))) {
            $destinations[] = trim($_POST[$destField]);
        }
    }
     
    mysqli_begin_transaction($conn); // Start transaction for inserting into multiple tables

    // Image upload path - FIXED: Create directory if it doesn't exist
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Main image
    $packImage = null;
    if (!empty($_FILES['package_image']['name'])) {
        $packImage = $targetDir . time() . "_" . basename($_FILES['package_image']['name']);
        if (!move_uploaded_file($_FILES['package_image']['tmp_name'], $packImage)) {
            echo "Error uploading main image. ";
            $packImage = null;
        }
    }

    // Sub Image 1
    $topLeftImage = null;
    if (!empty($_FILES['package_image1']['name'])) {
        $topLeftImage = $targetDir . time() . "_" . basename($_FILES['package_image1']['name']);
        if (!move_uploaded_file($_FILES['package_image1']['tmp_name'], $topLeftImage)) {
            echo "Error uploading sub image 1. ";
            $topLeftImage = null;
        }
    }

    // Sub Image 2
    $bottomLeftImage = null;
    if (!empty($_FILES['package_image2']['name'])) {
        $bottomLeftImage = $targetDir . time() . "_" . basename($_FILES['package_image2']['name']);
        if (!move_uploaded_file($_FILES['package_image2']['tmp_name'], $bottomLeftImage)) {
            echo "Error uploading sub image 2. ";
            $bottomLeftImage = null;
        }
    }

    // Insert into tbtourpackages table
    $sql = "INSERT INTO tbtourpackages 
            (locationID, packTitle, packType, activityType, pricePerPerson, packDuration, packfeatures, 
             packDetails, packImage, topLeftImage, buttomLeftImage, creationDate, updationDate) 
            VALUES 
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssissssss", 
        $locationID, $packTitle, $packType, $actType, $pricePerPerson, $packDuration, $packFeatures, 
        $packDetails, $packImage, $topLeftImage, $bottomLeftImage
    );
   
    if ($stmt->execute()) {
        // Get the last inserted package ID
        $packID = $conn->insert_id;
        
        // FIXED: Check the actual table name in your database
        // Based on your screenshot, it might be 'tbdestinaton' or something else
        $destinationTable = "tbdestinaton"; // Try this first
        
        // If it fails, check what the actual table name is in your database
        // You might need to use: $destinationTable = "tbdestination";
        
        // Insert destinations into destination table
        if (!empty($destinations)) {
            $destSql = "INSERT INTO $destinationTable (locationID, destinationName) VALUES (?, ?)";
            $destStmt = $conn->prepare($destSql);
            
            if ($destStmt) {
                foreach ($destinations as $destination) {
                    $destStmt->bind_param("is", $locationID, $destination);
                    $destStmt->execute();
                }
                $destStmt->close();
            } else {
                echo "Error preparing destination statement: " . $conn->error;
            }
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        echo "<script>alert('Package created successfully!'); window.location.href='createpk.php';</script>";
    } else {
        // Rollback transaction if there's an error
        mysqli_rollback($conn);
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Package Management</title>
    <link rel="icon" href="images/iconlg.png" type="x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
    </style>
</head>
<body>
    <?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<?php include('includes/admsidebar.php'); ?>
    <div class="main-content">
<?php include('includes/admheader.php'); ?>

        <nav>
           <span>Create Package</span>
        </nav>
        <section class="form-section">
           
          <nav>
            <div class="header">
                <h1 style="text-align: center;">TOURISM MANAGEMENT SYSTEM</h1>
            </div>
          </nav>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-row">
                    <label for="locationid">Location ID</label>
                    <input type="number" id="locationid" name="locationid" placeholder="locationid" required>
                </div>
                <div class="form-row">
                    <label for="package_title">Package Title</label>
                    <input type="text" id="package_title" name="package_title" placeholder="Package Title" required>
                </div>
        
                <div class="form-row">
                    <label for="package_type">Package Type</label>
                    <input type="text" id="package_type" name="package_type" placeholder="Package Type eg- Family Package / Couple Package" required>
                </div>

                <div class="form-row">
                    <label for="actType">Activity Type</label>
                    <input type="text" id="actType" name="actType" placeholder="Activity Type" required>
                </div>

                <div class="form-row">
                    <label for="package_price">Package Price in USD</label>
                    <input type="number" id="package_price" name="package_price" placeholder="Package Price is USD" required>
                </div>

                <div class="form-row">
                    <label for="package_duration">Package Duration</label>
                    <input type="number" id="package_duration" name="package_duration" placeholder="Package duration" required>
                </div>
                   <div class="form-row">
                    <label for="package_features">Package Features</label>
                    <input type="text" id="package_features" name="package_features" placeholder="Package Features Eg-free Pickup-drop facility" required>
                </div>
                <div class="form-row">
                    <label for="package_details">Package Details</label>
                    <textarea id="package_details" name="package_details" placeholder="Package Details" rows="5"></textarea>
                </div>
                <p>
                <div class="form-row"><label for="destination">Destinations</label>
                <input type="text" id="destination1" name="destination1" placeholder="destination1" required>&nbsp
                <input type="text" id="destination2" name="destination2" placeholder="destination2" >&nbsp
                <input type="text" id="destination3" name="destination3" placeholder="destination3" >&nbsp
                <input type="text" id="destination4" name="destination4" placeholder="destination4" >&nbsp
                <input type="text" id="destination5" name="destination5" placeholder="destination5" ></div>
                </p>
                <div class="form-row">
                    <label for="package_image">Package Image</label>
                    <input type="file" id="package_image" name="package_image" accept="image/*">
                </div>

                 <div class="form-row">
                    <label for="package_image1">Sub Image 1</label>
                    <input type="file" id="package_image1" name="package_image1" accept="image/*">
                </div>
                 <div class="form-row">
                    <label for="package_image2">Sub Image 2</label>
                    <input type="file" id="package_image2" name="package_image2" accept="image/*">
                </div>

                <div class="btn-group">
                    <button type="submit">CREATE</button>
                    <button type="reset">RESET</button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>