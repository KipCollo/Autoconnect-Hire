<?php

$host = 'localhost';
$port = '5432';
$db_name = 'AutoConnect_Car_Hire';
$user = 'postgres';
$password = 'postgres';

$conn_string = "host=$host port=$port dbname=$db_name user=$user password=$password";
$dbconn = pg_connect($conn_string);

if(!$dbconn){
    die("Database connection failed!");
}

?>