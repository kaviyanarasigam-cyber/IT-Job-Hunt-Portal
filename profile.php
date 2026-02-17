<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] == 'employer'){
    header("Location: employer_profile.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
$user_id = $_SESSION['user_id'];


/* FETCH PROFILE DATA */
$profile = mysqli_query($conn,"SELECT * FROM user_profile WHERE user_id='$user_id'");
$data = mysqli_fetch_assoc($profile);

/* PROFILE COMPLETION */
$fields = ['name','email','mobile','skills','experience','education','city','state','resume','photo'];
$filled = 0;
foreach($fields as $f){
    if(!empty($data[$f])) $filled++;
}
$percent = round(($filled / count($fields)) * 100);

/* SKILLS */
$skills = !empty($data['skills']) ? explode(',', $data['skills']) : [];
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8">
<title>My Profile - IT Job Hunt</title>

<link rel="stylesheet" href="home.css">

<style>
.profile-page{
    width:80%;
    margin:50px auto;
}

.profile-card{
    background:#fff;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* HEADER */
.profile-header{
    display:flex;
    align-items:center;
    gap:20px;
    padding-bottom:20px;
    border-bottom:1px solid #eee;
}

.profile-header img{
    width:90px;
    height:90px;
    border-radius:50%;
    border:3px solid #ff6600;
    object-fit:cover;
}

.profile-header h2{
    margin:0;
}

.profile-header p{
    margin:4px 0 0;
    color:#777;
}

.edit-btn{
    margin-left:auto;
    background:#ff6600;
    color:#fff;
    padding:10px 22px;
    border-radius:25px;
    text-decoration:none;
}

/* PROGRESS */
.progress-box{
    margin:25px 0;
}

.progress{
    background:#eee;
    height:10px;
    border-radius:10px;
    overflow:hidden;
    margin-top:8px;
}

.progress-bar{
    height:100%;
    background:#ff6600;
    width:<?= $percent ?>%;
}

/* SECTIONS */
.section{
    margin-top:30px;
}

.section h3{
    color:#ff6600;
    margin-bottom:15px;
    border-left:4px solid #ff6600;
    padding-left:10px;
}

.profile-row{
    display:flex;
    padding:10px 0;
    border-bottom:1px dashed #eee;
}

.profile-row span{
    width:160px;
    font-weight:600;
}

.profile-row p{
    margin:0;
    color:#555;
}

/* SKILLS */
.skills{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.skill{
    background:#fff3e6;
    color:#ff6600;
    padding:6px 14px;
    border-radius:20px;
    font-size:14px;
    font-weight:600;
}

/* RESUME */
.resume-ok{
    color:green;
    font-weight:bold;
}

.resume-miss{
    color:red;
    font-weight:bold;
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

<!-- PROFILE -->
<div class="profile-page">
<div class="profile-card">

    <div class="profile-header">
        <img src="images/<?= !empty($data['photo']) ? $data['photo'] : 'user.png' ?>">
        <div>
            <h2><?= $data['name'] ?? 'Your Name' ?></h2>
            <p>Job Seeker</p>
        </div>
        <a href="edit_profile.php" class="edit-btn">Edit Profile</a>
    </div>

    <!-- PROFILE COMPLETION -->
    <div class="progress-box">
        <strong>Profile Completion: <?= $percent ?>%</strong>
        <div class="progress">
            <div class="progress-bar"></div>
        </div>
    </div>

    <!-- PERSONAL -->
    <div class="section">
        <h3>Personal Information</h3>
        <div class="profile-row"><span>Email</span><p><?= $data['email'] ?? '-' ?></p></div>
        <div class="profile-row"><span>Mobile</span><p><?= $data['mobile'] ?? '-' ?></p></div>
        <div class="profile-row"><span>City</span><p><?= $data['city'] ?? '-' ?></p></div>
        <div class="profile-row"><span>State</span><p><?= $data['state'] ?? '-' ?></p></div>
    </div>

    <!-- PROFESSIONAL -->
    <div class="section">
        <h3>Professional Details</h3>

        <div class="profile-row">
            <span>Skills</span>
            <div class="skills">
                <?php if($skills): foreach($skills as $s): ?>
                    <div class="skill"><?= trim($s) ?></div>
                <?php endforeach; else: ?>
                    <p>-</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="profile-row"><span>Experience</span><p><?= $data['experience'] ?? '-' ?></p></div>
        <div class="profile-row"><span>Education</span><p><?= $data['education'] ?? '-' ?></p></div>
    </div>
 <!-- RESUME -->
    <div class="section">
        <h3>Resume</h3>
        <?php if(!empty($data['resume'])): ?>
            <p class="resume-ok">✔ Resume Uploaded</p>
        <?php else: ?>
            <p class="resume-miss">✖ Resume Not Uploaded</p>
        <?php endif; ?>
    </div>
<?php if(!empty($data['resume'])): ?>
    <a href="resumes/<?= $data['resume'] ?>" 
       download 
       style="
       display:inline-block;
       margin-top:10px;
       background:#ff6600;
       color:white;
       padding:8px 18px;
       border-radius:20px;
       text-decoration:none;
       ">
       ⬇ Download Resume
    </a>
<?php else: ?>
    <p>Resume not uploaded</p>
<?php endif; ?>
</div>
</div>

</body>
</html>
