<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer'){
    header("Location: home.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM job_db WHERE user_id='$user_id' ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Jobs - IT Job Hunt</title>
<link rel="stylesheet" href="home.css">

<style>
.page{
    width:85%;
    margin:40px auto;
}

.card{
    background:#fff;
    padding:45px 50px;
    border-radius:30px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
}

/* TOP BAR */
.top-bar{
    display:flex;
    justify-content:flex-start; /* only back button */
    align-items:center;
    margin-bottom:25px;
}

.back-btn,
.post-btn{
    background:#ff6600;
    color:#fff;
    padding:10px 26px;
    border-radius:25px;
    text-decoration:none;
    font-size:14px;
}

/* TITLE */
.card h2{
    text-align:center;
    color:#ff6600;
    margin-bottom:30px;
}

/* JOB ITEM */
.job{
    padding:28px 0;
    border-bottom:1px solid #eee;
    text-align:center;
}

.job:last-child{
    border-bottom:none;
}

.job h3{
    color:#ff6600;
    margin-bottom:10px;
}

.job p{
    margin:6px 0;
    color:#555;
    font-size:14px;
}

/* ACTION BUTTONS */
.actions{
    margin-top:18px;
    display:flex;
    justify-content:center;
    gap:18px;
}

.actions a{
    padding:8px 24px;
    border-radius:22px;
    font-size:14px;
    text-decoration:none;
}

.edit{
    background:#ff6600;
    color:#fff;
}

.delete{
    background:#ddd;
    color:#333;
}

/* EMPTY */
.empty{
    text-align:center;
    color:#777;
    margin:40px 0;
}

/* BOTTOM POST BUTTON */
.bottom-post{
    text-align:center;
    margin-top:35px;
}
</style>
</head>

<body>

<?php include "navbar.php"; ?>

<div class="page">
<div class="card">

<!-- TOP ACTIONS -->
<div class="top-bar">
    <a href="home.php" class="back-btn">← Back</a>
</div>

<h2>Manage Jobs</h2>

<?php if(mysqli_num_rows($result) > 0){ ?>

    <?php while($job = mysqli_fetch_assoc($result)){ ?>
        <div class="job">
            <h3><?= $job['job_title'] ?></h3>

            <p><b>Company:</b> <?= $job['company_name'] ?></p>
            <p><b>Location:</b> <?= $job['location'] ?></p>
            <p><b>Salary:</b> <?= $job['salary'] ?></p>
            <p><b>Type:</b> <?= $job['employment_type'] ?></p>

            <div class="actions">
                <a href="edit_job.php?id=<?= $job['id'] ?>" class="edit">Edit</a>
                <a href="delete_job.php?id=<?= $job['id'] ?>"
                   class="delete"
                   onclick="return confirm('Delete this job?')">
                   Delete
                </a>
            </div>
        </div>
    <?php } ?>

<?php } else { ?>

    <div class="empty">
        <p>No jobs posted yet.</p>
    </div>

<?php } ?>

<!-- BOTTOM POST JOB (ONLY ONE NOW ✅) -->
<div class="bottom-post">
    <a href="post_job.php" class="post-btn">Post New Job</a>
</div>

</div>
</div>

</body>
</html>
