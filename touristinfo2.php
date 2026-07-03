
<?php
session_start();
include('includes/configure.php');
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_name']) || !isset($_SESSION['user_email'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['u_ID'])) {
    // Redirect to login page or show error
    header("Location: login.php");
    exit();
}



// Fetch all packages for dropdown
$packages = [];
$packageQuery = "SELECT packID, packTitle, packDuration FROM tbtourpackages";
$packageResult = $conn->query($packageQuery);
if ($packageResult && $packageResult->num_rows > 0) {
    while ($row = $packageResult->fetch_assoc()) {
        $packages[] = $row;
    }
}

// Fetch all hotels for dropdown
$hotels = [];
$hotelQuery = "SELECT hotelID, hotelName, locationID, hotelType, pricePerNight FROM tbhotel";
$hotelResult = $conn->query($hotelQuery);
if ($hotelResult && $hotelResult->num_rows > 0) {
    while ($row = $hotelResult->fetch_assoc()) {
        $hotels[] = $row;
    }
}

$pid = intval($_GET['pkgid']); // Get the ID from URL
$lid = intval($_GET['pkgid']); // Get the LID from URL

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

$uID = $_SESSION['u_ID'];
// Now you can use the session data
$username = $_SESSION['user_name'];
$email = $_SESSION['user_email'];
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
      <title>trovol</title>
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
    </style><!--wy add-->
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
                           <div class="niceCountryInputSelector se_flag" style="width: 200px;" data-selectedcountry="US" data-showspecial="false" data-showflags="true" data-i18nall="All selected"
                              data-i18nnofilter="No selection" data-i18nfilter="Filter" data-onchangecallback="onChangeCallback" />
                           </div>
                           <span> <a href="javascript:void(0)">Sign Up</a> </span>   
                        </div>
                        <ul class="top_infomation">
                           <li><img src="images/ti_call.png" alt="#"/>Call : +1234567890</li>
                           <li><img src="images/ti_mail.png" alt="#"/><a href="Javascript:void(0)"> demo@gmail.com</a></li>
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
                           <div class="logo">
                              <a href="index.html"><img src="images/logo.png" alt="#" /></a>
                           </div>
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
                              <li class="nav-item">
                                 <a class="nav-link" href=" ">Tour</a>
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
                  <div class="col-md-2  d_none">
                    <ul class="email text_align_right">
                        <li><a href="Javascript:void(0)"><i class="fa fa-user" aria-hidden="true"></i></a></li>
                        <li><p style="color:#ffffff;"><?php echo $username ?></li>
                        <!--<li><a href="Javascript:void(0)"><i class="fa fa-search" aria-hidden="true"></i>   </a></li>-->
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- end header inner -->
      <!-- end header -->
      
       <div class="container1">
        <h1>Fill to Book</h1>
        
        <form id="touristForm">
            
            <div class="form-group">
                <div class="subdestinations" style=" text-align: center; color: #588df3;">
            <span style="background-color: #e5fde6d0; padding: 10px; font-weight:bold; border-radius: 25px; text-size: 10px;"><?php echo $package['packTitle'] ?></span>
   </div>
                <!--<p style=" text-align: center; color: #588df3"> Taunggyi-Aungban-Kalaw</p>-->
    </div>
            <input type="hidden" name="uID" value="<?php echo $uID ?>">
            <div class="form-group">
                <label for="fullName" class="required">Full Name</label>
                <input type="text" id="fullName" name="fullName" required placeholder="Enter your full name">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="phNo" class="required">Phone Number</label>
                    <input type="tel" id="phNo" name="phNo" required placeholder="Enter phone number">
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
                    <input type="number" id="age" name="age" required min="1" max="120" placeholder="Enter age">
                </div>
                
                <div class="form-group">
                    <label for="travelDate" class="required">Travel Date</label>
                    <input type="date" id="travelDate" name="travelDate" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="noOfPerson" class="required">Number of Persons</label>
                    <input type="number" id="noOfPerson" name="noOfPerson" required min="1" max="20" placeholder="1-20">
                    <p class="form-note">Maximum 20 persons</p>
                </div>
                
                <div class="form-group">
                    <label for="accomodationType" class="required">Accommodation Type</label>
                      <select id="accomodationType" name="accomodationType" required>
                        <option value="">Select accommodation type</option>
                        <option value="1">1 Stars</option>
                        <option value="2">2 Stars</option>
                        <option value="3">3 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="5">5 Stars</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
    <div class="form-group">
        <button type="button" onclick= calculateTotalPrice(); id="checkPriceBtn" style="background-color: #f39c12; margin-top: 25px;">Check Price</button>
    </div>
    <div class="form-group">
        <label for="tprice">Total Price</label>
        <input type="text" id="tprice" name="tprice" readonly>
    </div>
</div>
            <!--<div class="form-row">
                <div class="form-group">
                    <h3 style="padding-top:10px; padding-left:270px;">Total Price</h3>
                </div>
                <div class="form-group">
                    <input type="text" id="tprice" name="tprice" readonly>
               </div>
            </div>-->
            <button type="submit">Submit</button>
        </form>
    </div>
      <!--  footer -->
     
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
            const passportGroup = document.getElementById('passportGroup');
            const nrcGroup = document.getElementById('nrcGroup');
            
            // Initially hide both document fields
            passportGroup.style.display = 'none';
            nrcGroup.style.display = 'none';
            
            // Show/hide passport or NRC based on nationality
            nationalitySelect.addEventListener('change', function() {
                if (this.value === 'foreigner') {
                    passportGroup.style.display = 'block';
                    nrcGroup.style.display = 'none';
                    document.getElementById('passportNo').required = true;
                    document.getElementById('nrc').required = false;
                } else if (this.value === 'local') {
                    passportGroup.style.display = 'none';
                    nrcGroup.style.display = 'block';
                    document.getElementById('passportNo').required = false;
                    document.getElementById('nrc').required = true;
                } else {
                    passportGroup.style.display = 'none';
                    nrcGroup.style.display = 'none';
                    document.getElementById('passportNo').required = false;
                    document.getElementById('nrc').required = false;
                }
            });
            
            // Form validation
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validate number of persons
                const noOfPerson = document.getElementById('noOfPerson');
                if (noOfPerson.value < 1  noOfPerson.value > 20) {
                    alert('Number of persons must be between 1 and 20');
                    return;
                }
                
                // Validate age
                const age = document.getElementById('age');
                if (age.value < 0  age.value > 120) {
                    alert('Please enter a valid age');
                    return;
                }
                
                // If all validations pass
                alert('Form submitted successfully!');
                form.reset();
                
                // Reset document fields visibility
                passportGroup.style.display = 'none';
                nrcGroup.style.display = 'none';
            });
        });

// local=nrc need foregin =passport need
 document.addEventListener("DOMContentLoaded", function() {
  // Get the nationality dropdown and the fields for passport and NRC
  const nationalitySelect = document.getElementById('nationality');
  const passportField = document.getElementById('touristID');
  const nrcField = document.getElementById('uID');
  
  // Function to check nationality and adjust field requirements
  /**function checkNationality() {
    const nationality = nationalitySelect.value;
    
    if (nationality === "local") {
      // If "Local" is selected, make NRC required and hide Passport field
      nrcField.setAttribute("required", "true");
      passportField.removeAttribute("required");
    } else if (nationality === "foreigner") {
      // If "Foreigner" is selected, make Passport required and hide NRC field
      passportField.setAttribute("required", "true");
      nrcField.removeAttribute("required");
    } else {
      // If no nationality is selected, remove both requirements
      passportField.removeAttribute("required");
      nrcField.removeAttribute("required");
    }
  }**/

  // Trigger the function when the nationality changes
  //nationalitySelect.addEventListener("change", checkNationality);

  // Initial check in case the form is pre-filled or the user returns to the form
  //checkNationality();
});
// local=nrc need foregin =passport need
 
// phone num = integer
document.getElementById('touristForm').addEventListener('submit', function(event) {
    // Validate phone number to ensure it's an integer
    let phNo = document.getElementById('phNo').value;
    let age = document.getElementById('age').value;
    let noOfPerson = document.getElementById('noOfPerson').value;
    
    if (!Number.isInteger(parseInt(phNo))  isNaN(phNo)  phNo.includes('.')) {
        alert('Phone Number must be an integer.');
        event.preventDefault();
        return false;
    }

    if (!Number.isInteger(parseInt(age))  isNaN(age)  age.includes('.')) {
        alert('Age must be an integer.');
        event.preventDefault();
        return false;
    }

    if (!Number.isInteger(parseInt(noOfPerson))  isNaN(noOfPerson)  noOfPerson.includes('.')) {
        alert('Number of Persons must be an integer.');
        event.preventDefault();
        return false;
    }
});
// phone num = integer
// Function to calculate total price
function calculateTotalPrice() {
    // Get values from form
    const noOfPerson = parseInt(document.getElementById('noOfPerson').value) || 0;
    const packageSelect = document.getElementById('packID');
    const hotelSelect = document.getElementById('hotelID');
    
    // Get selected package duration
    const packageDuration = packageSelect.options[packageSelect.selectedIndex]?.getAttribute('data-duration') || 0;
    
    // Get selected hotel price
    const hotelPrice = hotelSelect.options[hotelSelect.selectedIndex]?.getAttribute('data-price') || 0;
    
    // Calculate total price
    const totalPrice = noOfPerson * hotelPrice * packageDuration; // (pricePerperson * noOfPerson)+(hotelPrice * noOfPerson )
    
    // Update the total price field
    document.getElementById('tprice').value = totalPrice.toFixed(2);
}

// Add event listeners to recalculate when any relevant field changes
document.addEventListener('DOMContentLoaded', function() {
    const noOfPersonInput = document.getElementById('noOfPerson');
    const packageSelect = document.getElementById('packID');
    const hotelSelect = document.getElementById('hotelID');
    
    if (noOfPersonInput) {
        noOfPersonInput.addEventListener('input', calculateTotalPrice);
    }
    if (packageSelect) {
        packageSelect.addEventListener('change', calculateTotalPrice);
    }
    if (hotelSelect) {
        hotelSelect.addEventListener('change', calculateTotalPrice);
    }
    
    // Initial calculation
    calculateTotalPrice();
});


      </script>
   </body>
</html>