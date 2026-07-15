<?php
session_start();
include('../includes/config.php');

$email = $_POST['email'];
$password = md5($_POST['password']);

$query = mysqli_query($conn,
"SELECT * FROM users WHERE email='$email' AND password='$password'");

$user = mysqli_fetch_assoc($query);

if($user){

    $_SESSION['admin'] = $user['name'];
    header("Location: dashboard.php");

}else{

    echo "Invalid Login";

}
?>