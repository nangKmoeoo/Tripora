<?php
session_start();
include('includes/configure.php');
$pid = isset($_GET['pkgid']) ? intval($_GET['pkgid']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $email = trim($_POST['Email']);
   $password = trim($_POST['Password']);
   
   $stmt = $conn->prepare("SELECT uID, uname, email, password, userType FROM user WHERE email = ?");
   $stmt->bind_param("s", $email);
   $stmt->execute();
   $result = $stmt->get_result();
   
   if ($result->num_rows === 0) {
       echo 'email_incorrect';
       exit;
   }
   
   $row = $result->fetch_assoc();
   
   if ($password === "") {
       echo 'Fill_Password';
       exit;
   }
   
   // Correct verification
   if (!password_verify($password, $row['password'])) {
       echo 'password_incorrect';
       exit;
   }
   
   // Password OK — set session
   $_SESSION['u_ID'] = $row['uID'];
   $_SESSION['user_name'] = $row['uname'];
   $_SESSION['user_email'] = $row['email'];
   $_SESSION['user_type'] = $row['userType'];
   
   if ($row['userType'] === 'admin') {
       echo 'admin';
   } else {
       echo 'user';
   }
   exit;
   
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

       <!-- wy add-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  <link rel="stylesheet" type="text/css" href="css/eye.css">
      <style>
         .force { text-decoration: underline !important; color: #e82121;}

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
      



         </style>





       <!-- wy add-->
      
       <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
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
                     <h2>Login</h2>
                  </div>
               </div>
               <div class="col-md-8 offset-md-2">
               <div id="messageBox" style="color:red; padding:10px; border-radius:6px; text-align:center;"></div>

<form id="loginForm" class="main_form" method="POST">

  <div class="row">
    <!-- Email Field -->
    <div class="col-md-12">
      <input class="cont_in" placeholder="Email" type="email" name="Email">
    </div>

    <div class="col-md-12 password-wrapper" style="position: relative;">
      <!-- Password Field -->
      <input class="cont_in" placeholder="Password" type="password" name="Password" id="passwordInput">
      
      <!-- Eye Icon for show/hide password -->
      <i class="fa fa-eye" id="toggleIcon" onclick="togglePassword()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
    </div>

    <!-- Submit Button -->
    <div class="col-md-12">
     <div style="display: flex; justify-content: center; align-items: center; height: 100px;"> 
      <button class="send_btnt" type="submit" name="login">Login</button>
</div>

Create an Account <a href="signup.php?pkgid=<?php echo $pid; ?>" class="force">Signup</a>


    </div>
  </div>
</form>
</div>
            </div>
         </div>
      </div>
      


      <!--  footer -->
      <?php include('includes/footer.php'); ?>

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
      
      let pkgid = new URLSearchParams(window.location.search).get('pkgid') || 0;


      function togglePassword() {
  const passwordInput = document.getElementById('passwordInput');
  const toggleIcon = document.getElementById('toggleIcon');
  
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');  // Change to eye-slash icon
  } else {
    passwordInput.type = 'password';
    toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');  // Change to eye icon
  }
}


  document.getElementById('loginForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Stop form submission
    let emailInput = document.querySelector('input[name="Email"]');
    let passwordInput = document.querySelector('input[name="Password"]');

    // Remove existing error messages if any
    document.querySelectorAll('.error-message').forEach(e => e.remove());

    let isValid = true;

    // Check Email
    if (emailInput.value.trim() === "") {
      showError(emailInput, 'Email is required');
      isValid = false;
    }

    // Check Password
    if (passwordInput.value.trim() === "") {
      showError(passwordInput, 'Password is required');
      isValid = false;
    }
   
  });

  // Function to display error message under input field
  function showError(inputElement, message) {
    let errorSpan = document.createElement('span');
    errorSpan.classList.add('error-message');
    errorSpan.style.color = 'red';
    errorSpan.style.fontSize = '12px';
    errorSpan.textContent = message;
    inputElement.parentNode.appendChild(errorSpan);
  }

  // Password Show/Hide Function
  function togglePassword() {
    let passwordField = document.getElementById("passwordInput");
    let toggleIcon = document.getElementById("toggleIcon");
    if (passwordField.type === "password") {
      passwordField.type = "text";
      toggleIcon.classList.remove("fa-eye");
      toggleIcon.classList.add("fa-eye-slash");
    } else {
      passwordField.type = "password";
      toggleIcon.classList.remove("fa-eye-slash");
      toggleIcon.classList.add("fa-eye");
    }
  }

//I add check
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
//if (!isValid) return; // STOP here if validation fails
    let formData = new FormData(this);

    fetch('login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(text => {
        if (text === 'email_incorrect') {
document.getElementById('messageBox').innerHTML ="Email is not exist.<br>Please Signup first.";


        } else if (text === 'password_incorrect') {
            alert('Password is incorrect.');
        } else if (text === 'user') {
 
            window.location.href = 'touristinfo.php?pkgid=' + pkgid; //'touristinfo.php';
                
        } 
        else if (text === 'admin') {
            window.location.href = 'admindashboard.php';
        } 
        else if(text==='Fill_Password'){
         alert( 'Pls Fill Password')
        }
         //else {
            //alert('Login failed.');
        //}
    })
    //.catch(() => alert('Network error.'));
});
</script>
   </body>
</html>