<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===== DEFAULT DATA ===== */
$data = [
    'company_name' => 'Your Company Name',
    'email' => '',
    'mobile' => '',
    'location' => '',
    'industry' => '',
    'description' => ''
];

/* ===== FETCH EMPLOYER DATA ===== */
$result = mysqli_query($conn,"SELECT * FROM employers WHERE user_id='$user_id'");
if($result && mysqli_num_rows($result) > 0){
    $data = mysqli_fetch_assoc($result);
}

/* ===== DYNAMIC COUNTS (SAFE) ===== */
$jobsPosted = 0;
$applicants = 0;
$activeJobs = 0;

/* Jobs Posted */
$q1 = mysqli_query($conn,"SELECT COUNT(*) AS total FROM jobs WHERE employer_id='$user_id'");
if($q1){
    $jobsPosted = mysqli_fetch_assoc($q1)['total'] ?? 0;
}

/* Active Jobs */
$q2 = mysqli_query($conn,"SELECT COUNT(*) AS total FROM jobs WHERE employer_id='$user_id' AND status='active'");
if($q2){
    $activeJobs = mysqli_fetch_assoc($q2)['total'] ?? 0;
}

/* Applicants */
$q3 = mysqli_query($conn,"
    SELECT COUNT(*) AS total 
    FROM applications 
    WHERE job_id IN (SELECT id FROM jobs WHERE employer_id='$user_id')
");
if($q3){
    $applicants = mysqli_fetch_assoc($q3)['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Employer Profile - IT Job Hunt</title>
<link rel="stylesheet" href="home.css">

<style>
body{background:#f6f7fb;}

.profile-page{
    width:80%;
    margin:50px auto;
}
.profile-card{
    background:#fff;
    padding:35px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,0.08);
}

/* HEADER */
.profile-header{
    display:flex;
    align-items:center;
    gap:25px;
    padding-bottom:25px;
    border-bottom:1px solid #eee;
}
.company-logo{
    width:95px;
    height:95px;
    border-radius:50%;
    background:linear-gradient(135deg,#ff7a18,#ffb347);
    color:#fff;
    font-size:38px;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
}
.badge{
    background:#ff7a18;
    color:#fff;
    font-size:12px;
    padding:4px 12px;
    border-radius:20px;
    margin-left:8px;
}
.edit-btn{
    margin-left:auto;
    background:#ff7a18;
    color:#fff;
    padding:10px 24px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
}

/* SECTION */
.section{
    margin-top:35px;
}
.section h3{
    color:#ff7a18;
    margin-bottom:18px;
    border-left:4px solid #ff7a18;
    padding-left:12px;
}

/* COMPANY INFO */
.profile-row{
    display:flex;
    padding:12px 0;
    border-bottom:1px dashed #eee;
}
.profile-row span{
    width:200px;
    font-weight:600;
}
.profile-row p{
    margin:0;
    color:#555;
}

/* ===== STATS BOX STYLE (AS YOU EXPECTED) ===== */
.stats-box{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-top:15px;
}
.stat-card{
    background:#fff3e6;
    padding:25px;
    border-radius:18px;
    text-align:center;
}
.stat-card h2{
    margin:0;
    font-size:32px;
    color:#ff7a18;
}
.stat-card p{
    margin-top:8px;
    color:#555;
    font-weight:500;
}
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

<div class="profile-page">
<div class="profile-card">

    <!-- HEADER -->
    <div class="profile-header">
        <div class="company-logo">
            <?= strtoupper(substr($data['company_name'] ?: 'C',0,1)) ?>
        </div>

        <div>
            <h2>
                <?= htmlspecialchars($data['company_name']) ?>
                <span class="badge">Employer</span>
            </h2>
            <p style="margin-top:6px;color:#777;">Professional Hiring Partner</p>
        </div>

        <a href="edit_employer_profile.php" class="edit-btn">Edit Profile</a>
    </div>
    <div class="section">
        <h3>Company Information</h3>

        <div class="profile-row"><span>📧 Email</span><p><?= $data['email'] ?: '-' ?></p></div>
        <div class="profile-row"><span>📞 Mobile</span><p><?= $data['mobile'] ?: '-' ?></p></div>
        <div class="profile-row"><span>📍Location</span><p><?= $data['location'] ?: '-' ?></p></div>
        <div class="profile-row"><span>🏢 Industry</span><p><?= $data['industry'] ?: '-' ?></p></div>
        <div class="profile-row">
            <span>📝 Description</span>
            <p><?= $data['description'] ?: 'We are actively hiring fresh graduates.' ?></p>
        </div>
    </div>
    <div class="section">
        <h3>Hiring Summary</h3>

        <div class="stats-box">
            <div class="stat-card">
                <h2><?= $jobsPosted ?></h2>
                <p>Jobs Posted</p>
            </div>
            <div class="stat-card">
                <h2><?= $applicants ?></h2>
                <p>Applicants</p>
            </div>
            <div class="stat-card">
                <h2><?= $activeJobs ?></h2>
                <p>Active Jobs</p>
            </div>
        </div>
    </div>

</div>
</div>

</body>
</html>
