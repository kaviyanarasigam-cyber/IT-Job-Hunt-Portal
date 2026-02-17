<?php
session_start();
include "db.php";

/* GET FILTER VALUES */
$company         = $_GET['company'] ?? '';
$employment_type = $_GET['employment_type'] ?? '';
$location        = $_GET['location'] ?? '';

/* BASE QUERY */
$query = "SELECT * FROM job_db WHERE job_type='job'";

/* FILTER CONDITIONS */
if($company != ''){
    $query .= " AND LOWER(company_name) LIKE LOWER('%$company%')";
}
if($employment_type != ''){
    $query .= " AND employment_type LIKE '%$employment_type%'";
}
if($location != ''){
    $query .= " AND LOWER(location) LIKE LOWER('%$location%')";
}

$query .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query);

/* TOTAL JOB COUNT (AFTER FILTER) */
$totalJobs = mysqli_num_rows($result);

/* DROPDOWN DATA */
$jobTypes  = mysqli_query($conn,"SELECT DISTINCT employment_type FROM job_db WHERE job_type='job'");
$locations = mysqli_query($conn,"SELECT DISTINCT location FROM job_db WHERE job_type='job'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Available Jobs - IT Job Hunt</title>

<link rel="stylesheet" href="home.css">

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
html{ scroll-behavior:smooth; }

/* TOP */
.jobs-top{
    width:80%;
    margin:60px auto 30px;
    background:#fff;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}
.jobs-top h1{color:#ff6600;}
.jobs-top p{color:#555;}

.job-count{
    margin-top:12px;
    font-size:16px;
    color:#444;
}
.job-count span{
    color:#ff6600;
    font-weight:bold;
}

/* 🔥 FILTER – SINGLE LINE FIX */
.filter-box{
    width:90%;
    margin:25px auto;
    display:flex;
    gap:15px;
    justify-content:center;
    align-items:center;
    flex-wrap:nowrap;   /* 🔥 oreyy line */
}

.filter-box input{
    height:44px;
    width:200px;
    padding:0 15px;
    border-radius:10px;
    border:1px solid #ccc;
}

.select2-container{
    width:200px !important;
}

.filter-box button,
.clear-btn{
    height:44px;
    white-space:nowrap;
}

.filter-box button{
    background:#ff6600;
    color:#fff;
    border:none;
    padding:0 30px;
    border-radius:25px;
    font-weight:bold;
    cursor:pointer;
}

.clear-btn{
    padding:0 30px;
    border-radius:25px;
    background:#fff;
    color:#ff6600;
    border:2px solid #ff6600;
    text-decoration:none;
    font-weight:bold;
    display:flex;
    align-items:center;
}

/* JOB CARDS */
.jobs-wrapper{
    width:85%;
    margin:40px auto 80px;
}
.jobs-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:40px;
}
.job-card{
    background:#fff;
    border-radius:18px;
    padding:26px;
    box-shadow:0 12px 28px rgba(0,0,0,0.08);
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    transition:0.3s;
}
.job-card:hover{ transform:translateY(-5px); }
.job-title{ color:#ff6600;font-size:20px;font-weight:bold; }
.company{ margin:8px 0;color:#555; }
.tag{
    background:#fff3e6;
    color:#ff6600;
    padding:5px 12px;
    border-radius:18px;
    font-size:13px;
    margin-right:6px;
}
.job-desc{ margin:15px 0;color:#444;line-height:1.7; }
.apply-btn{
    background:#ff6600;
    color:#fff;
    padding:12px;
    border-radius:25px;
    text-decoration:none;
    text-align:center;
    font-weight:bold;
}
</style>
</head>

<body>

<?php include "navbar.php"; ?>

<div class="jobs-top">
    <h1>Available Jobs</h1>
    <p>🔍Browse latest job openings and apply easily</p>

    <div class="job-count">
        ☯️Total Jobs Available :
        <span><?= $totalJobs ?></span>
    </div>
</div>

<form method="GET" class="filter-box">
    <input type="text" name="company" placeholder="Search company..."
           value="<?= htmlspecialchars($company); ?>">

    <select name="employment_type" class="select-search">
        <option value="">All Job Types</option>
        <?php while($jt=mysqli_fetch_assoc($jobTypes)){ ?>
        <option value="<?= $jt['employment_type']; ?>"
        <?= ($employment_type==$jt['employment_type'])?'selected':''; ?>>
            <?= $jt['employment_type']; ?>
        </option>
        <?php } ?>
    </select>

    <select name="location" class="select-search">
        <option value="">All Locations</option>
        <?php while($loc=mysqli_fetch_assoc($locations)){ ?>
        <option value="<?= $loc['location']; ?>"
        <?= ($location==$loc['location'])?'selected':''; ?>>
            <?= $loc['location']; ?>
        </option>
        <?php } ?>
    </select>

    <button type="submit">Filter</button>
    <a href="jobs.php" class="clear-btn">Clear</a>
</form>

<div class="jobs-wrapper">
<div class="jobs-grid">

<?php
if($totalJobs>0){
while($row=mysqli_fetch_assoc($result)){ ?>
<div class="job-card">
    <div>
        <div class="job-title"><?= $row['job_title']; ?></div>
        <div class="company"><?= $row['company_name']; ?></div>
        <span class="tag"><?= $row['employment_type']; ?></span>
        <span class="tag"><?= $row['location']; ?></span>
        <div class="job-desc"><?= $row['description']; ?></div>
    </div>

    <a href="<?= $row['apply_link']; ?>" target="_blank" class="apply-btn">
        Apply Now
    </a>
</div>
<?php }} else { ?>
<p style="text-align:center;color:#777;">No jobs found</p>
<?php } ?>

</div>
</div>

<script>
$(document).ready(function(){
    $('.select-search').select2({
        minimumResultsForSearch: 0
    });
});
</script>

</body>
</html>
