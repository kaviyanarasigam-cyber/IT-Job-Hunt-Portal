<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include "db.php";

/* TOTAL RESUME COUNT (EMPLOYER USE) */
$resQ = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_resume 
     FROM user_profile 
     WHERE resume IS NOT NULL"
);
$resData = mysqli_fetch_assoc($resQ);
$totalResume = $resData['total_resume'] ?? 0;

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home - IT JOB HUNT</title>
<link rel="stylesheet" href="home.css">

<style>
.nav-links a.active{
    background:#ff6600;
    color:#fff;
    padding:8px 16px;
    border-radius:20px;
}
.search-box button{
    padding:12px 26px;
    font-size:15px;
    border-radius:25px;
}
.dashboard{
    display:flex;
    gap:25px;
    flex-wrap:wrap;
    justify-content:center;
    margin:40px auto;
    width:85%;
}
.card{
    background:#fff;
    padding:25px;
    width:230px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
}
.card:hover{
    transform:translateY(-6px);
}
.card h3{
    color:#ff6600;
}
.btn{
    display:inline-block;
    margin-top:15px;
    background:#ff6600;
    color:#fff;
    padding:10px 22px;
    border-radius:22px;
    text-decoration:none;
}
.count{
    font-size:32px;
    font-weight:bold;
    color:#ff6600;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">
        <img src="images/logo.png">
        <span>IT Job Hunt</span>
    </div>

    <ul class="nav-links">
        <li><a href="home.php" class="<?= $current_page=='home.php'?'active':'' ?>">Home</a></li>
        <li><a href="about.php" class="<?= $current_page=='about.php'?'active':'' ?>">About</a></li>
        <li><a href="jobs.php" class="<?= $current_page=='jobs.php'?'active':'' ?>">All Jobs</a></li>
        <li><a href="contact.php" class="<?= $current_page=='contact.php'?'active':'' ?>">Contact</a></li>

       
        <li><a href="profile.php" class="<?= $current_page=='profile.php'?'active':'' ?>">Profile</a></li>
    </ul>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Find Your Next Job</h1>
    <form action="search.php" method="GET" class="search-box">
        <input type="text" name="keyword" placeholder="Keyword, company">
        <input type="text" name="location" placeholder="Location">
        <button type="submit">Search Job</button>
    </form>
</div>

<!-- DASHBOARD CARDS -->
<div class="dashboard">

<?php if($_SESSION['role'] != 'employer'){ ?>

    <!-- JOB SEEKER -->
    <div class="card">
        <h3>Upload Resume</h3>
        <p>Upload once & apply easily</p>
        <a href="upload_resume.php" class="btn">Upload</a>
    </div>

    <div class="card">
        <h3>View Jobs</h3>
        <p>Explore latest jobs</p>
        <a href="jobs.php" class="btn">Browse</a>
    </div>

    <div class="card">
        <h3>My Applications</h3>
        <p>Track your applied jobs</p>
        <a href="my_applications.php" class="btn">View</a>
    </div>

    <div class="card">
        <h3>Internships</h3>
        <p>Explore internship opportunities</p>
        <a href="internships.php" class="btn">View</a>
    </div>

<?php } else { ?>

    <!-- EMPLOYER -->
    <div class="card">
        <h3>Post New Job</h3>
        <p>Employer job posting</p>
        <a href="post_job.php" class="btn">Post Job</a>
    </div>

    <div class="card">
        <h3>Total Resumes</h3>
        <div class="count"><?= $totalResume ?></div>
        <p>Resumes uploaded in Job Hunt</p>
    </div>

    <div class="card">
        <h3>Manage Jobs</h3>
        <p>View & control your jobs</p>
        <a href="manage_jobs.php" class="btn">View</a>
    </div>

<?php } ?>

</div>

</body>
</html>
