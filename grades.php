<?php 
    /* 
    * File name:      grades.php
    * Description:    This file includes the page to retrieve display all the grades information of a student.
    *
    * PHP version 7.1.21 
    *
    * @author    Thavisha Thanippuli Appuhamilage <thavisha.thanippuliappuhamilag@dcmail.ca>
    * @version   1.0 (09th November 2024)
    * @version   2.0 (06th December 2024)     
    */  
?>

<?php
    $title = "Grade Page";
    $date = "November 05, 2024";
    $filename = "grades.php";
    $description = "Grade Page for my INFT 2100 Assignment 4";
    $banner = "Students Grade Portal";
    $name = "Thavisha Thanippuli Appuhamilage";

    include("./includes/header.php");

?>
    
<?php
    echo "<header class='py-5'>
            <div class='container px-lg-5'>
                <div class='p-4 p-lg-5 bg-light rounded-3 text-center'>
                    <div class='m-4 m-lg-5'>
                        <h1 class='display-5 fw-bold'>Students $title</h1>
                    </div>
                </div>
            </div>
        </header>";
    //echo "<header class='card text-center'><h1 class='card-header'>Student's $title</h1></header>";

    if (!isset($_SESSION['user'])) 
    {
        $_SESSION['message'] = "You must log in to access your grades.";
        header("Location: ./login.php");
    }

    if (isset($_SESSION['user']['user_id'])) 
    {
        $student_id = $_SESSION['user']['user_id'];
    } 
    else 
    {
        $student_id = '';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'])) 
    {
        $student_id = trim($_POST['student_id']);
    }
    
    if (empty($student_id)) 
    {
        echo "<div class='alert alert-danger text-center'>No student ID provided. Please log in and try again.</div>";
    }
?>

    <h4 class='card-title text-center student-info'>Student Information</h4>
    <table class='table table-striped table-light'>
        <tr class='table-primary'>
            <th class='text-center'>Full Name</th>
            <th class='text-center'>Program Code</th>
            <th class='text-center'>Email</th>
            <th class='text-center'>Enrol Date</th>
            <th class='text-center'>Last Access</th>
        </tr>

        <?php 
            $output_info = "";
            $conn = db_connect();

            $stmt_info = student_information_retrieve($conn);
            
            if ($stmt_info) 
            {
                $result_info = pg_execute($conn, "student_information_retrieve", array($student_id));
                if ($result_info && pg_num_rows($result_info) > 0) 
                {
                    // https://stackoverflow.com/questions/54149758/how-to-only-print-one-row-from-table-in-a-while-statement
                    while ($row = pg_fetch_assoc($result_info)) 
                    {
                        $output_info .= "<tr>
                            <td class='text-center'>{$row['first_name']} {$row['last_name']}</td>
                            <td class='text-center'>{$row['program_code']}</td>
                            <td class='text-center'>{$row['email']}</td>
                            <td class='text-center'>{$row['created_at']}</td>
                            <td class='text-center'>{$_SESSION['last_access']}</td>
                        </tr>";
                    }
                    echo $output_info;
                } 
                else 
                {
                    echo "<tr><td colspan='5' class='text-center'>No student information found for this ID.</td></tr>";
                }
            }
        ?>
    </table>

    <h4 class='card-title text-center grades'>Student Grades</h4>
    <table class='table table-striped table-light'>
        <tr class='table-primary'>
            <th class='text-center'>Course Code</th>
            <th class='text-center'>Course Name</th>
            <th class='text-center'>Highest Grade</th>
            <th class='text-center'>Date Achieved</th>
        </tr>

        <?php 
            $output_grades = "";

            $stmt_grades = student_grades_retrieve($conn);
            if ($stmt_grades) 
            {
                $result_grades = pg_execute($conn, "student_grades_retrieve", array($student_id));
                
                if ($result_grades && pg_num_rows($result_grades) > 0) 
                {
                    while ($row = pg_fetch_assoc($result_grades)) 
                    {
                        $output_grades .= "<tr>
                            <td class='text-center'>{$row['course_code']}</td>
                            <td class='text-center'>{$row['course_name']}</td>
                            <td class='text-center'>{$row['highest_mark']}</td>
                            <td class='text-center'>{$row['achieved_at']}</td>
                        </tr>";
                    }
                    echo $output_grades;
                } 
                else 
                {
                    echo "<tr><td colspan='4' class='text-center'>No grades available because this student is enrolled in the first semester.</td></tr>";
                }
            }
        ?>
    </table>   
    
<?php 
    include("./includes/footer.php");
?>