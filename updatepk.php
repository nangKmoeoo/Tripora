
<?php
session_start();
include('includes/configure.php');

// Initialize variables
$packData = array();
$destinations = array();
$packID = isset($_GET['packID']) ? intval($_GET['packID']) : 0;

// UPDATE PROCESSING CODE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    // Collect form data
    $packID = intval($_POST['packID']);
    $locationID = trim($_POST['locationid']);
    $packTitle = trim($_POST['package_title']);
    $packType = trim($_POST['package_type']);
    $actType = trim($_POST['actType']);
    $pricePerPerson = trim($_POST['package_price']);
    $packDuration = trim($_POST['package_duration']);
    $packFeatures = trim($_POST['package_features']);
    $packDetails = trim($_POST['package_details']);
    
    // Process destinations
    $destinations = array();
    for ($i = 1; $i <= 5; $i++) {
        $destField = "destination" . $i;
        if (!empty(trim($_POST[$destField]))) {
            $destinations[] = trim($_POST[$destField]);
        }
    }
    
    // Process image uploads
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    // Initialize image variables
    $packImage = null;
    $topLeftImage = null;
    $bottomLeftImage = null;
    
    // Handle main image upload
    if (!empty($_FILES['package_image']['name'])) {
        $packImage = $targetDir . time() . "_" . basename($_FILES['package_image']['name']);
        if (move_uploaded_file($_FILES['package_image']['tmp_name'], $packImage)) {
            // Successfully uploaded
        } else {
            echo "<script>alert('Error uploading main image.');</script>";
            $packImage = null;
        }
    }
    
    // Handle sub image 1 upload
    if (!empty($_FILES['package_image1']['name'])) {
        $topLeftImage = $targetDir . time() . "_" . basename($_FILES['package_image1']['name']);
        if (move_uploaded_file($_FILES['package_image1']['tmp_name'], $topLeftImage)) {
            // Successfully uploaded
        } else {
            echo "<script>alert('Error uploading sub image 1.');</script>";
            $topLeftImage = null;
        }
    }
    
    // Handle sub image 2 upload
    if (!empty($_FILES['package_image2']['name'])) {
        $bottomLeftImage = $targetDir . time() . "_" . basename($_FILES['package_image2']['name']);
        if (move_uploaded_file($_FILES['package_image2']['tmp_name'], $bottomLeftImage)) {
            // Successfully uploaded
        } else {
            echo "<script>alert('Error uploading sub image 2.');</script>";
            $bottomLeftImage = null;
        }
    }
    
    // Build the update query
    $sql = "UPDATE tbtourpackages SET 
            locationID = ?, packTitle = ?, packType = ?, activityType = ?, 
            pricePerPerson = ?, packDuration = ?, packfeatures = ?, packDetails = ?, 
            updationDate = NOW()";
    
    $params = array();
    $paramTypes = "";
    
    // Add parameters in order
    $params[] = $locationID;
    $params[] = $packTitle;
    $params[] = $packType;
    $params[] = $actType;
    $params[] = $pricePerPerson;
    $params[] = $packDuration;
    $params[] = $packFeatures;
    $params[] = $packDetails;
    $paramTypes = "ssssisss";
    
    // Add image fields to query if they were uploaded
    if ($packImage !== null) {
        $sql .= ", packImage = ?";
        $params[] = $packImage;
        $paramTypes .= "s";
    }
    
    if ($topLeftImage !== null) {
        $sql .= ", topLeftImage = ?";
        $params[] = $topLeftImage;
        $paramTypes .= "s";
    }
    
    if ($bottomLeftImage !== null) {
        $sql .= ", buttomLeftImage = ?";
        $params[] = $bottomLeftImage;
        $paramTypes .= "s";
    }
    
    $sql .= " WHERE packID = ?";
    $params[] = $packID;
    $paramTypes .= "i";
    
    // Prepare and execute the update
    $stmt = $conn->prepare($sql);
    
    // Bind parameters dynamically
    $bindParams = array($paramTypes);
    for ($i = 0; $i < count($params); $i++) {
        $bindParams[] = &$params[$i];
    }
    
    call_user_func_array(array($stmt, 'bind_param'), $bindParams);
    
    if ($stmt->execute()) {
        // Update destinations
        // First delete existing destinations for this location
        $deleteSql = "DELETE FROM tbdestinaton WHERE locationID = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("i", $locationID);
        $deleteStmt->execute();
        $deleteStmt->close();
        
        // Insert new destinations
        if (!empty($destinations)) {
            $insertSql = "INSERT INTO tbdestinaton (locationID, destinationName) VALUES (?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            
            foreach ($destinations as $destination) {
                $insertStmt->bind_param("is", $locationID, $destination);
                $insertStmt->execute();
            }
            $insertStmt->close();
        }
        
        echo "<script>alert('Package updated successfully!'); window.location.href='managepk.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error updating package: " . addslashes($stmt->error) . "');</script>";
    }
    
    $stmt->close();
}

// DATA RETRIEVAL CODE (for displaying existing data)
if ($packID > 0) {
    // Fetch package data from tbtourpackages
    $sql = "SELECT * FROM tbtourpackages WHERE packID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $packID);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $packData = $result->fetch_assoc();
        
        // Fetch destinations from tbdestination for this location
        $destSql = "SELECT destinationName FROM tbdestinaton WHERE locationID = ?";
        $destStmt = $conn->prepare($destSql);
        $destStmt->bind_param("i", $packData['locationID']);
        $destStmt->execute();
        $destResult = $destStmt->get_result();
        
        $i = 1;
        while ($row = $destResult->fetch_assoc()) {
            $destinations["destination$i"] = $row['destinationName'];
            $i++;
        }
        $destStmt->close();
    } else {
        echo "<script>alert('Package not found!'); window.location.href='managepk.php';</script>";
        exit();
    }
    $stmt->close();
} else {
    echo "<script>alert('Invalid package ID!'); window.location.href='managepk.php';</script>";
    exit();
}

$conn->close();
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
        .sidebar {
            width: 200px;
            background-color: #222;
            color: white;
            position: fixed;
            height: 100%;
            padding-top: 20px;
        }
        .sidebar h2 {
            text-align: center;
        }
        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }
        .sidebar ul li {
            padding: 15px;
            text-align: left;
            cursor: pointer;
        }
        .sidebar ul li:hover {
            background-color: #575757;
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
        /* Image preview and upload styling */
        .image-upload-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .current-image {
            max-width: 200px;
            max-height: 150px;
            border: 1px solid #ddd;
            padding: 5px;
            border-radius: 4px;
        }
        .image-upload-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .custom-file-input {
            position: relative;
            display: inline-block;
        }
        .custom-file-input input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        .custom-file-input-label {
            display: inline-block;
            padding: 8px 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f8f8f8;
            color: #555;
            cursor: pointer;
        }
        .custom-file-input-label:hover {
            background-color: #e9e9e9;
        }
        .no-image {
            color: #888;
            font-style: italic;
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
        <span style="padding-left: 1200px";><a href="managepk.php" style="color: #000000;">Back<<</a></span>
        </nav>

        <nav>
            <div class="header">
                <h1 style="text-align: center;">TOURISM MANAGEMENT SYSTEM</h1>
            </div>
        </nav>
        <section class="form-section">
            <h1>Update Package</h1>
             <form id="packageForm" method="POST" enctype="multipart/form-data">
                <!-- Hidden field to store packID -->
                <input type="hidden" name="packID" value="<?php echo $packData['packID']; ?>">
                
                <div class="form-row">
                    <label for="locationid">Location ID</label>
                    <input type="number" id="locationid" name="locationid" 
                           value="<?php echo htmlspecialchars($packData['locationID']); ?>">
                </div>
                <div class="form-row">
                    <label for="package_title">Package Title</label>
                    <input type="text" id="package_title" name="package_title" 
                           value="<?php echo htmlspecialchars($packData['packTitle']); ?>">
                </div>
        
                <div class="form-row">
                    <label for="package_type">Package Type</label>
                    <input type="text" id="package_type" name="package_type" 
                           value="<?php echo htmlspecialchars($packData['packType']); ?>" required>
                </div>

                <div class="form-row">
                    <label for="actType">Activity Type</label>
                    <input type="text" id="actType" name="actType" 
                           value="<?php echo htmlspecialchars($packData['activityType']); ?>" required>
                </div>

                <div class="form-row">
                    <label for="package_price">Package Price in USD</label>
                    <input type="number" id="package_price" name="package_price" 
                           value="<?php echo htmlspecialchars($packData['pricePerPerson']); ?>" required>
                </div>

                <div class="form-row">
                    <label for="package_duration">Package Duration</label>
                    <input type="number" id="package_duration" name="package_duration" 
                           value="<?php echo htmlspecialchars($packData['packDuration']); ?>" required>
                </div>
                
                <div class="form-row">
                    <label for="package_features">Package Features</label>
                    <input type="text" id="package_features" name="package_features" 
                           value="<?php echo htmlspecialchars($packData['packfeatures']); ?>" required>
                </div>
                
                <div class="form-row">
                    <label for="package_details">Package Details</label>
                    <textarea id="package_details" name="package_details" rows="5"><?php echo htmlspecialchars($packData['packDetails']); ?></textarea>
                </div>
                
                <p>
                <div class="form-row"><label for="destination">Destinations</label>
                <input type="text" id="destination1" name="destination1" placeholder="destination1" 
                       value="<?php echo isset($destinations['destination1']) ? htmlspecialchars($destinations['destination1']) : ''; ?>">&nbsp
                <input type="text" id="destination2" name="destination2" placeholder="destination2" 
                       value="<?php echo isset($destinations['destination2']) ? htmlspecialchars($destinations['destination2']) : ''; ?>">&nbsp
                <input type="text" id="destination3" name="destination3" placeholder="destination3" 
                       value="<?php echo isset($destinations['destination3']) ? htmlspecialchars($destinations['destination3']) : ''; ?>">&nbsp
                <input type="text" id="destination4" name="destination4" placeholder="destination4" 
                       value="<?php echo isset($destinations['destination4']) ? htmlspecialchars($destinations['destination4']) : ''; ?>">&nbsp
                <input type="text" id="destination5" name="destination5" placeholder="destination5" 
                       value="<?php echo isset($destinations['destination5']) ? htmlspecialchars($destinations['destination5']) : ''; ?>"></div>
                </p>
                
                <div class="form-row">
                    <label>Package Image</label>
                    <div class="image-upload-container">
                        <div class="image-upload-wrapper">
                            <img src="<?php echo !empty($packData['packImage']) ? $packData['packImage'] : 'placeholder.jpg'; ?>" 
                                 alt="Current Package Image" class="current-image" id="mainImagePreview">
                            <div class="custom-file-input">
                                <input type="file" id="package_image" name="package_image" accept="image/*">
                                <label for="package_image" class="custom-file-input-label">Change Image</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <label>Sub Image 1</label>
                    <div class="image-upload-container">
                        <div class="image-upload-wrapper">
                            <img src="<?php echo !empty($packData['topLeftImage']) ? $packData['topLeftImage'] : 'placeholder.jpg'; ?>" 
                                 alt="Current Sub Image 1" class="current-image" id="subImage1Preview">
                            <div class="custom-file-input">
                                <input type="file" id="package_image1" name="package_image1" accept="image/*">
                                <label for="package_image1" class="custom-file-input-label">Change Image</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <label>Sub Image 2</label>
                    <div class="image-upload-container">
                        <div class="image-upload-wrapper">
                            <img src="<?php echo !empty($packData['buttomLeftImage']) ? $packData['buttomLeftImage'] : 'placeholder.jpg'; ?>" 
                                 alt="Current Sub Image 2" class="current-image" id="subImage2Preview">
                            <div class="custom-file-input">
                                <input type="file" id="package_image2" name="package_image2" accept="image/*">
                                <label for="package_image2" class="custom-file-input-label">Change Image</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" name="update">UPDATE</button>
                    <button type="button" id="resetBtn" style="background-color: red;">RESET</button>
                </div>
            </form>
        </section>
    </div>

    <script>
        // Store original values for reset functionality
        const originalValues = {
            package_name: "Paris and Switzerland",
            package_type: "Group Package",
            package_location: "Paris and Switzerland",
            package_price: "6000",
            package_features: "Round trip Economy class airfare valid for the duration of the holiday - Airport taxes - Accommodation for 3 nights in",
            package_details: "Pick this holiday for a relaxing vacation in Paris and Switzerland. Your tour embarks from Paris. Enjoy an excursion to popular attractions like the iconic Eiffel Tower. After experiencing the beautiful city, you will drive past mustard fields through Burgundy to reach Switzerland. While there, you can opt for a tour to Interlaken and then to the Trummelbach Falls. Photostop at Zurich Lake and a cable car ride to Mt. Ttilis are the main highlights of the holiday.",
            mainImage: "current_package_image.jpg",
            subImage1: "current_sub_image1.jpg",
            subImage2: "current_sub_image2.jpg"
        };

        // Image preview functionality
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        let previewId;
                        if (e.target.id === 'package_image') {
                            previewId = 'mainImagePreview';
                        } else if (e.target.id === 'package_image1') {
                            previewId = 'subImage1Preview';
                        } else if (e.target.id === 'package_image2') {
                            previewId = 'subImage2Preview';
                        }
                        document.getElementById(previewId).src = event.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        });

        // Reset functionality
        document.getElementById('resetBtn').addEventListener('click', function() {
            // Reset form fields
            document.getElementById('package_name').value = "";
            document.getElementById('package_type').value = "";
            document.getElementById('package_location').value = "";
            document.getElementById('package_price').value = "";
            document.getElementById('package_features').value = "";
            document.getElementById('package_details').value = "";
            
            // Reset file inputs
            document.getElementById('package_image').value = "";
            document.getElementById('package_image1').value = "";
            document.getElementById('package_image2').value = "";
            
            // Reset image previews to default (empty)
            document.getElementById('mainImagePreview').src = "";
            document.getElementById('subImage1Preview').src = "";
            document.getElementById('subImage2Preview').src = "";
            
            // You can also reset to original values if preferred
            // document.getElementById('package_name').value = originalValues.package_name;
            // document.getElementById('package_type').value = originalValues.package_type;
            // ... and so on for other fields
            // document.getElementById('mainImagePreview').src = originalValues.mainImage;
            // ... and so on for other images
        });
    </script>
</body>
</html>