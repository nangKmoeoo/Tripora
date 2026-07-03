<?php 
session_start();
include('includes/configure.php');

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Prepare delete statement
    $delete_sql = "DELETE FROM tbtourpackages WHERE packID = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $delete_id);
    
    if ($delete_stmt->execute()) {
        $_SESSION['message'] = "Package deleted successfully!";
        $_SESSION['message_type'] = "success";
        
        // Also delete any associated notifications for this package
        $conn->query("DELETE FROM notifications WHERE type = 'package' AND reference_id = $delete_id");
    } else {
        $_SESSION['message'] = "Error deleting package: " . $conn->error;
        $_SESSION['message_type'] = "error";
    }
    
    // Redirect to avoid form resubmission
    header("Location: managepk.php");
    exit();
}

// Get recently updated package IDs
$updatedPackageIds = [];
$updatedQuery = $conn->query("SELECT reference_id FROM notifications WHERE type = 'package' AND is_seen = 0");
if ($updatedQuery) {
    while ($row = $updatedQuery->fetch_assoc()) {
        $updatedPackageIds[] = $row['reference_id'];
    }
}

// Clear ONLY when the admin clicks the Refresh button
if (isset($_POST['refresh_updates']) && $_POST['refresh_updates'] === 'package') {
    // mark all unseen package notifications as seen
    $conn->query("UPDATE notifications SET is_seen = 1 WHERE type = 'package'");
    // redirect to the same page so UI reloads with 0 updates
    header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}
// Pagination setup
            $limit = 10;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            if ($page < 1) $page = 1;
            $offset = ($page - 1) * $limit;

            
              $total_sql = "SELECT COUNT(*) AS total FROM tbtourpackages";
              $total_stmt = $conn->query($total_sql);
              $total_row = $total_stmt->fetch_assoc();
              $total_rows = $total_row['total'];
              $total_pages = ceil($total_rows / $limit);

            $sql = "SELECT packID, locationID, packTitle, packType, activityType, pricePerPerson, packDuration, packfeatures, creationDate FROM tbtourpackages LIMIT ? OFFSET ?";
                  $stmt = $conn->prepare($sql);
                  $stmt->bind_param("ii", $limit, $offset);
                  $stmt->execute();
                  $result = $stmt->get_result();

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
        
        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #6ca5f4ff;
            text-align: left;
            padding: 12px 15px;
            font-weight: bold;
            border-bottom: 2px solid #ddd;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .action-links a {
            color: #3498db;
            text-decoration: none;
            margin-right: 10px;
        }
        .action-links a:hover {
            text-decoration: underline;
        }
        .action-links a.delete {
            color: #e74c3c;
        }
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
.pagination {
    margin-top: 30px;
    text-align: center;
}
 
        .page-btn:hover,
        .page-num:hover {
            background-color: #5a981c;
        }
        .page-num.active {
            background-color: #73BD24;
            font-weight: bold;
        }
        .page-btn,
        .page-num {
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
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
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
        .update-badge {
            display: inline-block;
            background-color: #ff9f43;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
            margin-left: 8px;
            animation: pulse 1.5s infinite;
        }

                @keyframes highlight {
            0% { background-color: #ffecb3; }
            100% { background-color: #fff8e1; }
        }

        .refresh-btn{
  margin-left:10px;
  padding:6px 12px;
  border:none;
  border-radius:8px;
  cursor:pointer;
  background:#1e90ff;
  color:#fff;
  font-size:13px;
}
.refresh-btn:hover{ opacity:.9; }

/* Message alert styles */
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

/* Confirmation modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: black;
        }
        
        .modal-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        
        .modal-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .modal-btn.confirm {
            background-color: #e74c3c;
            color: white;
        }
        
        .modal-btn.cancel {
            background-color: #95a5a6;
            color: white;
        }
        
        .recently-updated {
            background-color: #fff8e1;
            animation: highlight 2s ease;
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

/* Refresh Icon Button */
.refresh-icon-btn{
    margin-left:10px;
    width:38px;
    height:38px;
    border:none;
    border-radius:50%;
    cursor:pointer;
    background:#1e90ff;
    color:#fff;
    font-size:16px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    transition:all .25s ease;
    box-shadow:0 2px 6px rgba(0,0,0,0.15);
}

/* Hover effect */
.refresh-icon-btn:hover{
    background:#0d6efd;
    transform:scale(1.08);
}

/* Spin animation when hover */
.refresh-icon-btn:hover i{
    animation:spin .8s linear;
}

@keyframes spin{
    from{ transform:rotate(0deg); }
    to{ transform:rotate(360deg); }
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
            <div class="header">
                <h1 style="text-align: center;">TOURISM MANAGEMENT SYSTEM</h1>
            </div>
            </nav>
                    <section class="form-section">
            <h1>Manage Packages <?php if(count($updatedPackageIds) > 0): ?>
                <span class="update-badge"><?= count($updatedPackageIds) ?> updated</span>
            <?php endif; ?>
        <form method="post" style="display:inline">
    <input type="hidden" name="refresh_updates" value="package">
<button type="submit" class="refresh-icon-btn" title="Mark updates as seen">
    <i class="fas fa-rotate-right"></i>
</button>
  </form>
        </h1>

                    
            <!-- Display messages -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
                    <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                    ?>
                </div>
            <?php endif; ?>
    
    <table>
        <thead>
            <tr>
                <th>packID</th>
                
                <th>Pack Title</th>
                <th>Pack Type</th>
                <th>Activity Type</th>
                <th>Price per person</th>
                <th>Pack Duration</th>
                <th>Packfeatures</th>
                <th>creationDate</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php

           //$result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                         $isUpdated = in_array($row['packID'], $updatedPackageIds);
                        echo "<div>";
                        echo "<tr" . ($isUpdated ? " class='recently-updated'" : "") . ">
                        
                        <td>{$row['packID']}" . ($isUpdated ? " <span class='update-badge'>Updated</span>" : "") . "</td>
                        
                        
                        <td>{$row['packTitle']}</td>
                        <td>{$row['packType']}</td> 
                        <td>{$row['activityType']}</td>
                        <td>{$row['pricePerPerson']}</td>
                        <td>{$row['packDuration']}</td>
                        <td>{$row['packfeatures']}</td>
                        <td>{$row['creationDate']}</td>                       
                        <td class='action-links'>
                            <a href='updatepk.php?packID={$row['packID']}'>UPDATE</a>
                         <a href='#' class='delete' onclick='confirmDelete({$row['packID']}, \"{$row['packTitle']}\")'>DELETE</a>
                        </td>
                    </tr>";
                    echo"</div>";
                }
            } else {
                echo "<tr><td colspan='7'>No packages found.</td></tr>";
            }
            ?>
        </tbody>
    </table><br>
    <div class="pagination">        
              
       <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>" class="page-btn">Previous</a>
         <?php endif; ?>

         <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>" class="page-num <?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
         <?php endfor; ?>

         <?php if ($page < $total_pages): ?>
            <a href="?page=<?php echo $page + 1; ?>" class="page-btn">Next</a>
         <?php endif; ?>
            </div>
        </section>
    </div>
        
    <!-- Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Confirm Delete</h2>
                <span class="close">&times;</span>
            </div>
            <p>Are you sure you want to delete package: <span id="packageName"></span>?</p>
            <p class="alert alert-info">This action cannot be undone.</p>
            <div class="modal-buttons">
                <button class="modal-btn cancel" onclick="closeModal()">Cancel</button>
                <button class="modal-btn confirm" onclick="proceedDelete()">Delete</button>
            </div>
        </div>
    </div>

    <script>
        // Variables to store delete information
        let currentDeleteId = null;
        
        // Function to show confirmation modal
        function confirmDelete(packID, packageName) {
            currentDeleteId = packID;
            document.getElementById('packageName').textContent = packageName;
            document.getElementById('deleteModal').style.display = 'block';
        }
        
        // Function to close modal
        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
            currentDeleteId = null;
        }
        
        // Function to proceed with deletion
        function proceedDelete() {
            if (currentDeleteId) {
                window.location.href = 'managepk.php?delete_id=' + currentDeleteId;
            }
        }
        
        // Close modal when clicking on X
        document.querySelector('.close').addEventListener('click', closeModal);
        
        // Close modal when clicking outside of it
        window.addEventListener('click', function(event) {
            if (event.target == document.getElementById('deleteModal')) {
                closeModal();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
         document.querySelector('.refresh-icon-btn').addEventListener('click', function(){
         this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
         });
    </script>
</body>
</html>