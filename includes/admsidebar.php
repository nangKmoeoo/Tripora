        <html lang="en">
   <head>
      <!-- your existing head content -->
      <style>

        .sidebar {
    width: 200px;
    position: fixed;
    height: 100vh;
    background: #1e272e;
    padding-top: 20px;
}

.sidebar-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    color: #dcdde1;
    text-decoration: none;
    transition: all 0.3s ease;
}

.sidebar-link:hover {
    background: #485460;
    color: #fff;
}

.sidebar-link.active {
    background: #485460;
    color: #fff;
    font-weight: bold;
    
}

.sidebar-profile {
    text-align: center;
    padding: 15px 10px;
    border-bottom: 1px solid #485460;
    margin-bottom: 10px;
}

.sidebar-profile img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    margin-bottom: 8px;
}

.sidebar-profile h4 {
    margin: 0;
    font-size: 14px;
    color: #fff;
}

.sidebar-profile small {
    color: #aaa;
}

</style>
   </head>

<div class="sidebar">

<div class="sidebar-profile">
    <img src="images/admprofile.jpg" alt="Admin">
    <h4>Administrator</h4>
    <small>Admin Panel</small>
</div>

    <a href="admindashboard.php"
       class="sidebar-link <?= ($currentPage == 'admindashboard.php') ? 'active' : '' ?>">
        <i class="fas fa-chart-line"></i>
        Dashboard
    </a>

    <a href="manageuser.php"
       class="sidebar-link <?= ($currentPage == 'manageuser.php') ? 'active' : '' ?>">
        <i class="fas fa-users"></i>
        Users
    </a>

    <a href="createpk.php"
       class="sidebar-link <?= ($currentPage == 'createpk.php') ? 'active' : '' ?>">
        <i class="fas fa-plus-circle"></i>
        Create Package
    </a>

    <a href="managepk.php"
       class="sidebar-link <?= ($currentPage == 'managepk.php') ? 'active' : '' ?>">
        <i class="fas fa-box-open"></i>
        Update Packages
    </a>

    <a href="Updatehotels.php"
       class="sidebar-link <?= ($currentPage == 'Updatehotels.php') ? 'active' : '' ?>">
        <i class="fas fa-hotel"></i>
        Update Hotels
    </a>

    <a href="viewbooking.php"
       class="sidebar-link <?= ($currentPage == 'viewbooking.php') ? 'active' : '' ?>">
        <i class="fas fa-calendar-check"></i>
        Bookings
    </a>

    <a href="viewpayment.php"
       class="sidebar-link <?= ($currentPage == 'viewpayment.php') ? 'active' : '' ?>">
        <i class="fas fa-credit-card"></i>
        Payments
    </a>

    <a href="viewmessage.php"
       class="sidebar-link <?= ($currentPage == 'viewmessage.php') ? 'active' : '' ?>">
        <i class="fas fa-envelope"></i>
        Messages
    </a>

</div>

    </html>