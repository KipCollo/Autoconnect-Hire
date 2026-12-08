<?php
require 'database.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password){
        $_SESSION['error'] = "Password and confirm password does not match";
        header("Location: register.php");
        exit;
    }

    $sql = "INSERT INTO users (first_name, last_name, email,password) VALUES ($1, $2, $3, $4)";
    $result = pg_query_params($dbconn, $sql, [$first_name,$last_name,$email, $password]);
     if ($result) {
        $_SESSION['success'] = "Registration successful! <a href='login.php'>Login here</a>.";
    } else {
        $error = pg_last_error($conn);
        if (strpos($error, 'unique constraint') !== false) {
            $_SESSION['error'] = "Username or email already exists.";
        } else {
            $_SESSION['error'] = "Registration failed. Please try again.";
        }
    }

    header("Location: login.php");
    exit;
} else {
    // Prevent direct access via GET request
    header("Location: register.php");
    exit;
}

?>