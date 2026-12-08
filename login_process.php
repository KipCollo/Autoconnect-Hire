<?php
require 'database.php';

if($_SERVER['REQUEST_METHOD' === 'POST']){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT username, password FROM users WHERE email = $1";
    $result = pg_query_params($dbconn, $sql,[$email]);


    // if ($result && pg_num_rows($result) === 1) {
    //     $user = pg_fetch_assoc($result);

    //     if (password_verify($password, $user['password_hash'])) {
    //         session_regenerate_id(true);
    //         $_SESSION['user_id'] = $user['id'];
    //         $_SESSION['username'] = $user['username'];
            
    //         header("Location: dashboard.php");
    //         exit;
    //     }
    // }

    $_SESSION['error'] = "Invalid email or password.";
    header("Location: login.php");
    exit;
}
?>