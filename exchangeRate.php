

<?php
include('includes/configure.php');

if(isset($_POST['rate'])){
    $rate = $_POST['rate'];

    $stmt = $conn->prepare("UPDATE settings SET setting_value=? WHERE setting_key='usd_to_mmk'");
    $stmt->bind_param("s",$rate);
    $stmt->execute();

    echo "success";
}
?>
