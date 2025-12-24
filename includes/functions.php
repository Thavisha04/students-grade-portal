<?php 
    /* 
    * File name:      functions.php
    * Description:    This file includes the functions used to connect and retrieve data from the database.
    *
    * PHP version 7.1.21 
    *
    * @author    Thavisha Thanippuli Appuhamilage <thavisha.thanippuliappuhamilag@dcmail.ca>
    * @version   1.0 (09th November 2024)   
    * @version   2.0 (06th December 2024)  
    */
?>

<?php 

/** 
    * Establishes a connection to the PostgreSQL database. 
    * 
    * @return Resource Connection to the specified PostgreSQL database.
    *
*/ 

function db_connect() 
{
    return pg_connect("host=127.0.0.1 dbname=thanippulit_db user=thanippulit password=100942614");
}


/** 
    * Prepares an SQL statement to retireve information about a student.
    * 
    * @param Connection $conn The database connection resource.
    * 
    * @return PreparedStatement Prepared statement for fetching student information, 
    * including first name, last name, program code, and email.
    *  
*/

function student_information_retrieve($conn) 
{
    $sql_info = "SELECT u.first_name, u.last_name, s.program_code, u.email, u.created_at, u.last_access
                FROM students s
                INNER JOIN users u ON s.student_id = u.user_id
                WHERE s.student_id = $1";

    return pg_prepare($conn,"student_information_retrieve",$sql_info);
}


/** 
    * Prepares an SQL statement to retrieve a student's grades information.
    * 
    * @param Connection $conn The database connection resource.
    * @return PreparedStatement Prepared statement for fetching a student's grades,
    * including course code, course name, highest final mark, and the date achieved.  
    *
*/ 

function student_grades_retrieve($conn) 
{
    $sql_grades = "SELECT c.course_code, c.course_name, MAX(m.final_mark) AS highest_mark, m.achieved_at
                    FROM courses c
                    INNER JOIN marks m ON c.course_code = m.course_code
                    WHERE m.student_id = $1
                    GROUP BY c.course_code, c.course_name, m.achieved_at";
            
    return pg_prepare($conn,"student_grades_retrieve",$sql_grades);
}

/** 
    * Updates the last access time for a user. 
    * 
    * @param Connection $conn The database connection resource. 
    * @return PreparedStatement Prepared statement for updating the last access time. 
*/

function update_last_access($conn) 
{
    $sql_last_access = "UPDATE users SET last_access = NOW() WHERE user_id = $1";
    return pg_prepare($conn, "update_last_access", $sql_last_access);
}


/** 
    * Inserts a new student into the database. 
    * @param Connection $conn The database connection resource. 
    * @return PreparedStatement Prepared statement for inserting a new student. 
*/

function student_insert($conn) 
{
    $sql_student_insert = "INSERT INTO students (user_id, program_code) VALUES ($1, $2)";
    return pg_prepare($conn, "student_insert", $sql_student_insert);
}

/** 
    * Registers a new user in the database. 
    * @param Connection $conn The database connection resource. 
    * @param string $email The user's email address. 
    * @param string $password The user's password. 
    * @param string $first_name The user's first name. 
    * @param string $last_name The user's last name. 
    * @param string $birth_date The user's birth date. 
    * @return PreparedStatement Prepared statement for registering a new user. 
*/

//function register_user($conn, $email, $hashed_password, $first_name, $last_name, $birth_date, $program) 
function register_user($conn, $email, $password, $first_name, $last_name, $birth_date) 
{
    $sql_register_user = "INSERT INTO users (email, password, first_name, last_name, birth_date, created_at, last_access) 
                          VALUES ($1, $2, $3, $4, $5, NOW(), NOW()) RETURNING user_id";
    return pg_prepare($conn, "register_user", $sql_register_user);    
}

/** 
    * Logs an activity message to a log file. 
    * @param string $message The activity message to log. 
*/

// Used the php manual and stackoverflow to learn about logDir, is_dir and mkdir:
// https://www.php.net/manual/en/function.mkdir.php
// https://www.php.net/manual/en/function.is-dir.php
// https://stackoverflow.com/questions/1399174/php-mkdir-recursive-true-skips-last-directory

function logActivity($message) 
{
    $logDir = "./logs";
    if (!is_dir($logDir)) 
    {
        mkdir($logDir, 0777, true); 
    }

    $logFile = $logDir . "/activity.log"; 
    $timestamp = date("Y-m-d H:i:s"); 
    $logEntry = "$timestamp - $message\n"; 

    $activityFile = fopen($logFile, 'a'); 
    fwrite($activityFile, $logEntry);    
    fclose($activityFile);            
}
?> 