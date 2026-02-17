<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* FETCH EMPLOYER DATA */
$result = mysqli_query($conn,"SELECT * FROM employers WHERE user_id='$user_id'");
$data = mysqli_fetch_assoc($result);

/* UPDATE DATA */
if(isset($_POST['update'])){
    $company_name = $_POST['company_name'];
    $email        = $_POST['email'];
    $mobile       = $_POST['mobile'];
    $location     = $_POST['location'];
    $industry     = $_POST['industry'];
    $description  = $_POST['description'];

    mysqli_query($conn,"
        UPDATE employers SET
        company_name='$company_name',
        email='$email',
        mobile='$mobile',
        location='$location',
        industry='$industry',
        description='$description'
        WHERE user_id='$user_id'
    ");

    header("Location: employer_profile.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Company Profile</title>
<link rel="stylesheet" href="home.css">

<style>
body{
    background:#f6f7fb;
}

/* PAGE – same width feel as profile but smaller */
.edit-page{
    width:48%;
    margin:45px auto;
}

/* CARD – same profile card style */
.edit-card{
    background:#fff;
    padding:28px 32px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,0.08);
}

/* TITLE – profile section heading style */
.edit-card h2{
    font-size:20px;
    font-weight:600;
    margin-bottom:22px;
    border-left:4px solid #ff7a18;
    padding-left:12px;
    color:#ff7a18;
}

/* FORM GROUP */
.form-group{
    margin-bottom:14px;
}
.form-group label{
    display:block;
    font-size:14px;
    font-weight:600;
    margin-bottom:5px;
    color:#333;
}
.form-group input,
.form-group textarea{
    width:100%;
    padding:9px 12px;
    font-size:14px;
    border-radius:10px;
    border:1px solid #ddd;
}
.form-group textarea{
    height:80px;
    resize:none;
}

/* BUTTONS – same profile button style */
.btn-group{
    margin-top:22px;
    display:flex;
    gap:14px;
}
.save-btn{
    background:#ff7a18;
    color:#fff;
    padding:9px 22px;
    border:none;
    border-radius:25px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
}
.cancel-btn{
    padding:9px 22px;
    border-radius:25px;
    background:#eee;
    color:#333;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
}
.save-btn:hover{opacity:0.9;}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">
        <img src="images/logo.png">
        <span>IT Job Hunt</span>
    </div>
    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="jobs.php">All Jobs</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="employer_profile.php" class="active">Profile</a></li>
    </ul>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="edit-page">
<div class="edit-card">

    <h2>Edit Company Profile</h2>

    <form method="post">
        <div class="form-group">
            <label>Company Name</label>
            <input type="text" name="company_name" value="<?= $data['company_name'] ?>" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= $data['email'] ?>" required>
        </div>

        <div class="form-group">
            <label>Mobile</label>
            <input type="text" name="mobile" value="<?= $data['mobile'] ?>" required>
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" value="<?= $data['location'] ?>">
        </div>

        <div class="form-group">
            <label>Industry</label>
            <input type="text" name="industry" value="<?= $data['industry'] ?>">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"><?= $data['description'] ?></textarea>
        </div>

        <div class="btn-group">
            <button type="submit" name="update" class="save-btn">Save Changes</button>
            <a href="employer_profile.php" class="cancel-btn">Cancel</a>
        </div>
    </form>

</div>
</div>

</body>
</html>
