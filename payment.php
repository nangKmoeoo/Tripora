<?php
session_start();
include('includes/configure.php');

/* ================== GET EXCHANGE RATE ================== */
$rate = 4200; // fallback

$rateQuery = $conn->query("SELECT setting_value FROM settings WHERE setting_key='usd_to_mmk' LIMIT 1");
if($rateQuery && $rateQuery->num_rows > 0){
    $row = $rateQuery->fetch_assoc();
    $rate = (float)$row['setting_value'];
}

$conn->query("UPDATE notifications SET is_seen = 1 WHERE type = 'payment'");
// Check if booking data exists in session
if (!isset($_SESSION['bookingID']) || !isset($_SESSION['TotalPrice'])) {
    // Redirect back to booking form if no booking data
    header("Location: touristinfo.php?pkgid=" . $_GET['pkgid'] ?? '');
    exit();
}

// Get booking data from session
$uID = $_SESSION['u_ID'];
$username = $_SESSION['user_name'];
$email = $_SESSION['user_email'];
$bookingID = $_SESSION['bookingID'];
$TotalPrice = $_SESSION['TotalPrice'];

// convert
$TotalMMK = number_format($TotalPrice * $rate, 0);

// Process payment form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uID = $_POST['uID'];
    $paymentMethod = $_POST['paymentMethod'];
    $transactionID = $_POST['paymentRef'];
    $amount = $TotalPrice; // Use the stored TotalPrice
    
    // Insert payment into database
    $sql = "INSERT INTO tbpayment (bookingID, uID, amount, paymentMethod, transactionID, paymentDate) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iidss", $bookingID, $uID, $amount, $paymentMethod, $transactionID);
    

if ($stmt->execute()) {
    $newPaymentId = $conn->insert_id; // Get the newly created payment ID
    
    // ✅ ADD THIS: Create payment notification
    $notifSql = "INSERT INTO notifications (type, reference_id, is_seen) VALUES ('payment', '$newPaymentId', 0)";
    $conn->query($notifSql);

    // Store booking ID in session for receipt page
    $_SESSION['last_booking_id'] = $bookingID;
    
    // Redirect to receipt page instead of showing success message
    header("Location: receipt.php?bookingid=" . $bookingID);
    exit();
} else {
        $error_message = "Error: " . $stmt->error;
    }
    
    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tour Payment - Myanmar</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f8;
      padding: 20px;
      margin: 0;
    }

        .container {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      max-width: 1200px;
      margin: 0 auto;
    }

    .header {
      display: flex;
      justify-content: flex-end;
      padding: 10px 0;
      margin-bottom: 20px;
    }
    .payment-form {
      background: #fff;
      max-width: 600px;
      margin: auto;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
       flex-grow: 1;
    }

    .payment-form h3 {
      text-align: center;
      color: #2d3436;
      margin-bottom: 25px;
      margin-top: 0;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 8px;
      color: #34495e;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }

    .form-group input:focus,
    .form-group select:focus {
      border-color: #2980b9;
      outline: none;
      box-shadow: 0 0 5px rgba(41, 128, 185, 0.3);
    }

    .form-group select {
      background: #fff url("data:image/svg+xml;utf8,<svg fill='black' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>") no-repeat right 10px center;
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
      padding-right: 20px;
    }

    .qr-display {
      margin-top: 20px;
      text-align: center;
      display: none;
    }

    .qr-display img {
      width: 260px;
      border-radius: 10px;
      border: 1px solid #ddd;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.07);
    }

    .btn-submit {
      background: #27ae60;
      color: white;
      padding: 12px 20px;
      width: 100%;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
       margin-bottom: 10px;
       font-weight: bold;
    }

    .btn-submit:hover {
    background: #219653;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1)
    }

        /* NEW: Quit button styles */
    .btn-quit {
      background: #95a5a6;
      color: white;
      padding: 12px 3px;
      width: 100%;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
      text-align: center;
      display: block;
      text-decoration: none;
      font-weight: bold;
    }
    
    .btn-quit:hover {
      background: #7f8c8d;
     transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .icon-option {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .icon-option img {
      width: 24px;
      height: 24px;
      object-fit: contain;
    }

    .amount-display {
      text-align: center;
      background: #dfedfbff;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      border: 1px solid #e9ecef;
    }

    .amount-display h4 {
      color: #e67e22;
      font-size: 24px;
      margin: 0;
      font-weight: bold;
    }
    /* For icon select workaround */
    .hidden-option {
      display: none;
    }
    /* I add */
       .alert {
      padding: 15px;
      margin-bottom: 20px;
      border: 1px solid transparent;
      border-radius: 4px;
    }
    
    .alert-success {
      color: #3c763d;
      background-color: #dff0d8;
      border-color: #d6e9c6;
    }
    
    .alert-error {
      color: #a94442;
      background-color: #f2dede;
      border-color: #ebccd1;
    }

             /* Additional styles for the improved logout design */
         .user-menu {
            position: relative;
            
         }
         
         .user-toggle {
            display: flex;
            align-items: center;
            color: #4d9bfbff;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
            background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1)
         }
         
         .user-toggle:hover {
            background-color: #f0f7ff;
         }
         
         .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #d4e8ffff;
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
            border-bottom: 1px solid #ced6faff;
            color: #333;
         }
         
         .user-info .username {
            font-weight: bold;
            margin-bottom: 5px;
            color: #2c3e50;
         }
         .user-info .email {
            font-size: 12px;
            color: #7f8c8d;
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
             @media (max-width: 768px) {
      body {
        padding: 15px;
      }
      
      .payment-form {
        padding: 20px;
      }
      
      .user-toggle span {
        display: none;
      }
      
      .user-toggle {
        padding: 8px;
      }
    }
  </style>
</head>
<body>

<div class="container">
    <div class="header">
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
            <a href="profile.php" class="dropdown-item">My Profile</a>
          </div>
        </div>
      </div>
    </div> 


    
 
<div class="payment-form">

  <h3>Confirm Your Dream Trip with a Qick Payment !</h3>

<?php if (isset($success_message)): ?>
    <div class="alert alert-success">
        <?php echo $success_message; ?>
    </div>
<?php endif; ?>
  
  <?php if (isset($error_message)): ?>
    <div class="alert alert-error">
      <?php echo $error_message; ?>
    </div>
  <?php endif; ?>


  <form action="" method="post">


  <input type="hidden" name="uID" value="<?php echo $uID ?>">
<input type="hidden" name="bookingID" value="<?php echo $bookingID; ?>">
        
        <div class="amount-display">
          <label>Amount You Have To Pay</label>            
          <h4>$<?php echo number_format($TotalPrice,2); ?></h4>
              <div style="color:#27ae60; font-size:18px; font-weight:bold; margin-top:6px;">
                 ≈ MMK <?php echo $TotalMMK; ?>
              </div>
                      <small style="color:#7f8c8d;">
                      Exchange Rate: 1 USD = <?php echo number_format($rate); ?> MMK
                      </small>
        </div>



    <div class="form-group">
      <label>Payment Method</label>
      <select name="paymentMethod" id="paymentMethod" onchange="showQR()" required>
        <option value="">-- Choose Payment Method --</option>
        <option value="KBZ">KBZPay</option>
        <option value="WAVE">WavePay</option>
        <option value="AYA">AYA Pay</option>
       
      </select>
    </div>

    <div class="qr-display" id="qrSection">
      <p><strong>Scan to Pay:</strong></p>
      <img id="qrImage" src="" alt="Scan QR Code">
    </div>

    <div class="form-group">
      <label>Reference/Transaction ID</label>
      <input type="text" name="paymentRef" style="padding-right: 1px;" placeholder="e.g. Kpay TXN1234567" required>
    </div>

    

    <button type="submit" class="btn-submit"><i class="fas fa-credit-card"></i>Submit Payment</button>

        <a href="index.php" class="btn-quit">
          <i class="fas fa-times"></i> Quit Payment
        </a>
      </form>
    </div>
  </div>

<script>
  function showQR() {
    const method = document.getElementById("paymentMethod").value;
    const qrSection = document.getElementById("qrSection");
    const qrImage = document.getElementById("qrImage");

    const qrMap = {
      KBZ: "images/kpay.jpg",
      WAVE: "images/wave.jpg",
      AYA: "images/AYA.jpg",
      CREDIT: "https://cdn-icons-png.flaticon.com/512/633/633611.png"
    };

    if (qrMap[method]) {
      qrImage.src = qrMap[method];
      qrSection.style.display = "block";
    } else {
      qrSection.style.display = "none";
    }
  }

  // I add
  //<input type="text" id="tprice" name="tprice" value=" " style="color: #f39c12; text-align: center; font-weight:bold;" readonly>
    // Show QR code if payment method is already selected (after form submission with error)
  document.addEventListener('DOMContentLoaded', function() {
    const method = document.getElementById("paymentMethod").value;
    if (method) {
      showQR();
    }
    // User dropdown functionality
    const userMenuToggle = document.getElementById('userMenuToggle');
    const userDropdown = document.getElementById('userDropdown');
    
    if (userMenuToggle && userDropdown) {
      userMenuToggle.addEventListener('click', function() {
        userDropdown.classList.toggle('show');
      });
      
      // Close dropdown when clicking outside
      document.addEventListener('click', function(event) {
        if (!userMenuToggle.contains(event.target) && !userDropdown.contains(event.target)) {
          userDropdown.classList.remove('show');
        }
  });
  }
  });

</script>


</body>
</html>
