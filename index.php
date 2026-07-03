<?php
session_start();
include('includes/configure.php');
error_reporting(0);
     $packID1=1;
      $sql = "SELECT p.packID, p.packImage, p.packTitle, p.packType, p.packfeatures, p.pricePerPerson, l.locationName, p.packImage, p.packDetails
      FROM tbtourpackages p
      JOIN location l ON p.locationID = l.locationID
      WHERE p.packID= ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $packID1);
$stmt->execute();
$result = $stmt->get_result();
$top1 = $result->fetch_assoc();

     $packID3=3;
      $sql1 = "SELECT p.packID, p.packImage, p.packTitle, p.packType, p.packfeatures, p.pricePerPerson, l.locationName, p.packImage, p.packDetails
      FROM tbtourpackages p
      JOIN location l ON p.locationID = l.locationID
      WHERE p.packID= ?";
$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param("i", $packID3);
$stmt1->execute();
$result1 = $stmt1->get_result();
$top3 = $result1->fetch_assoc();

$packID4=4;
      $sql2 = "SELECT p.packID, p.packImage, p.packTitle, p.packType, p.packfeatures, p.pricePerPerson, l.locationName, p.packImage, p.packDetails
      FROM tbtourpackages p
      JOIN location l ON p.locationID = l.locationID
      WHERE p.packID= ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $packID4);
$stmt2->execute();
$result2 = $stmt2->get_result();
$top4 = $result2->fetch_assoc();

$packID5=5;
      $sql3 = "SELECT p.packID, p.packImage, p.packTitle, p.packType, p.packfeatures, p.pricePerPerson, l.locationName, p.packImage, p.packDetails
      FROM tbtourpackages p
      JOIN location l ON p.locationID = l.locationID
      WHERE p.packID= ?";
$stmt3 = $conn->prepare($sql3);
$stmt3->bind_param("i", $packID5);
$stmt3->execute();
$result3 = $stmt3->get_result();
$top5 = $result3->fetch_assoc();

$packID6=6;
      $sql4 = "SELECT p.packID, p.packImage, p.packTitle, p.packType, p.packfeatures, p.pricePerPerson, l.locationName, p.packImage, p.packDetails
      FROM tbtourpackages p
      JOIN location l ON p.locationID = l.locationID
      WHERE p.packID= ?";
$stmt4 = $conn->prepare($sql4);
$stmt4->bind_param("i", $packID6);
$stmt4->execute();
$result4 = $stmt4->get_result();
$top6 = $result4->fetch_assoc();

$packID7=7;
      $sql5 = "SELECT p.packID, p.packImage, p.packTitle, p.packType, p.packfeatures, p.pricePerPerson, l.locationName, p.packImage, p.packDetails
      FROM tbtourpackages p
      JOIN location l ON p.locationID = l.locationID
      WHERE p.packID= ?";
$stmt5 = $conn->prepare($sql5);
$stmt5->bind_param("i", $packID7);
$stmt5->execute();
$result5 = $stmt5->get_result();
$top7 = $result5->fetch_assoc();

$uID = $_SESSION['u_ID'];
$username = $_SESSION['user_name'];
$email = $_SESSION['user_email'];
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
         .login-item {
            color: blue;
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
                               <li class="nav-item active">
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
      <!-- top -->
      <div class="full_bg">
         <div class="slider_main">
            <div class="container">
               <div class="row">
                  <div class="col-md-12">
                     <!-- carousel code -->
                     <div id="carouselExampleIndicators" class="carousel slide">
                        <ol class="carousel-indicators">
                           <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                           <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                           <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                        </ol>
                        <div class="carousel-inner">
                           <!-- first slide -->
                           <div class="carousel-item active">
                              <div class="carousel-caption relative">
                                 <div class="row">
                                    <div  class="col-md-10 offset-md-1">
                                       <div class="board">
                                          <h1>Myanmar Awaits You </h1>
                                          <input type="hidden" name="uID" value="<?php echo $uID ?>">
                                          <p>Step into a land where golden pagodas pierce the sky and ancient traditions weave through modern life. Myanmar's breathtaking landscapes range from the temple-studded plains of Bagan to the floating gardens of Inle Lake. Each destination offers a unique harmony of spiritual heritage and natural wonders, inviting you to discover why this golden land has captivated travelers for centuries.</p>
                                          <a class="read_more" href="about.php">Read More</a>
                                          <a class="read_more"  href="contact.php">Contact us</a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- second slide -->
                           <div class="carousel-item">
                              <div class="carousel-caption relative">
                                 <div class="row">
                                    <div  class="col-md-10 offset-md-1">
                                       <div class="board">
                                          <h1>A Journey <br> Through Time </h1>
                                          <p>Walk barefoot across sun-warmed temple tiles where kings once prayed, and cruise the Irrawaddy River as merchants have for generations. Our curated experiences connect you with authentic encounters - whether sharing tea with monks at dawn, learning traditional weaving from Intha fishermen, or releasing lanterns under a starlit Mandalay sky. This is travel that engages all senses and transforms perspectives.</p>
                                          <a class="read_more" href="Javascript:void(0)">Read More</a>
                                          <a class="read_more" href="Javascript:void(0)">Contact us</a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- third slide-->
                           <div class="carousel-item">
                              <div class="carousel-caption relative">
                                 <div class="row">
                                    <div  class="col-md-10 offset-md-1">
                                       <div class="board">
                                          <h1>Your Story <br> Begins Here </h1>
                                          <p>We craft seamless journeys where every detail - from luxury riverboats to family-run cooking classes - reflects Myanmar's legendary hospitality. With expert local guides, sustainable tourism practices, and 24/7 support, you're free to immerse yourself completely in the magic. The only question that remains: when will your Myanmar adventure begin?</p>
                                          <a class="read_more" href="Javascript:void(0)">Read More</a>
                                          <a class="read_more" href="Javascript:void(0)">Contact us</a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <!-- controls -->
                        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                        <i class="fa fa-angle-left" aria-hidden="true"></i>
                        <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                        <i class="fa fa-angle-right" aria-hidden="true"></i>
                        <span class="sr-only">Next</span>
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- end banner -->

      <!-- packages -->
      <div class="packages">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage text_align_center ">
                     <h2>Trending Now - Where everyone's Going</h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class=" col-md-6">
                  <div id="ho_img" class="packages_box" data-aos="fade-right" >
                     <figure><img src="/tripplan/<?php echo htmlspecialchars($top1['packImage'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($top1['packTitle'], ENT_QUOTES, 'UTF-8'); ?>"></figure>
                     <div class="tuscany">
                        <div class="tusc text_align_left">
                           <div class="italy">
                              <h3><?php echo $top1['packTitle'] ?></h3>
                              <span><img src="images/loca.png" alt="#"/> <?php echo $top1['locationName'] ?></span>
                           </div>
                           
                        </div>
                        <p><?php echo $top1['packDetails'] ?></p>
                        <div class="tusc">
                           
                           <a class="read_more" href="packagedetails.php?pkgid=<?php echo htmlspecialchars($top1['packID']); ?>">Package</a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class=" col-md-6">
                  <div id="ho_img" class="packages_box" data-aos="fade-left">
                     <figure><img src="/tripplan/<?php echo htmlspecialchars($top3['packImage'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($top3['packTitle'], ENT_QUOTES, 'UTF-8'); ?>"></figure>
                     <div class="tuscany">
                        <div class="tusc text_align_left">
                           <div class="italy">
                              <h3><?php echo $top3['packTitle'] ?></h3>
                              <span><img src="images/loca.png" alt="#"/><?php echo $top3['locationName'] ?></span>
                           </div>
                           
                        </div>
                        <p><?php echo $top3['packDetails'] ?></p>
                        <div class="tusc">
                           
                        
                           <a class="read_more" href="packagedetails.php?pkgid=<?php echo htmlspecialchars($top3['packID']); ?>">Package</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
               <div class="row">
               <div class="col-md-12">
                  <div class="titlepage text_align_center ">
                     <h2>Pick Your Adventure - Fun Awaits!</h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class=" col-md-6">
                  <div id="ho_img" class="packages_box" data-aos="fade-right" >
                     <figure><img src="/tripplan/<?php echo htmlspecialchars($top4['packImage'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($top4['packTitle'], ENT_QUOTES, 'UTF-8'); ?>"></figure>
                     <div class="tuscany">
                        <div class="tusc text_align_left">
                           <div class="italy">
                              <h3><?php echo $top4['packTitle'] ?></h3>
                              <span><img src="images/loca.png" alt="#"/><?php echo $top4['locationName'] ?>
                              </span>
                           </div>
                           
                        </div>
                        <p><?php echo $top4['packDetails'] ?></p>
                        <div class="tusc">
                           
                           <a class="read_more" href="packagedetails.php?pkgid=<?php echo htmlspecialchars($top4['packID']); ?>">Package</a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class=" col-md-6">
                  <div id="ho_img" class="packages_box" data-aos="fade-right" >
                     <figure><img src="/tripplan/<?php echo htmlspecialchars($top5['packImage'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($top5['packTitle'], ENT_QUOTES, 'UTF-8'); ?>"></figure>
                     <div class="tuscany">
                        <div class="tusc text_align_left">
                           <div class="italy">
                              <h3><?php echo $top5['packTitle'] ?></h3>
                              <span><img src="images/loca.png" alt="#"/><?php echo $top5['locationName'] ?>

                              </span>
                           </div>
                           
                        </div>
                        <p><?php echo $top5['packDetails'] ?>
                  
                        </p>
                        <div class="tusc">
                           
                           <a class="read_more" href="packagedetails.php?pkgid=<?php echo htmlspecialchars($top5['packID']); ?>">Package</a>
                        </div>
                     </div>
                  </div>
               </div>
          </div>
          <div class="row">
               <div class="col-md-12">
                  <div class="titlepage text_align_center ">
                     <h2>Don't Miss These Colorful Celebrations</h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class=" col-md-6">
                  <div id="ho_img" class="packages_box" data-aos="fade-right" >
                     <figure><img src="/tripplan/<?php echo htmlspecialchars($top6['packImage'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($top6['packTitle'], ENT_QUOTES, 'UTF-8'); ?>"></figure>
                     <div class="tuscany">
                        <div class="tusc text_align_left">
                           <div class="italy">
                              <h3><?php echo $top6['packTitle'] ?></h3>
                              <span><img src="images/loca.png" alt="#"/><?php echo $top6['locationName'] ?></span>
                           </div>
                           
                        </div>
                        <p><?php echo $top6['packDetails'] ?></p>
                        <div class="tusc">
                           
                           <a class="read_more" href="packagedetails.php?pkgid=<?php echo htmlspecialchars($top6['packID']); ?>">Package</a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class=" col-md-6">
                  <div id="ho_img" class="packages_box" data-aos="fade-left">
                     <figure><img src="/tripplan/<?php echo htmlspecialchars($top7['packImage'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($top7['packTitle'], ENT_QUOTES, 'UTF-8'); ?>"></figure>
                     <div class="tuscany">
                        <div class="tusc text_align_left">
                           <div class="italy">
                              <h3><?php echo $top7['packTitle'] ?></h3>
                              <span><img src="images/loca.png" alt="#"/><?php echo $top7['locationName'] ?></span>
                           </div>
                           
                        </div>
                        <p><?php echo $top7['packDetails'] ?></p>
                        <div class="tusc">
                           
                        
                           <a class="read_more" href="packagedetails.php?pkgid=<?php echo htmlspecialchars($top7['packID']); ?>">Package</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- end packages -->
      <!-- about -->
      <div class="about">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage text_align_center">
                     <h2>About Our System</h2>
                  </div>
               </div>
               <div class="col-md-10 offset-md-1">
                  <div class="about_text text_align_center">
                     <p>
                        Our advanced tourism management system seamlessly connects travelers with Myanmar’s cultural treasures. Designed for both adventurers and cultural explorers, the platform simplifies bookings for temples, hotels, and local experiences while preserving the authenticity of your journey.

                         Real-time updates, 24/7 local support, and sustainable travel options ensure every moment is meaningful and stress-free.

                        With secure payments, AI-powered itineraries, and vetted local partners, we bridge ancient wonders with modern convenience. Whether you’re a solo traveler or a group, our system adapts to your pace and passions.
                     </p>
                     <a class="read_more" href="about.php">Read More</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
<!--  footer -->
  
      <?php include('includes/footer.php');?>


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