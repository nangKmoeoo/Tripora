<?php
session_start();
include('includes/configure.php');
error_reporting(0);

// Proper login check
$isLoggedIn = isset($_SESSION['u_ID']) && !empty($_SESSION['u_ID']);

$uID = $isLoggedIn ? $_SESSION['u_ID'] : 0;
$username = $isLoggedIn ? $_SESSION['user_name'] : 'Guest';
$email = $isLoggedIn ? $_SESSION['user_email'] : '';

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
  <style>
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
         
         /* Validation styles */
         .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
            display: none;
         }
         
         .cont_in.error-field, .textarea2.error-field {
            border: 1px solid red;
         }
         
         .success-message {
            color: green;
            padding: 10px;
            margin: 10px 0;
            text-align: center;
            display: none;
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
                        <ul class="top_infomation" style="padding-top: 23px;">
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
                              <li class="nav-item active">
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
                              <?php echo isset($_SESSION['user_name']) ? strtoupper(substr($_SESSION['user_name'], 0, 1)) : '?'; ?>
                           </div>
                           <span><?php echo $username ?></span>
                           <i class="fa fa-caret-down" aria-hidden="true" style="margin-left: 5px;"></i>
                        </div>


                                               <div class="user-dropdown" id="userDropdown">
   <div class="user-info">
      <div class="username">
         <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest'; ?>
      </div>
      <div class="email">
         <?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>
      </div>
   </div>
   <div class="dropdown-divider"></div>

   <?php if (isset($_SESSION['u_ID'])): ?>
      <!-- Logged-in user -->
      <a href="profile.php" class="dropdown-item">
         <i class="fa fa-user" aria-hidden="true"></i> My Profile
      </a>
      <a href="logout.php" class="dropdown-item logout-item">
         <i class="fa fa-sign-out" aria-hidden="true"></i> Logout
      </a>
   <?php else: ?>
      <!-- Guest user -->
      <a href="loginn.php" class="dropdown-item login-item">
         <i class="fa fa-sign-in" aria-hidden="true"></i> Login
      </a>
      <a href="signupp.php" class="dropdown-item">
         <i class="fa fa-user-plus" aria-hidden="true"></i> Sign Up
      </a>
   <?php endif; ?>
                      </div>
                     </div>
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
                     <h2>Contact Us</h2>
                  </div>
               </div>
               <div class="col-md-8 offset-md-2">
                  <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                  <div class="success-message" id="successMessage">
                     Your message has been sent successfully!
                  </div>
                  <?php endif; ?>
                  
                  <form id="contactForm" class="main_form" action="usermessageprocess.php" method="POST">
                    <input type="hidden" name="uID" value="<?php echo $uID ?>">
                  <div class="row">
                        <div class="col-md-12 ">
                           <input class="cont_in" placeholder="Full Name" type="text" name="Name" id="name"> 
                           <div class="error" id="nameError">Please enter your name</div>
                        </div>
                        <div class="col-md-12">
                           <input class="cont_in" placeholder="Your Email" type="email" name="Email" id="email"> 
                           <div class="error" id="emailError">Please enter a valid email address</div>
                        </div>
                        <div class="col-md-12">
                           <input class="cont_in" placeholder="Phone Number" type="text" name="Phone_number" id="phone"> 
                           <div class="error" id="phoneError">Please enter a valid phone number</div>
                        </div>
                        <div class="col-md-12">
                           <textarea class="textarea2" style="color:#676767;" placeholder="Message" name="Message" id="message"></textarea>
                           <div class="error" id="messageError">Please enter your message</div>
                        </div>
                        <div class="col-md-12">
                           <button class="send_btnt" type="submit" id="submitBtn">Send</button>
                        </div>
                     </div>
                  </form>
<div class="login-link">
 <?php
 if ($isLoggedIn) {
 echo '<br><p style="color: #73bd24;">You Can Message Us Here...</p>';
 } else {
  echo '<br><p style="color: #73bd24;">You need to <a href="loginn.php" style="color: red;">LogIn</a> or <a href="signupp.php" style="color: red;">SignUp</a> to send us a message</p>';
  }
 ?>
</div>
               </div>
            </div>
         </div>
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
      <script>  AOS.init();</script>

      <script>
         // Toggle user dropdown
         document.getElementById('userMenuToggle')?.addEventListener('click', function() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
         });
         
         // Close dropdown when clicking outside
         window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('userDropdown');
            const toggle = document.getElementById('userMenuToggle');
            
            if (toggle && !toggle.contains(e.target) && dropdown && !dropdown.contains(e.target)) {
               dropdown.classList.remove('show');
            }
         });
         
         // Form validation
         document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Check if user is logged in
            <?php if (!$isLoggedIn): ?>
            alert('You need to Login or Signup first.');
            window.location.href = 'loginn.php';
            return false;
            <?php endif; ?>
            
            let isValid = true;
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const phone = document.getElementById('phone');
            const message = document.getElementById('message');
            
            // Reset errors
            document.querySelectorAll('.error').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.cont_in, .textarea2').forEach(el => el.classList.remove('error-field'));
            
            // Validate name
            if (!name.value.trim()) {
               document.getElementById('nameError').style.display = 'block';
               name.classList.add('error-field');
               isValid = false;
            }
            
            // Validate email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email.value.trim() || !emailRegex.test(email.value)) {
               document.getElementById('emailError').style.display = 'block';
               email.classList.add('error-field');
               isValid = false;
            }
            
            // Validate phone (basic validation)
            if (!phone.value.trim()) {
               document.getElementById('phoneError').style.display = 'block';
               phone.classList.add('error-field');
               isValid = false;
            }
            
            // Validate message
            if (!message.value.trim()) {
               document.getElementById('messageError').style.display = 'block';
               message.classList.add('error-field');
               isValid = false;
            }
            
            if (isValid) {
               this.submit();
            }
         });
         
         // Show success message if redirected from successful submission
         <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
         document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('successMessage').style.display = 'block';
            // Clear form if success
            document.getElementById('contactForm').reset();
            
            // Hide success message after 5 seconds
            setTimeout(function() {
               document.getElementById('successMessage').style.display = 'none';
            }, 5000);
         });
         <?php endif; ?>
      </script>
      
   </body>
</html>