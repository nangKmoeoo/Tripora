          <?php
            include('includes/configure.php'); // your DB connection file
            // Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Prepare delete statement
    $delete_sql = "DELETE FROM user WHERE uID = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $delete_id);
    
    if ($delete_stmt->execute()) {
        $_SESSION['message'] = "User deleted successfully!";
        $_SESSION['message_type'] = "success";
        
        // Also delete any associated notifications for this user
        $conn->query("DELETE FROM notifications WHERE type = 'user' AND reference_id = $delete_id");
    } else {
        $_SESSION['message'] = "Error deleting user: " . $conn->error;
        $_SESSION['message_type'] = "error";
    }
    
    // Redirect to avoid form resubmission
    header("Location: manageuser.php");
    exit();

}

     $conn->query("UPDATE notifications SET is_seen = 1 WHERE type = 'user'");
            
             $limit = 15;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            if ($page < 1) $page = 1;
            $offset = ($page - 1) * $limit;

            
              $total_sql = "SELECT COUNT(*) AS total FROM user WHERE userType='user'";
              $total_stmt = $conn->query($total_sql);
              $total_row = $total_stmt->fetch_assoc();
              $total_rows = $total_row['total'];
              $total_pages = ceil($total_rows / $limit);

            $sql = "SELECT uID, uname, email, password FROM user WHERE userType='user' LIMIT ? OFFSET ?";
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
            <div class="header">
                <h1 style="text-align: center;">TOURISM MANAGEMENT SYSTEM</h1>
            </div>
            </nav>
        <section class="form-section">
            <h1>Manage User</h1>
    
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
                <th>UId</th>
                <th>Name</th>
                <th>Email</th>
                <th>password</th>
                <th>Action</th>
               
            </tr>
        </thead>
        <tbody>
          <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['uID']}</td>
                        <td>{$row['uname']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['password']}</td>                        
                        <td class='action-links'>
    <a href='viewbooking.php?uID={$row['uID']}'>VIEW Booking</a>
   <a href='#' class='delete' onclick='confirmDelete({$row['uID']}, \"{$row['uname']}\")'>DELETE</a>
                        </td>
 
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No user found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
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
            <p>Are you sure you want to delete user &nbsp<span id="customerName"></span>?</p>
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
        function confirmDelete(uID, customerName) {
            currentDeleteId = uID;
            document.getElementById('customerName').textContent = customerName;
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
                window.location.href = 'manageuser.php?delete_id=' + currentDeleteId;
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
    </script>
</body>
</html>