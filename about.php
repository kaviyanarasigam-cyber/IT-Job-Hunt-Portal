<?php
session_start();
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About - IT Job Hunt</title>

<!-- COMMON CSS -->
<link rel="stylesheet" href="home.css">

<style>
/* ===== ABOUT PAGE ===== */

.about-wrapper{
    width:80%;
    margin:60px auto;
}

/* TOP SECTION */
.about-top{
    display:flex;
    gap:40px;
    align-items:center;
    background:#fff;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.about-img img{
    width:350px;
    border-radius:15px;
}

.about-content h1{
    color:#ff6600;
    margin-bottom:15px;
}

.about-content p{
    font-size:16px;
    line-height:1.7;
    color:#444;
}

/* MISSION */
.mission-section{
    margin-top:50px;
    text-align:center;
}

.mission-section h2{
    color:#ff6600;
    margin-bottom:15px;
}

.mission-section p{
    width:70%;
    margin:auto;
    font-size:16px;
    color:#555;
    line-height:1.7;
}

/* FEATURES */
.features{
    margin-top:50px;
    display:flex;
    gap:30px;
}

.feature-box{
    flex:1;
    background:#fff;
    padding:30px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.feature-box h3{
    color:#ff6600;
    margin-bottom:10px;
}

.feature-box p{
    color:#555;
    font-size:15px;
}

/* WHY CHOOSE US */
.choose-us{
    margin-top:60px;
    background:#fff;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.choose-us h2{
    color:#ff6600;
    margin-bottom:20px;
}

.choose-us ul{
    list-style:none;
}

.choose-us ul li{
    margin-bottom:12px;
    font-size:16px;
    color:#444;
}

/* EXTRA CONTENT */
.extra-section{
    margin-top:60px;
    background:#fff;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.extra-section h2{
    color:#ff6600;
    margin-bottom:15px;
}

.extra-section p{
    font-size:16px;
    color:#444;
    line-height:1.8;
    margin-bottom:12px;
}

/* STATS */
.stats{
    display:flex;
    gap:30px;
    margin-top:25px;
    text-align:center;
}

.stat-box{
    flex:1;
    background:#fafafa;
    padding:25px;
    border-radius:12px;
}

.stat-box h3{
    color:#ff6600;
    font-size:28px;
    margin-bottom:5px;
}

.stat-box span{
    color:#555;
    font-size:15px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
 <div class="logo">
        <img src="images/logo.png" alt="IT Job Hunt Logo">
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

<!-- ABOUT CONTENT -->
<div class="about-wrapper">

    <!-- TOP -->
    <div class="about-top">
        <div class="about-img">
    <img src="images/about.jpg" alt="About IT Job Hunt">
</div>


        <div class="about-content">
            <h1>About IT Job Hunt</h1>
            <p>
                IT Job Hunt is an online job portal designed to connect job seekers
                with the best opportunities in the IT industry. Our platform helps
                freshers and experienced professionals find suitable jobs easily,
                while employers can hire talented candidates efficiently.
            </p>
        </div>
    </div>

    <!-- MISSION -->
    <div class="mission-section">
        <h2>Our Mission</h2>
        <p>
            Our mission is to simplify the hiring process by providing a user-friendly
            platform where job seekers can explore opportunities and employers can
            discover the right talent with ease.
        </p>
    </div>

    <!-- FEATURES -->
    <div class="features">
        <div class="feature-box">
            <h3>For Job Seekers</h3>
            <p>Apply for jobs easily, upload resumes, and track applications.</p>
        </div>

        <div class="feature-box">
            <h3>For Employers</h3>
            <p>Post jobs, view resumes, and connect with skilled professionals.</p>
        </div>

        <div class="feature-box">
            <h3>Secure Platform</h3>
            <p>Your data is safe with us using secure authentication systems.</p>
        </div>
    </div>

    <!-- WHY CHOOSE US -->
    <div class="choose-us">
        <h2>Why Choose IT Job Hunt?</h2>
        <ul>
            <li>✔ Simple and user-friendly interface</li>
            <li>✔ Jobs for freshers and experienced candidates</li>
            <li>✔ Easy resume upload & tracking</li>
            <li>✔ Trusted employer verification</li>
            <li>✔ Free access for job seekers</li>
        </ul>
    </div>

    <!-- EXTRA ABOUT -->
    <div class="extra-section">
        <h2>About Our Job Portal</h2>
        <p>
            IT Job Hunt acts as a bridge between talented candidates and trusted
            companies. We ensure that job listings are genuine and relevant to
            the IT sector, making the job search process faster and easier.
        </p>
        <p>
            Our portal is suitable for students, fresh graduates, and working
            professionals looking to grow their careers.
        </p>
    </div>

    <!-- HOW IT WORKS -->
    <div class="extra-section">
        <h2>How It Works</h2>
        <p>✔ Register and create your profile</p>
        <p>✔ Search jobs based on skills</p>
        <p>✔ Apply and upload resume</p>
        <p>✔ Employers contact shortlisted candidates</p>
    </div>

   <!-- PLATFORM FEATURES -->
<div class="extra-section">
    <h2>Platform Highlights</h2>

    <p>✔ Secure user authentication and role-based access</p>
    <p>✔ Employers can post and manage job listings easily</p>
    <p>✔ Job seekers can search and apply for jobs</p>
    <p>✔ Resume upload and profile management</p>
    <p>✔ Simple and user-friendly interface</p>
    <p>✔ Suitable for freshers and experienced professionals</p>
</div>

    <!-- VISION -->
    <div class="extra-section">
        <h2>Our Vision</h2>
        <p>
            Our vision is to become a leading IT job portal by providing reliable
            job opportunities, improving hiring efficiency, and supporting career
            growth for everyone.
        </p>
    </div>

</div>

</body>
</html>
