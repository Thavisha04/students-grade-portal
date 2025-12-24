<?php 
    /* 
    * File name:      aup.php
    * Description:    This file generates the Login Page for INFT 2100 Assignment 4.
    *
    * PHP version 7.1.21 
    *
    * @author    Thavisha Thanippuli Appuhamilage <thavisha.thanippuliappuhamilag@dcmail.ca>
    * @version   1.0 (06th December 2024)    
    */ 
?>

<?php
    $title = "Login Page";
    $filename = "login.php";
    $description = "Login Page for my INFT 2100 Assignment 4";
    $date = "December 01, 2024";
    $banner = "Students Grade Portal Login Page";
    $name = "Thavisha Thanippuli Appuhamilage";
    
    include("./includes/header.php");
?>

<?php 
    $msg = isset($_SESSION['message']) ? $_SESSION['message'] : "";
    if ($msg) 
    {
        echo "<div class='alert alert-success' role='alert'>$msg</div>";
        $_SESSION['message'] = "";
    }
?>

<?php 
    $user_id = "";
    if (isset($_COOKIE['LOGIN_COOKIE'])) 
    {
        $user_id = $_COOKIE['LOGIN_COOKIE']; 
    }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
        {
            $student_id = trim($_POST['student_id']);
            $password = trim($_POST['password']);

            if (empty($student_id) || empty($password)) 
            {
                $error_message = "Please enter both student ID and password.";
            } 

            // Learned how to use ctype_digit from - https://www.geeksforgeeks.org/php-ctype_digit-function/
            else if (!ctype_digit($student_id)) 
            {
                $error_message = "Student ID must contain only numbers.";
            } 
            else 
            {
                $conn = db_connect();
                $stmt = pg_prepare($conn, "user_login", "SELECT * FROM users WHERE user_id = $1");
                $result = pg_execute($conn, "user_login", array($student_id));
                $user = pg_fetch_assoc($result);
            
            if ($user) 
            {
                if (password_verify($password, $user['password'])) 
                {
                    $_SESSION['user'] = $user;
                    $_SESSION['last_access'] = $user['last_access'];

                    $update_stmt = pg_prepare($conn, "update_last_access", "UPDATE users SET last_access = NOW() WHERE user_id = $1");
                    pg_execute($conn, "update_last_access", array($user['user_id']));

                    setcookie('LOGIN_COOKIE', $user['user_id'], time() + 60 * 60 * 24 * 30, '/');
                    logActivity("User logged in successfully: Student ID = $student_id");

                    header("Location: grades.php");
                } 
                else 
                {
                    $error_message = "Invalid Student ID or Password.";
                    logActivity("Failed login attempt: Student ID = $student_id");
                }
            } 
            else 
            {
                $error_message = "Login Unsuccessful. Student ID not found.";
                logActivity("Failed login attempt: Student ID = $student_id");
            }
        }
    }

    
?>

<div class="container">
    <br><br><h2 class="text-center"><?php echo $title; ?></h2>
    
    <?php 
        if (isset($error_message)) 
        {
            echo "<div class='alert alert-danger' role='alert'>$error_message</div>";
        }
    ?>
    
    <form method="POST" action="login.php">
        <div class="mb-3">
            <label for="student_id" class="form-label">Student ID</label>
            <input type="text" class="form-control" id="student_id" name="student_id" value="<?php echo htmlspecialchars($user_id); ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button><br><br>
    </form>
</div>

<?php 
    include("./includes/footer.php");
?>