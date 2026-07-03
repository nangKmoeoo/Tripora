
<?php
session_start();
include('includes/configure.php');

// Initialize variables

$hotelID = isset($_GET['hotelID']) ? intval($_GET['hotelID']) : 0;

// UPDATE PROCESSING CODE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    // Collect form data
    $hotelID = intval($_POST['hotelID']);
    //$locationID = trim($_POST['locationid']);
    $hotelName = trim($_POST['hotelName']);
    $hotelType = trim($_POST['hotelType']);
    $pricePerNight = trim($_POST['pricePerNight']);
    $hotelAddress = trim($_POST['hotelAddress']);
    $contactNumber = trim($_POST['contactNumber']);
    $hotelEmail = trim($_POST['hotelEmail']);
    
    
    // Build the update query
    $sql = "UPDATE tbhotel SET 
             hotelName = ?, hotelType = ?, pricePerNight = ?, 
            hotelAddress = ?, contactNumber = ?, hotelEmail = ? WHERE hotelID = ?";
    
    
    $stmt = $conn->prepare($sql);
    
    
    $stmt->bind_param("ssisisi", $hotelName, $hotelType, $pricePerNight, $hotelAddress, $contactNumber, $hotelEmail, $hotelID);

if($stmt->execute()){
    echo "<script>alert('Hotel updated successfully!'); window.location.href='updatehotels.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

    $stmt->close();
}

// DATA RETRIEVAL CODE (for displaying existing data)
if ($hotelID > 0) {
    // Fetch package data from tbtourpackages
    $sql = "SELECT * FROM tbhotel WHERE hotelID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $hotelID);
    $stmt->execute();
    $result = $stmt->get_result();
        
    $row = $result->fetch_assoc();

    $stmt->close();
} else {
    echo "<script>alert('Invalid hotel ID!'); window.location.href='managepk.php';</script>";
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
            <a href="updatehotels.php" style="color: #000000;">Back <<</a></span>
        
        </nav>
            <nav>
            <div class="header">
                <h1 style="text-align: center;">TOURISM MANAGEMENT SYSTEM</h1>
            </div>
        </nav>
        <section class="form-section">
            <h1>Update Hotel</h1>
             <form id="hotelForm" method="POST" enctype="multipart/form-data">
                <!-- Hidden field to store packID -->
                <input type="hidden" name="hotelID" value="<?php echo htmlspecialchars($row['hotelID']); ?>">
                
               <!-- <div class="form-row">
                    <label for="locationid">Location ID</label>
                    <input type="number" id="locationid" name="locationid" 
                           value=" ">
                </div>-->
                <div class="form-row">
                    <label for="hotelName">Hotel Name</label>
                    <input type="text" id="hotelName" name="hotelName" 
                           value="<?php echo htmlspecialchars($row['hotelName']); ?>">
                </div>
        
                <div class="form-row">
                    <label for="hotelType">Hotel Type</label>
                    <input type="text" id="hotelType" name="hotelType" 
                           value="<?php echo htmlspecialchars($row['hotelType']); ?>">
                </div>

                <div class="form-row">
                    <label for="pricePerNight">Price perNight_perPerson</label>
                    <input type="number" id="pricePerNight" name="pricePerNight" 
                           value="<?php echo htmlspecialchars($row['pricePerNight']); ?>">
                </div>

                <div class="form-row">
                    <label for="hotelAddress">Hotel Address</label>
                    <input type="text" id="hotelAddress" name="hotelAddress" 
                           value="<?php echo htmlspecialchars($row['hotelAddress']); ?>">
                </div>

                <div class="form-row">
                    <label for="contactNumber">Contact Number</label>
                    <input type="number" id="contactNumber" name="contactNumber" 
                           value="<?php echo htmlspecialchars($row['contactNumber']); ?>">
                </div>
                
                <div class="form-row">
                    <label for="hotelEmail">Hotel Email</label>
                    <input type="email" id="hotelEmail" name="hotelEmail" 
                           value="<?php echo htmlspecialchars($row['hotelEmail']); ?>">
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

        };


        // Reset functionality
        document.getElementById('resetBtn').addEventListener('click', function() {
            // Reset form fields
            document.getElementById('package_name').value = "";
            document.getElementById('package_type').value = "";
            document.getElementById('package_location').value = "";
            document.getElementById('package_price').value = "";
            document.getElementById('package_features').value = "";
            document.getElementById('package_details').value = "";
            
 
            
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