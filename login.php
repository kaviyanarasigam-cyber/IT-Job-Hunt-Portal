<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $query  = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        // ✅ SESSION SET (FIXED)
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role']    = strtolower($row['role']);   // employer / jobseeker
        $_SESSION['name']    = $row['username'];           // FIXED

        // ✅ SAME DASHBOARD FOR ALL
        header("Location: home.php");
        exit;

    }else{
        $error = "Invalid Email or Password";
    }
}
?>
