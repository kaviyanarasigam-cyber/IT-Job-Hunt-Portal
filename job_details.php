<?php
session_start();
include "db.php";

if(!isset($_GET['id'])){
    header("Location: jobs.php");
    exit;
}

$job_id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "SELECT * FROM job_db WHERE id='$job_id'"
);

if(mysqli_num_rows($query)==0){
    echo "<h2 style='text-align:center;'>Job not found</h2>";
    exit;
}

$job = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $job['job_title']; ?> - Job Details</title>

<link rel="stylesheet" href="home.css">

<style>
.job-details{
    width:70%;
    margin:60px auto;
    background:#fff;
    padding:40px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}
.job-details h1{
    color:#ff6600;
}
.company{
    font-weight:bold;
    color:#444;
    margin-bottom:10px;
}
.tags span{
    display:inline-block;
    background:#fff3e6;
    color:#ff6600;
    padding:6px 14px;
    border-radius:18px;
    margin-right:6px;
    font-size:14px;
}
.desc{
    margin-top:20px;
    color:#444;
    line-height:1.8;
}
.back-btn{
    display:inline-block;
    margin-top:30px;
    padding:12px 26px;
    background:#ff6600;
    color:#fff;
    border-radius:25px;
    text-decoration:none;
    font-weight:bold;
}
</style>
</head>

<body>

<?php include "navbar.php"; ?>

<div class="job-details">
    <h1><?= $job['job_title']; ?></h1>
    <div class="company"><?= $job['company_name']; ?></div>

    <div class="tags">
        <span><?= $job['employment_type']; ?></span>
        <span><?= $job['location']; ?></span>
    </div>

    <div class="desc">
        <h3>Job Description</h3>
        <p><?= nl2br($job['description']); ?></p>
    </div>

    <a href="my_applications.php" class="back-btn">
        ⬅ Back to My Applications
    </a>
</div>

</body>
</html>
