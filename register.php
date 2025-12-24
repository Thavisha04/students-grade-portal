<?php
    /*
    * File name:      aup.php
    * Description:    This file generates the registration Page for INFT 2100 Assignment 4.
    *
    * PHP version 7.1.21 
    *
    * @author    Thavisha Thanippuli Appuhamilage <thavisha.thanippuliappuhamilag@dcmail.ca>
    * @version   1.0 (06th December 2024)
    */ 
?>

<?php
    $title = "Register Page";
    $filename = "register.php";
    $description = "Register Page for my INFT 2100 Assignment 4";
    $date = "December 01, 2024";
    $banner = "Students Grade Portal Register Page";
    $name = "Thavisha Thanippuli Appuhamilage";
    
    include("./includes/header.php");

    $conn = db_connect();
?>
<?php
    if (isset($_SESSION['user'])) 
    {
        $_SESSION['message'] = "You are already logged in and cannot register again.";
        header("Location: grades.php");
    }
?>

<?php 
    $program = '';
    $email = '';
    $first_name = '';
    $last_name = '';
    $birth_date = '';
    $program = '';
    $password = '';
    $confirm_password = '';
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        if (isset($_POST['program']))
        {
            $program = $_POST['program'];
        }
        else
        {
            $program = '';
        }

        if (isset($_POST['email']))
        {
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        }
        
        if (isset($_POST['first_name']))
        {
            $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
        }
    
        if (isset($_POST['last_name']))
        {
            $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
        }
    
        if (isset($_POST['birth_date']))
        {
            $birth_date = filter_input(INPUT_POST, 'birth_date', FILTER_SANITIZE_STRING);
        }

        if (isset($_POST['password']))
        {
            $password = $_POST['password'];
        }
        
        if (isset($_POST['confirm_password']))
        {
            $confirm_password = $_POST['confirm_password'];
        }
    
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $errors['email'] = "Invalid email address.";
        }
    
        if (empty($first_name))
        {
            $errors['first_name'] = "First name is required.";
        }
        elseif (strlen($first_name) > 50)
        {
            $errors['first_name'] = "First name is too long.";
        }
    
        if (empty($last_name))
        {
            $errors['last_name'] = "Last name is required.";
        }
        elseif (strlen($last_name) > 50)
        {
            $errors['last_name'] = "Last name is too long.";
        }
    
        if (empty($birth_date)) 
        {
            $errors['birth_date'] = "Birthdate is required.";
        }
    
        if (empty($program) || !in_array($program, ['CPGA', 'CPGM']))
        {
            $errors['program'] = "Please select a program.";
        }
    
        if (empty($password))
        {
            $errors['password'] = "Password is required.";
        }
        elseif (strlen($password) < 8 || strlen($password) > 50)
        {
            $errors['password'] = "Password must be between 8 and 50 characters.";
        }
    
        if ($password !== $confirm_password)
        {
            $errors['confirm_password'] = "Passwords do not match.";
        }
    
        
        if (empty($errors))
        {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            register_user($conn, $email, $hashed_password, $first_name, $last_name, $birth_date);

            $result = pg_execute($conn, "register_user", [$email, $hashed_password, $first_name, $last_name, $birth_date]);

            if ($result)
            {
                
                // pg_execute($conn, "log_activity", [$user_id, "User registered"]);
                // logActivity("New user registered: Email = $email");

                $_SESSION['message'] = "Registration successful! Please log in.";
                logActivity("New user registered successfully.");
                header("Location: ./login.php");
                ob_flush();
            }
            else
            {
                $errors['general'] = "An error occurred during registration. Please try again.";
            }
        }
    }
?>

<!-- Registration Form -->
 <br><br>
<form class="form" method="POST" action="register.php">
    <!-- Email -->
    &nbsp;&nbsp;&nbsp;&nbsp;<label for="email">Email:</label><br>
    &nbsp;&nbsp;&nbsp;&nbsp;<input type="email" id="email" name="email" size="50" value="<?php echo $email;?>">
    <?php
    if (isset($errors['email'])) { 
        echo '<span class="error">' . $errors['email'] . '</span>';
    }
    ?>

    <!-- First Name -->
    <br><br>&nbsp;&nbsp;&nbsp;&nbsp;<label for="first_name">First Name:</label><br>
    &nbsp;&nbsp;&nbsp;&nbsp;<input type="text" id="first_name" name="first_name" size="50" value="<?php echo $first_name;?>">
    <?php
    if (isset($errors['first_name'])) {
        echo '<span class="error">' . $errors['first_name'] . '</span>';
    }
    ?>

    <!-- Last Name -->
    <br><br>&nbsp;&nbsp;&nbsp;&nbsp;<label for="last_name">Last Name:</label><br>
    &nbsp;&nbsp;&nbsp;&nbsp;<input type="text" id="last_name" name="last_name" size="50" value="<?php echo $last_name;?>">
    <?php
    if (isset($errors['last_name'])) {
        echo '<span class="error">' . $errors['last_name'] . '</span>';
    }
    ?>

    <!-- Birthdate -->
    <br><br>&nbsp;&nbsp;&nbsp;&nbsp;<label for="birth_date">Birthdate (YYYY-MM-DD):</label><br>
    &nbsp;&nbsp;&nbsp;&nbsp;<input type="date" id="birth_date" name="birth_date" size="50" value="<?php echo $birth_date;?>">
    <?php
    if (isset($errors['birth_date'])) {
        echo '<span class="error">' . $errors['birth_date'] . '</span>';
    }
    ?>

    <!-- Program -->
    <br><br>&nbsp;&nbsp;&nbsp;&nbsp;<label for="program">Program:</label><br>
    &nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" id="cpga" name="program" value="CPGA"
        <?php
        if ($program === 'CPGA') {
            echo 'checked';
        }
        ?>> CPGA
    &nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" id="cpgm" name="program" value="CPGM"
        <?php
        if ($program === 'CPGM') {
            echo 'checked';
        }
        ?>> CPGM
    <?php
    if (isset($errors['program'])) {
        echo '&nbsp;&nbsp;&nbsp;&nbsp;<span class="error">' . $errors['program'] . '</span>';
    }
    ?>

    <!-- Password -->
    <br><br>&nbsp;&nbsp;&nbsp;&nbsp;<label for="password">Password:</label><br>
    &nbsp;&nbsp;&nbsp;&nbsp;<input type="password" id="password" name="password" size="50" required>
    <?php
    if (isset($errors['password'])) {
        echo '<span class="error">' . $errors['password'] . '</span>';
    }
    ?>

    <!-- Confirm Password -->
    <br><br>&nbsp;&nbsp;&nbsp;&nbsp;<label for="confirm_password">Confirm Password:</label><br>
    &nbsp;&nbsp;&nbsp;&nbsp;<input type="password" id="confirm_password" name="confirm_password" size="50" required>
    <?php
    if (isset($errors['confirm_password'])) {
        echo '<span class="error">' . $errors['confirm_password'] . '</span>';
    }
    ?>

    <!-- Submit Button -->
    <br><br>&nbsp;&nbsp;&nbsp;&nbsp;<button type="submit" class="btn btn-primary">Register</button><br><br>
</form>


<?php 
    include("./includes/footer.php");
?>