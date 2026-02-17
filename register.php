<?php
session_start();
include "db.php";

if(isset($_POST['register'])){

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // 🔥 ROLE FROM FORM (IMPORTANT FIX)
    $role = strtolower(str_replace(' ', '', $_POST['role']));
    // Employer   → employer
    // Job Seeker → jobseeker

    // OPTIONAL (recommended)
    // $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, password, role)
              VALUES ('$name', '$email', '$password', '$role')";

    if(mysqli_query($conn, $query)){

        $_SESSION['user_id']  = mysqli_insert_id($conn);
        $_SESSION['username'] = $name;
        $_SESSION['role']     = $role;

        header("Location: home.php");
        exit;

    } else {
        echo "Register Failed ❌";
    }
}
?>
