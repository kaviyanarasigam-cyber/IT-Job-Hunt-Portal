<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['upload'])){

    $user_id = $_SESSION['user_id'];

    // resume file details
    $resume_name = $_FILES['resume']['name'];
    $resume_tmp  = $_FILES['resume']['tmp_name'];

    // uploads folder
    $folder = "uploads/";
    if(!is_dir($folder)){
        mkdir($folder);
    }

    // unique file name
    $path = $folder . time() . "_" . $resume_name;

    // move file
    if(move_uploaded_file($resume_tmp, $path)){

        // 🔥 MAIN FIX – DB UPDATE
        mysqli_query(
            $conn,
            "UPDATE user_profile 
             SET resume='$path' 
             WHERE user_id='$user_id'"
        );

        // go back to home
        header("Location: home.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Upload Resume</title>
<style>
body{
    font-family: Arial;
    background:#f4f4f4;
}
.card{
    width:40%;
    margin:100px auto;
    background:#fff;
    padding:30px;
    text-align:center;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
h2{
    color:#ff6600;
}
input[type=file]{
    margin:20px 0;
}
button{
    padding:10px 25px;
    background:#ff6600;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.back{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#333;
}
</style>
</head>
<body>

<div class="card">
    <h2>Upload Your Resume</h2>
    <p>Upload once and apply for jobs easily</p>

    <form method="post" enctype="multipart/form-data">
        <input type="file" name="resume" required><br>
        <button type="submit" name="upload">Upload Resume</button>
    </form>

    <a href="home.php" class="back">⬅ Back to Home</a>
</div>

</body>
</html>
