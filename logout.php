<?php 
    /* 
    * File name:      aup.php
    * Description:    This file generates the logout page for INFT 2100 Assignment 4.
    *
    * PHP version 7.1.21 
    *
    * @author    Thavisha Thanippuli Appuhamilage <thavisha.thanippuliappuhamilag@dcmail.ca>
    * @version   1.0 (06th December 2024)    
    */ 
?>

<?php
    $title = "Logout Page";
    $filename = "logout.php";
    $description = "Logout Page for my INFT 2100 Assignment 4";
    $date = "December 01, 2024";
    $banner = "Students Grade Portal Logout Page";
    $name = "Thavisha Thanippuli Appuhamilage";
    
    include("./includes/header.php");
?>

<?php 
    session_unset();
    session_destroy();
    session_start();

    logActivity("User logged out.");

    $_SESSION['message'] = "You have successfully logged out";
    header("Location: ./login.php");
    ob_flush();
?>

<?php 
    include("./includes/footer.php");
?>