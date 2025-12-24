<?php 
    /* 
    * File name:      header.php
    * Description:    This file includes the header content for all the pages of the website.
    *
    * PHP version 7.1.21 
    *
    * @author    Thavisha Thanippuli Appuhamilage <thavisha.thanippuliappuhamilag@dcmail.ca>
    * @version   1.0 (09th November 2024) 
    * @version   2.0 (06th December 2024)  
    */
?>

<?php 
    require("functions.php");
    session_start(); 
    ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>INFT 2100 - <?php echo $title; ?></title>

    <link href="./css/style.css" rel="stylesheet">
    <link href="./css/mystyle.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="./assets/favicon.ico"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container px-lg-5">
            <a class="navbar-brand college" href="https://www.example.com/"><img class="school-logo w-25" src="./images/schoollogo.png" alt="school logo">   Durham College</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Home</a></li>
                    <?php
                    if (isset($_SESSION['user'])) 
                    {
                        // Display these links if the user is logged in
                        echo '<li class="nav-item"><a class="nav-link" href="grades.php">Dashboard</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>';
                    } 
                    else 
                    {
                        // Display these links if the user is not logged in
                        echo '<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>';
                        echo '<li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>';
                    }
                    ?>
                </ul>
            </div>
        </div>
    </nav>
</head>
<body>
<!--
    Name: <?php echo $name. "\n"; ?>
    Date: <?php echo $date. "\n"; ?>
    File name: <?php echo $filename. "\n"; ?>
    Description: <?php echo $description. "\n"; ?>
    Banner: <?php echo $banner. "\n"; ?>
-->
