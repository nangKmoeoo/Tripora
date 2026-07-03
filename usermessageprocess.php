<?php
include("includes/configure.php");
$uID=$_POST['uID'];
$name=$_POST['Name'];//
$email=$_POST['Email'];//
$ph=$_POST['Phone_number'];//
$mg=$_POST['Message'];//

$insert=mysqli_query($conn,"insert into tbusermessages (uID, name, msgemail, phNo, message) values ('$uID','$name','$email','$ph','$mg')"); //(name, msgemail, phNo, message) 
if($insert){
    // $_SESSION['message']= "Your email has sent!";
    echo "<script>alert('Thank You ! For Comment.'); window.history.back();</script>"; //header("Location:index.php");
}

?>