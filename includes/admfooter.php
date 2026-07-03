<!-- Admin Footer -->
<footer style="
    background:#2c3e50; 
    color:white; 
    padding:20px 0; 
    font-size:14px; 
    position: relative;
    margin-left:200px; /* Offset sidebar */
    min-height:80px;
">
    <div style="max-width:1200px; margin:auto; display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center;">
        
        <!-- Left Section -->
        <div style="flex:1; min-width:200px; padding:10px;">
            <h3 style="margin-bottom:10px; color:#73bd24;">Tripora Admin</h3>
            <p>Manage all users, bookings, payments, and tour packages efficiently.</p>
        </div>
        
        <!-- Center Section -->
        <div style="flex:1; min-width:200px; text-align:center; padding:10px;">
            <p>&copy; <?= date('Y'); ?> Tripora. All rights reserved.</p>
            <p>Version 1.0.0</p>
        </div>
        
        <!-- Right Section -->
        <div style="flex:1; min-width:200px; text-align:right; padding:10px;">
            <p>Follow us:</p>
            <a href="#" style="color:white; margin:0 5px;"><i class="fab fa-facebook-f"></i></a>
            <a href="#" style="color:white; margin:0 5px;"><i class="fab fa-twitter"></i></a>
            <a href="#" style="color:white; margin:0 5px;"><i class="fab fa-instagram"></i></a>
            <a href="#" style="color:white; margin:0 5px;"><i class="fab fa-linkedin-in"></i></a>
        </div>

    </div>
</footer>

<style>
footer a:hover {
    color: #73bd24;
    transition: 0.3s;
}

/* Make responsive for smaller screens */
@media screen and (max-width: 768px){
    footer {
        margin-left:0; /* On mobile, sidebar collapses */
    }
    footer div {
        text-align:center !important;
        margin-bottom:10px;
    }
}
</style>
