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
            color: #ffffff;
            padding-bottom: 30px;
            padding-top: 30px;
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

        .new-row {
    background-color: #d1e7ff; /* light blue highlight */
    transition: background-color 2s ease;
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
            <h1>View User Payment</h1>
    
    <table>
        <thead>
            <tr>
                <th>PaymentID</th>
                <th>BookingID</th>
                <th>uID</th>
                <th>PaymentDate</th>
                
                <th>PaymentMethod</th>
                <th>TransactionID</th>
                <th>Amount</th>
               
            </tr>
        </thead>
        <tbody>
          <?php
            include('includes/configure.php'); // your DB connection file
           
            $conn->query("UPDATE notifications SET is_seen = 1 WHERE type = 'payment'");
            //$conn->query("UPDATE notifications SET is_seen=1 WHERE type='message' AND is_seen=0");

            
           $limit = 15;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            if ($page < 1) $page = 1;
            $offset = ($page - 1) * $limit;

            
              $total_sql = "SELECT COUNT(*) AS total FROM tbpayment";
              $total_stmt = $conn->query($total_sql);
              $total_row = $total_stmt->fetch_assoc();
              $total_rows = $total_row['total'];
              $total_pages = ceil($total_rows / $limit);

            $sql = "SELECT paymentID,bookingID,uID,paymentDate,amount,paymentMethod,transactionID FROM tbpayment LIMIT ? OFFSET ?";
                  $stmt = $conn->prepare($sql);
                  $stmt->bind_param("ii", $limit, $offset);
                  $stmt->execute();
                  $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // highlight condition: treat unseen messages as new
                 //$highlightClass = ($row['paymentID'] == $latestID) ? "new-row" : "";
                    echo "<tr>
                        <td>{$row['paymentID']}</td>
                        <td>{$row['bookingID']}</td>
                        <td>{$row['uID']}</td>
                        <td>{$row['paymentDate']}</td>
                        
                        <td>{$row['paymentMethod']}</td>
                        <td>{$row['transactionID']}</td> 
                        <td>{$row['amount']}</td>                       

                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No Payment found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
            <br>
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
        </section>
 <div style="text-align: right; margin-bottom: 15px;">
    
</div>
    </div>
</body>
</html>
<!-- JS to remove highlight after few seconds -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const newRows = document.querySelectorAll(".new-row");
    setTimeout(() => {
        newRows.forEach(row => {
            row.classList.remove("new-row");
        });
    }, 10000); // 10 sec fade
});
</script>