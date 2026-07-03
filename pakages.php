<?php
session_start();
error_reporting(0);

$uID = $_SESSION['u_ID'];
$username = $_SESSION['user_name'];
$email = $_SESSION['user_email'];

include('includes/configure.php'); // Database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tripora</title>
<link rel="icon" href="images/iconlg.png" type="x-icon">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">
<link rel="icon" href="images/fevicon.png" type="image/gif" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="css/nice-select.css">
<link rel="stylesheet" href="css/bootstrap-datepicker.min.css">
<link rel="stylesheet" href="css/niceCountryInput.css">
<style>
/* === Package Styles === */
:root {
    --primary-color: #2c3e50;
    --secondary-color: #3498db;
    --accent-color: #e74c3c;
    --text-color: #333;
    --light-bg: #f9f9f9;
    --card-shadow: 0 4px 8px rgba(0,0,0,0.1);
    --card-radius: 8px;
    --type-group: #16a085;
    --type-family: #9b59b6;
    --type-couple: #e74c3c;
    --type-honeymoon: #e67e22;
}

.package-wrapper {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    margin: 0;
    padding: 0;
}
.package-wrapper .package-container {
    width: 90%;
    max-width: 1100px;
    margin: 30px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
}
.package-wrapper .main-title {
    font-size: 28px;
    color: green;
    margin-bottom: 30px;
    border-bottom: 2px solid #eee;
    padding-bottom: 10px;
}
.package-wrapper .package-row {
    display: flex;
    flex-direction: row;
    margin-bottom: 25px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #fdfdfd;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}
.package-wrapper .package-img img {
    width: 220px;
    height: 150px;
    object-fit: cover;
    border-radius: 6px;
}
.package-wrapper .package-info {
    flex: 1;
    padding-left: 20px;
}
.package-wrapper .package-info h3 {
    margin-top: 0;
    color: #2e8b57;
}
.package-wrapper .package-info p {
    margin: 5px 0;
}
.package-wrapper .package-info .desc {
    font-size: 14px;
    color: #555;
}
.package-wrapper .package-name {
    font-size: 1.3rem;
    color: var(--primary-color);
    margin: 0 0 0.5rem 0;
}
.package-wrapper .package-type {
    display: inline-block;
    color: white;
    padding: 0.35rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    margin-bottom: 0.8rem;
}
.type-group { background: var(--type-group); }
.type-family { background: var(--type-family); }
.type-couple { background: var(--type-couple); }
.type-honeymoon { background: var(--type-honeymoon); }
.package-wrapper .details-btn {
    display: inline-block;
    margin-top: 10px;
    padding: 6px 12px;
    background-color: #73BD24;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 14px;
}
.package-wrapper .pagination {
    margin-top: 30px;
    text-align: center;
}
.package-wrapper .page-btn,
.package-wrapper .page-num {
    display: inline-block;
    margin: 0 3px;
    padding: 6px 14px;
    background-color: #cacdc7ff;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 14px;
    transition: background-color 0.3s ease;
}
.package-wrapper .page-btn:hover,
.package-wrapper .page-num:hover {
    background-color: #5a981c;
}
.package-wrapper .page-num.active {
    background-color: #73BD24;
    font-weight: bold;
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
</style>
</head>
<body class="main-layout inner_page">
<?php include('includes/header.php'); ?>

<div class="package-wrapper">
   <div class="package-container">
      <h2 class="main-title"> 
        <?php echo isset($_GET['region']) ? htmlspecialchars($_GET['region']) . " Packages" : "All Packages"; ?>
      </h2>
      <input type="hidden" name="uID" value="<?php echo $uID ?>">
      <?php
      $limit = 5;
      $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
      if ($page < 1) $page = 1;
      $offset = ($page - 1) * $limit;

      $region_filter = isset($_GET['region']) ? $_GET['region'] : null;

      if ($region_filter) {
          $region_safe = $conn->real_escape_string($region_filter);
          $loc_sql = "SELECT locationID FROM location WHERE partitionOfCountry = '$region_safe'";
          $loc_result = $conn->query($loc_sql);

          $locationIDs = [];
          while($row = $loc_result->fetch_assoc()){
              $locationIDs[] = $row['locationID'];
          }

          if(count($locationIDs) > 0){
              $ids = implode(',', $locationIDs);

              $total_sql = "SELECT COUNT(*) AS total FROM tbtourpackages WHERE locationID IN ($ids)";
              $total_stmt = $conn->query($total_sql);
              $total_row = $total_stmt->fetch_assoc();
              $total_rows = $total_row['total'];
              $total_pages = ceil($total_rows / $limit);

              $sql = "SELECT p.packID, p.packImage, p.packTitle, p.packType, p.packfeatures, p.pricePerPerson, p.activityType, l.locationName 
                      FROM tbtourpackages p
                      JOIN location l ON p.locationID = l.locationID
                      WHERE p.locationID IN ($ids)
                      LIMIT ? OFFSET ?";
          } else {
              echo "<p>No packages available for this region.</p>";
              exit;
          }
      } else {
          $total_sql = "SELECT COUNT(*) AS total FROM tbtourpackages";
          $total_stmt = $conn->query($total_sql);
          $total_row = $total_stmt->fetch_assoc();
          $total_rows = $total_row['total'];
          $total_pages = ceil($total_rows / $limit);

          $sql = "SELECT p.packID, p.packImage, p.packTitle, p.packType, p.packfeatures, p.pricePerPerson, l.locationName, p.activityType
                  FROM tbtourpackages p
                  JOIN location l ON p.locationID = l.locationID
                  LIMIT ? OFFSET ?";
      }

      $stmt = $conn->prepare($sql);
      $stmt->bind_param("ii", $limit, $offset);
      $stmt->execute();
      $result = $stmt->get_result();

      if($result->num_rows > 0){
          while($row = $result->fetch_assoc()){
      ?>
      <div class="package-row">
        <div class="package-img">
          <img src="/tripplan/<?php echo htmlspecialchars($row['packImage'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($row['packTitle'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="package-info">
          <h3 class="package-name"><?php echo htmlspecialchars($row['packTitle']); ?></h3> 
          <p class="package-type type-honeymoon"><strong><?php echo htmlspecialchars($row['packType']); ?> Package</strong></p>
          <p><img src="images/loca.png" alt="#"/>  <?php echo htmlspecialchars($row['locationName']); ?></p>
          <p><strong>Activities:</strong> <?php echo htmlspecialchars($row['activityType']); ?></p> 
          <p class="desc"><strong>Features:</strong> <?php echo htmlspecialchars($row['packfeatures']); ?></p>
          <p><strong>Price per person:</strong> USD <?php echo htmlspecialchars($row['pricePerPerson']); ?></p>
          <a href="packagedetails.php?pkgid=<?php echo htmlspecialchars($row['packID']); ?>" class="details-btn">Details</a>
        </div>
      </div>
      <?php
          }
      } else {
          echo "<p>No packages available.</p>";
      }
      $stmt->close();
      ?>

      <div class="pagination">
      <?php
      $query_params = [];
      if($region_filter) $query_params['region'] = $region_filter;
      $base_url = '?' . http_build_query($query_params);

      if ($page > 1):
      ?>
        <a href="<?php echo $base_url . '&page=' . ($page - 1); ?>" class="page-btn">Previous</a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="<?php echo $base_url . '&page=' . $i; ?>" class="page-num <?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
      <?php endfor; ?>

      <?php if ($page < $total_pages): ?>
        <a href="<?php echo $base_url . '&page=' . ($page + 1); ?>" class="page-btn">Next</a>
      <?php endif; ?>
      </div>

   </div>
</div>

<?php include('includes/footer.php'); ?>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.nice-select.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="js/bootstrap-datepicker.min.js"></script>
<script src="js/niceCountryInput.js"></script>
<script src="js/custom.js"></script>
<script> AOS.init(); </script>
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
