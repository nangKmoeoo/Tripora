
<?php
session_start();
include('includes/configure.php');
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_name']) || !isset($_SESSION['user_email']) || !isset($_SESSION['u_ID'])) {
    header("Location: login.php");
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $uID = $_POST['uID'];
    $packID = $_POST['packID'];
    $fullName = $_POST['fullName'];
    $phNo = $_POST['phNo'];
    $nationality = $_POST['nationality'];
    $touristEmail = $_POST['touristEmail'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $traveldate = $_POST['travelDate'];
    $noOfPerson = $_POST['noOfPerson'];
    $hotelType = $_POST['accomodationType'];
    $TotalPrice = $_POST['tprice'];
    $status ='Pending';
    
    // Remove " USD" and "$" from the price if present
    $TotalPrice = str_replace([' USD', '$', ' '], '', $TotalPrice);
    $TotalPrice = floatval($TotalPrice);
    
    // Convert date format from YYYY-MM-DD to DD/MM/YY
    //$traveldate = date('y/m/d', strtotime($traveldate));

    if (!preg_match('/^09\d{9}$/', $phNo)) {
    die("Invalid phone number format");
}
    // Insert into database
    $sql = "INSERT INTO tbbooking (uID, packID, fullName, phNo, nationality, touristEmail, gender, age, traveldate, noOfPerson, hotelType, TotalPrice, status, bookingDate) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisssssissiis", $uID, $packID, $fullName, $phNo, $nationality, $touristEmail, $gender, $age, $traveldate, $noOfPerson, $hotelType, $TotalPrice, $status);
    
    if ($stmt->execute()) {
        // Get the last inserted booking ID
        $bookingID = $stmt->insert_id;
        
        // Store bookingID and TotalPrice in session for payment page
        $_SESSION['bookingID'] = $bookingID;
        $_SESSION['TotalPrice'] = $TotalPrice;
        
        // Redirect to payment page
        header("Location: payment.php");

         
        exit();
    } else {
        $error_message = "Error: " . $stmt->error;
    }
    
    $stmt->close();
}

$uID = $_SESSION['u_ID'];
$username = $_SESSION['user_name'];
$email = $_SESSION['user_email'];

// Get package ID from URL
//$pid = intval($_GET['pkgid']);
$pid = isset($_GET['pkgid']) ? intval($_GET['pkgid']) : 0;


// Fetch package details
$sql = "SELECT p.*, l.locationName 
        FROM tbtourpackages p 
        JOIN location l ON p.locationID = l.locationID
        WHERE p.packID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $pid);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

// Fetch all hotels for this location to use in JavaScript
$hotels = [];
$hotelQuery = "SELECT hotelID, hotelName, locationID, hotelType, pricePerNight 
               FROM tbhotel 
               WHERE locationID = ?";
$hotelStmt = $conn->prepare($hotelQuery);
$hotelStmt->bind_param("i", $package['locationID']);
$hotelStmt->execute();
$hotelResult = $hotelStmt->get_result();

while ($row = $hotelResult->fetch_assoc()) {
    $hotels[] = $row;
}

// Fetch destinations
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



$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>Tripora</title>
      <link rel="icon" href="images/iconlg.png" type="x-icon">
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="images/fevicon.png" type="image/gif" />
      <!-- Tweaks for older IEs-->
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
      <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
      <link rel="stylesheet" href="css/nice-select.css">
      <link rel="stylesheet" href="css/bootstrap-datepicker.min.css">
      <link rel="stylesheet" href="css/niceCountryInput.css">
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->

<!--wy add-->   <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Registration Form</title>
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--dark-color);
            line-height: 1.6;
        }
        .container1 {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            text-align: center;
            color: #73bd24;
            margin-bottom: 30px;
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .radio-option input {
            width: auto;
        }
        
        button {
            background-color: #73bd24;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-weight: 500;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        button:hover {
            background-color: #a9b9bdd0;
        }
        
        .required:after {
            content: " *";
            color: var(--accent-color);
        }
        
        .form-note {
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .container1 {
                padding: 20px;
                margin: 20px;
            }
        }

        #checkPriceBtn {
    background-color: #f39c12;
    color: white;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    font-weight: 500;
    transition: background-color 0.3s;
    margin-top: 25px;
}

#checkPriceBtn:hover {
    background-color: #e67e22;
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
    </style><!--wy add-->

        <script>
        // Pass PHP data to JavaScript
        var hotelData = <?php echo json_encode($hotels); ?>;
        var packageData = {
            pricePerPerson: <?php echo $package['pricePerPerson'] ?? $package['packPrice'] ?? 0; ?>,
            duration: <?php echo $package['packDuration']; ?>,
            locationID: <?php echo $package['locationID']; ?>
        };
    </script>
</head>
   <!-- body --> 

  
   <body class="main-layout inner_page">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div> 
      <!-- end loader -->
       
      <!-- header -->
      <div class="header">
         <div class="top_header">
            <div class="container">
               <div class="row">
                  <div class="col-md-12">
                     <div class="select_main">
                        <div class="sign">
                           <span style="width: 70px;"><img src="images/logo (2).png" type="x-icon"/></span> 
                           <span> <a href="signupp.php">Sign Up</a> </span>   
                        </div>
                        <ul class="top_infomation">
                           <li><img src="images/ti_call.png" alt="#"/>Call : +95 9954345678</li>
                           <li><img src="images/ti_mail.png" alt="#"/><a href="Javascript:void(0)"> tripora@gmail.com</a></li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="header_midil">
            <div class="container">
               <div class="row d_flex">
                  <div class=" col-md-2 col-sm-3 logo_section">
                     <div class="full">
                        <div class="center-desk">
                           
                        </div>
                     </div>
                  </div>
                  <div class="col-sm-9 col-md-8">
                     <nav class="navigation navbar navbar-expand-md navbar-dark ">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarsExample04">
                           <ul class="navbar-nav mr-auto">
                               <li class="nav-item">
                                 <a class="nav-link" href="index.php">Home</a>
                              </li>
 <li class="nav-item dropdown">
   <a class="nav-link dropdown-toggle" href="#" id="tourDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
      Tour
   </a>
   <div class="dropdown-menu" aria-labelledby="tourDropdown">
      <a class="dropdown-item" href="pakages.php?region=Northern%20Myanmar">Northern myanmar</a>
      <a class="dropdown-item" href="pakages.php?region=Eastern%20Myanmar">Eastern Myanmar</a>
      <a class="dropdown-item" href="pakages.php?region=Central%20Myanmar">Central Myanmar</a>
      <a class="dropdown-item" href="pakages.php?region=Western%20Myanmar">Western Myanmar</a>
      <a class="dropdown-item" href="pakages.php?region=Lower%20Myanmar">Lower Myanmar</a>
      <a class="dropdown-item" href="pakages.php?region=Southern%20Myanmar">Southern Myanmar</a>
      
   </div>
</li>
                              <li class="nav-item">
                                 <a class="nav-link" href="pakages.php">Pakages </a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="about.php">About</a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="contact.php">Contact Us</a>
                              </li>
                           </ul>
                        </div>
                     </nav>
                  </div>
                  
                  <div class="col-md-2 d_none">
                     <div class="user-menu">
                        <div class="user-toggle" id="userMenuToggle">
                           <div class="user-avatar">
                              <?php echo substr($username, 0, 1); ?>
                           </div>
                           <span><?php echo $username ?></span>
                           <i class="fa fa-caret-down" aria-hidden="true" style="margin-left: 5px;"></i>
                        </div>
                        <div class="user-dropdown" id="userDropdown">
                           <div class="user-info">
                              <div class="username"><?php echo $username ?></div>
                              <div class="email"><?php echo $email ?></div>
                           </div>
                           <div class="dropdown-divider"></div>
                           <a href="profile.php" class="dropdown-item">Profile</a>
                           
                           <div class="dropdown-divider"></div>
                           <a href="logout.php" class="dropdown-item logout-item">
                              <i class="fa fa-sign-out" aria-hidden="true"></i> Logout
                           </a>
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </div>
      </div>
      <!-- end header inner -->
      <!-- end header -->
      
       <div class="container1">
        <h1>Fill to Book</h1>

        <form id="touristForm" method="POST" action="">
            
            <div class="form-group">
                <div class="subdestinations" style=" text-align: center; color: #588df3;">
            <span style="background-color: #e5fde6d0; padding: 10px; font-weight:bold; border-radius: 25px; text-size: 10px;"><?php echo $package['packTitle'] ?></span>
   </div>
                <!--<p style=" text-align: center; color: #588df3"> Taunggyi-Aungban-Kalaw</p>-->
    </div>
         <input type="hidden" name="uID" value="<?php echo $uID ?>">
        <input type="hidden" id="packID" name="packID" value="<?php echo $pid; ?>">
        <input type="hidden" id="pricePerPerson" value="<?php echo $package['pricePerPerson'] ?? $package['packPrice'] ?? 0; ?>">
        <input type="hidden" id="packageDuration" value="<?php echo $package['packDuration']; ?>">
        <input type="hidden" id="packageLocationID" value="<?php echo $package['locationID']; ?>">

            <div class="form-group">
                <label for="fullName" class="required">Full Name</label>
                <input type="text" id="fullName" name="fullName" required placeholder="Enter your full name">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="phNo" class="required">Phone Number</label>
                    <input type="tel" id="phNo" name="phNo" required pattern="^09\d{9}$" maxlength="11" placeholder="09xxxxxxxxx">
                </div>
                
                <div class="form-group">
                    <label for="touristEmail" class="required">Email</label>
                    <input type="email" id="touristEmail" name="touristEmail" required placeholder="Enter email address">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nationality" class="required">Nationality</label>
                    <select id="nationality" name="nationality" required>
                        <option value="">Select nationality</option>
                        <option value="local">Local</option>
                        <option value="foreigner">Foreigner</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="gender" class="required">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="group">Group</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="age" class="required">Age</label>
                    <input type="number" id="age" name="age" required min="18" max="120" placeholder="Enter age">
                </div>
                
                <div class="form-group">
                    <label for="travelDate" class="required">Travel Date</label>
                    <input type="date" id="travelDate" name="travelDate" required>
                </div>
            </div>
            
            <div class="form-row">
                                <div class="form-group">
                    <label for="accomodationType" class="required">Accommodation Type</label>
                      <select id="accomodationType" name="accomodationType" required>
                        <option value="">Select accommodation type</option>
                        <option value="1 Star">1 Stars</option>
                        <option value="2 Stars">2 Stars</option>
                        <option value="3 Stars">3 Stars</option>
                        <option value="4 Stars">4 Stars</option>
                        <option value="5 Stars">5 Stars</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="noOfPerson" class="required">Number of Persons</label>
                    <input type="number" id="noOfPerson" name="noOfPerson" required min="1" max="20" placeholder="1-20">
                    <p class="form-note">Maximum 20 persons</p>
                </div>              
                </div>
 <div class="form-row">
    <div class="form-group">
        <input type="text" id="tprice" name="tprice" style="color: #f39c12; text-align: center; font-weight:bold;" readonly>
    </div>
    <button type="submit">Submit</button>
</div>
</div>      
        </form>
    </div>
      <!--  footer -->
     <?php include('includes/footer.php');?>
      <!-- end footer -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
      <script src="js/jquery.nice-select.min.js"></script>
      <!-- sidebar -->
      <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
      <script src="js/bootstrap-datepicker.min.js"></script>
      <script src="js/niceCountryInput.js"></script>
      <script src="js/custom.js"></script>
      <script>  AOS.init();
            
 document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('touristForm');
            const nationalitySelect = document.getElementById('nationality');
            
           // Form validation
            form.addEventListener('submit', function(e) {
                
                // Validate number of persons
                const noOfPerson = document.getElementById('noOfPerson');
                if (noOfPerson.value < 1 || noOfPerson.value > 20) {
                    alert('Number of persons must be between 1 and 20');
                    return;
                }
                
                // Validate age
                const age = document.getElementById('age');
                if (age.value < 0 || age.value > 120) {
                    alert('Please enter a valid age');
                    return;
                }

                // Validate that price has been calculated
                const totalPrice = document.getElementById('tprice').value;
                if (!totalPrice || totalPrice === '0.00 USD') {
                    alert('Please fill all required fields to calculate price');
                    e.preventDefault();
                    return;
                }

            });
        });

document.getElementById('touristForm').addEventListener('submit', function(event) {
    // Validate phone number to ensure it's an integer
    let phNo = document.getElementById('phNo').value;
    let age = document.getElementById('age').value;
    let noOfPerson = document.getElementById('noOfPerson').value;
    
    if (!Number.isInteger(parseInt(phNo)) || isNaN(phNo) || phNo.includes('.')) {
        alert('Phone Number must be an integer.');
        event.preventDefault();
        return false;
    }

    if (!Number.isInteger(parseInt(age)) || isNaN(age) || age.includes('.')) {
        alert('Age must be an integer.');
        event.preventDefault();
        return false;
    }

    if (!Number.isInteger(parseInt(noOfPerson)) || isNaN(noOfPerson) || noOfPerson.includes('.')) {
        alert('Number of Persons must be an integer.');
        event.preventDefault();
        return false;
    }
});

      </script>

 <!-- Add this JavaScript for price calculation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            function calculateTotalPrice() {
                // Get values from form
                const noOfPerson = parseInt(document.getElementById('noOfPerson').value) || 0;
                const pricePerPerson = parseFloat(document.getElementById('pricePerPerson').value) || 0;
                const packageDuration = parseInt(document.getElementById('packageDuration').value) || 0;
                const accommodationType = document.getElementById('accomodationType').value;
                const locationID = document.getElementById('packageLocationID').value;
               
                 // Check if all required fields are filled
                if (noOfPerson < 1 || !accommodationType) {
                    document.getElementById('tprice').value = '';
                    return;
                }
                
                // Filter hotels by selected type and location
                const filteredHotels = hotelData.filter(hotel => 
                    hotel.hotelType === accommodationType && 
                    hotel.locationID == packageData.locationID
                );
                
                // Calculate average price for this hotel category
                let hotelPricePerNight = 0;
                if (filteredHotels.length > 0) {
                    const totalPrice = filteredHotels.reduce((sum, hotel) => sum + parseFloat(hotel.pricePerNight), 0);
                    hotelPricePerNight = totalPrice / filteredHotels.length;
                } else {
                    // If no hotels found, use a default value based on star rating
                    const starValue = parseInt(accommodationType.charAt(0));
                    hotelPricePerNight = 30 * starValue; // Default pricing formula
                }
                
                // Calculate total price
                const packageCost = packageData.pricePerPerson * noOfPerson;
                const hotelCost = hotelPricePerNight * noOfPerson * packageData.duration;
                const totalPrice = packageCost + hotelCost;
                
                // Update the total price field
                document.getElementById('tprice').value = '$' + totalPrice.toFixed(2);
            }
            
            // Add event listeners to recalculate when fields change
            document.getElementById('noOfPerson').addEventListener('input', calculateTotalPrice);
            document.getElementById('accomodationType').addEventListener('change', calculateTotalPrice);
           
            calculateTotalPrice();
        });
    </script>

                <script>
         // Toggle user dropdown
         document.getElementById('userMenuToggle').addEventListener('click', function() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
         });
         
         // Close dropdown when clicking outside
         window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('userDropdown');
            const toggle = document.getElementById('userMenuToggle');
            
            if (!toggle.contains(e.target) && !dropdown.contains(e.target)) {
               dropdown.classList.remove('show');
            }
         });
      </script>
   </body>
</html>