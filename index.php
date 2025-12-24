<?php 
    /* 
    * File name:      index.php
    * Description:    This file includes the page to display the grade portal of the college's website.
    *
    * PHP version 7.1.21 
    *
    * @author    Thavisha Thanippuli Appuhamilage <thavisha.thanippuliappuhamilag@dcmail.ca>
    * @version   1.0 (09th November 2024) 
    * @version   2.0 (06th December 2024)
    */  
?>

<?php
    $title = "Home Page";
    $filename = "index.php";
    $description = "Home Page for my INFT 2100 Assignment 4";
    $date = "November 05, 2024";
    $banner = "Students Grade Portal Home Page";
    $name = "Thavisha Thanippuli Appuhamilage";
    
    include("./includes/header.php");
?>


<!-- Header-->
<header class="py-5">
    <div class="container px-lg-5">
        <div class="p-4 p-lg-5 bg-light rounded-3 text-center">
            <div class="m-4 m-lg-5">
                <h1 class="display-5 fw-bold">Student Grades Portal</h1>
                <p class="fs-4">Click the button below to find student information and their grades for each course.</p>
                <a class="btn btn-primary btn-lg" href="login.php">View Grades and Student Information</a>
            </div>
        </div>
    </div>
</header>
<!-- Page Content-->
<section class="pt-4">
    <div class="container px-lg-5">
        <!-- Page Features-->
        <div class="row gx-lg-5">
            <div class="col-lg-6 col-xxl-4 mb-5">
                <div class="card bg-light border-0 h-100">
                    <div class="card-body text-center p-4 p-lg-5 pt-0 pt-lg-0">
                        <div class="feature bg-primary bg-gradient text-white rounded-3 mb-4 mt-n4"><i class="bi bi-collection"></i></div>
                        <h2 class="fs-4 fw-bold">Assignment Details</h2>
                        <p class="mb-0">Find out your grades for each assignment, due dates adn submission dates, and feedback from your professors.</p>
                    </div>
                </div>
                </div>
                <div class="col-lg-6 col-xxl-4 mb-5">
                    <div class="card bg-light border-0 h-100">
                        <div class="card-body text-center p-4 p-lg-5 pt-0 pt-lg-0">
                            <div class="feature bg-primary bg-gradient text-white rounded-3 mb-4 mt-n4"><i class="bi bi-cloud-download"></i></div>
                            <h2 class="fs-4 fw-bold">Transcript Access</h2>
                            <p class="mb-0">Request for a transcript or download the unofficial transcript.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xxl-4 mb-5">
                    <div class="card bg-light border-0 h-100">
                        <div class="card-body text-center p-4 p-lg-5 pt-0 pt-lg-0">
                            <div class="feature bg-primary bg-gradient text-white rounded-3 mb-4 mt-n4"><i class="bi bi-card-heading"></i></div>
                            <h2 class="fs-4 fw-bold">Attendance Records</h2>
                            <p class="mb-0">Summary of attendance or participation for each course.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xxl-4 mb-5">
                    <div class="card bg-light border-0 h-100">
                        <div class="card-body text-center p-4 p-lg-5 pt-0 pt-lg-0">
                            <div class="feature bg-primary bg-gradient text-white rounded-3 mb-4 mt-n4"><i class="bi bi-bootstrap"></i></div>
                            <h2 class="fs-4 fw-bold">GPA Calculation</h2>
                            <p class="mb-0">GPA breakdown by semester, current GPA and cumulative GPA.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xxl-4 mb-5">
                    <div class="card bg-light border-0 h-100">
                        <div class="card-body text-center p-4 p-lg-5 pt-0 pt-lg-0">
                            <div class="feature bg-primary bg-gradient text-white rounded-3 mb-4 mt-n4"><i class="bi bi-code"></i></div>
                            <h2 class="fs-4 fw-bold">Progress Tracking</h2>
                            <p class="mb-0">Degree progress showing completed credits and remaining requirements. Advising notes and course recommendations for the next term.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xxl-4 mb-5">
                    <div class="card bg-light border-0 h-100">
                        <div class="card-body text-center p-4 p-lg-5 pt-0 pt-lg-0">
                            <div class="feature bg-primary bg-gradient text-white rounded-3 mb-4 mt-n4"><i class="bi bi-patch-check"></i></div>
                            <h2 class="fs-4 fw-bold">Messages and Notifications</h2>
                            <p class="mb-0">Messages from instructors or the academic department. Notifications for upcoming tests, assignment deadlines, grade updates, or newly added content.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php 
// References
// The idea to make this website and the example links I used are from the official durhamcollege.ca website.
?>

<?php include("./includes/footer.php");
?>