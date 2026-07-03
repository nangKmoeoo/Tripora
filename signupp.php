<?php
session_start();
include('includes/configure.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $cpassword = trim($_POST['cpassword']);

  

    // Check if passwords match
    if ($password !== $cpassword) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!'); window.history.back();</script>";
        exit();
    }

    // Check if email already exists
    $checkEmail = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists! Please login.'); window.location.href = 'loginn.php';</script>";
        exit();
    }

    // Determine userType
    $userType = (strpos($email, '@gmail.com') !== false) ? "user" : "guest";

// Hash password before insert
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Prepared insert
$insert = $conn->prepare(
    "INSERT INTO user (userType, email, uname, password) VALUES (?, ?, ?, ?)"
);
$insert->bind_param("ssss", $userType, $email, $name, $hashedPassword);

if ($insert->execute()) {
    // get inserted user safely
    $stmt = $conn->prepare("SELECT uID, uname, email FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    $_SESSION['u_ID'] = $row['uID'];
    $_SESSION['user_name'] = $row['uname'];
    $_SESSION['user_email'] = $row['email'];

    header("Location: index.php");
    exit;
} else {
    echo "<script>alert('Error occurred! Please try again.'); window.history.back();</script>";
    exit;
}

}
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
         <style>
         .force { text-decoration: underline !important; color: #e82121;}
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
                        </div>
                        <ul class="top_infomation">
                           <li><img src="images/ti_call.png" alt="#"/>Call : +1234567890</li>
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
                  <div class="col-md-2  d_none">
                     <ul class="email text_align_right">
                        <li><a href="Javascript:void(0)"><i class="fa fa-user" aria-hidden="true"></i></a></li>
                        <!--<li><a href="Javascript:void(0)"><i class="fa fa-search" aria-hidden="true"></i>   </a></li>-->
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- end header inner -->
      <div class="contact">
         <div class="container">
            <div class="row">
               <div class="col-md-12 ">
                  <div class="titlepage text_align_center">
                     <h2>Sign Up</h2>
                  </div>
               </div>
               <div class="col-md-8 offset-md-2">
<form id="signupForm" class="main_form" method="POST">
  <div class="row">
    <div class="col-md-12">
      <input class="cont_in" placeholder="Full Name" type="text" name="name">
    </div>
    
    <div class="col-md-12">
      <input class="cont_in" placeholder="Email" type="email" name="email">
    </div>

    <!-- Password Field -->
    <div class="col-md-12 password-wrapper" style="position: relative;">
      <input class="cont_in" placeholder="Password" type="password" name="password" id="passwordInput">
      <i class="fa fa-eye" id="togglePasswordIcon" onclick="togglePassword('passwordInput', 'togglePasswordIcon')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
    </div>

    <!-- Confirm Password Field -->
    <div class="col-md-12 password-wrapper" style="position: relative;">
      <input class="cont_in" placeholder="Confirm Password" type="password" name="cpassword" id="confirmPasswordInput">
      <i class="fa fa-eye" id="toggleConfirmPasswordIcon" onclick="togglePassword('confirmPasswordInput', 'toggleConfirmPasswordIcon')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
    </div>

    <!-- Submit Button -->
    <div class="col-md-12">
      <div style="display: flex; justify-content: center; align-items: center; height: 100px;">
      <button type="submit" class="send_btnt">Sign Up</button>
</div> Already have an Account <a href="loginn.php" class="force">Login</a>
</div>
    </div>
  </div>
</form>
</div>
            </div>
         </div>
      </div>
      <!--  footer -->
      <footer>
         <div class="footer">
            <div class="container">
               <div class="row">
                  <div class="col-md-5">
                     <div class="follow text_align_left">
                        <h3>About</h3>
                        <p>Content here, content here', making it look like readable English. Many desktop publishing packagesContent here, content here', making it look like readable English.</p>
                     </div>
                  </div>
                  <div class="col-md-4 ">
                     <ul class="conta">
                        <li><i class="fa fa-map-marker" aria-hidden="true"></i>Locations 
                        </li>
                        <li><i class="fa fa-phone" aria-hidden="true"></i>+01 1234567890</li>
                        <li> <i class="fa fa-envelope" aria-hidden="true"></i><a href="Javascript:void(0)"> demo@gmail.com</a></li>
                     </ul>
                  </div>
                  <div class="col-md-3">
                     <div class="follow text_align_left">
                        <h3>Follow Us</h3>
                        <ul class="social_icon ">
                           <li><a href="Javascript:void(0)"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                           <li><a href="Javascript:void(0)"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                           <li><a href="Javascript:void(0)"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                           <li><a href="Javascript:void(0)"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="col-md-12">
                     <div class="follow letter text_align_left">
                        <h3>Newsletter</h3>
                        <form class="form_subscri">
                           <input class="newsl" placeholder="Email" type="text" name="Email">
                           <button class="subsci_btn">subscribe</button>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
            <div class="copyright">
               <div class="container">
                  <div class="row">
                     <div class="col-md-12">
                        <p>© 2020 All Rights Reserved. Design by <a href="https://html.design/"> Free html Templates</a></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </footer>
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
         
      function togglePassword(inputId, iconId) {
  const passwordInput = document.getElementById(inputId);
  const toggleIcon = document.getElementById(iconId);

  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';  // Show password
    toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');  // Change icon to eye-slash
  } else {
    passwordInput.type = 'password';  // Hide password
    toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');  // Change icon to eye
  }
}

//I add check
document.getElementById('signupForm').addEventListener('submit', function(e) {
    let nameField = this.querySelector('[name="name"]');
    let emailField = this.querySelector('[name="email"]');
    let passwordField = this.querySelector('[name="password"]');
    let cpasswordField = this.querySelector('[name="cpassword"]');

    let isValid = true;
    document.querySelectorAll('.error-msg').forEach(el => el.remove());

    if (nameField.value.trim() === '') {
        showError(nameField, 'Full Name is required');
        isValid = false;
    }
    if (emailField.value.trim() === '') {
        showError(emailField, 'Email is required');
        isValid = false;
    }
    if (passwordField.value.trim() === '') {
        showError(passwordField, 'Password is required');
        isValid = false;
    }
    if (cpasswordField.value.trim() === '') {
        showError(cpasswordField, 'Confirm Password is required');
        isValid = false;
    }

    if (passwordField.value && cpasswordField.value && passwordField.value !== cpasswordField.value) {
        showError(cpasswordField, 'Passwords do not match');
        isValid = false;
    }

    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!emailField.value.match(emailPattern)) {
        showError(emailField, 'Invalid email format');
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault(); // ❌ cancel only if validation fails
    }
});
//document.getElementById('signupForm').addEventListener('submit', function(e) {
    //e.preventDefault();
    // All valid, proceed to submit via Fetch API (AJAX)
    //let formData = new FormData(this);
    //fetch('signup.php', {
        //method: 'POST',
        //body: formData
    //})
    //.then(response => response.text())
    //.then(text => {
        //if (text === 'email_exists') {
            //alert('Account already exist.');
        //} 
        //else if (text === 'success') {
            //window.location.href = 'touristinfo.php';
        //} 
        //else if(text==='Fill_Password'){
        // alert( 'Pls Fill Password')
        //}
         //else {
            //alert('Login failed.');
        //}
    //});

    //.catch(err => {alert('An error occurred. Please try again.');
    //});
//});

// Function to show inline error message
function showError(inputElement, message) {
    let errorSpan = document.createElement('span');
    errorSpan.className = 'error-msg';
    errorSpan.style.color = 'red';
    errorSpan.style.fontSize = '12px';
    errorSpan.innerText = message;
    inputElement.parentNode.insertBefore(errorSpan, inputElement.nextSibling);
}


 

      </script>
   </body>
</html>