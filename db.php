<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dpname = 'ecommerce_db';

//create connection
$conn = new mysqli($host,$user,$pass,$dpname);
//check connection
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
session_start();
?>