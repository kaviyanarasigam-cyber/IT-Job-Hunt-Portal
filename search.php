<?php
session_start();
include "db.php";

$keyword  = $_GET['keyword'] ?? '';
$location = $_GET['location'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Search Results - IT Job Hunt</title>

<link rel="stylesheet" href="home.css">

<style>
body{
    background:#f6f7f9;
    margin:0;
    font-family: Arial, sans-serif;
}

/* NAVBAR FIX */
.navbar{
    position:sticky;
    top:0;
    z-index:100;
}

/* TITLE */
.search-title{
    text-align:center;
    margin:30px 0 25px;
    color:#ff6600;
}

/* WRAPPER */
.search-wrapper{
    width:85%;
    margin:0 auto 60px;
}

/* JOB CARD */
.job-card{
    background:#fff;
    border-radius:18px;
    padding:22px;
    margin-bottom:30px;
    box-shadow:0 12px 28px rgba(0,0,0,0.08);
}

/* TITLE */
.job-title{
    color:#ff6600;
    font-size:22px;
    font-weight:bold;
    margin-bottom:4px;
}

.company{
    color:#555;
    margin-bottom:10px;
}

/* TAGS */
.tag{
    display:inline-block;
    background:#fff3e6;
    color:#ff6600;
    padding:6px 14px;
    border-radius:18px;
    font-size:13px;
    margin-right:8px;
    margin-bottom:10px;
}

/* DESCRIPTION – FULL */
.job-desc{
    margin-top:10px;
    font-size:14px;
    color:#444;
    line-height:1.7;
}

/* APPLY BUTTON */
.apply-btn{
    display:inline-block;
    background:#ff6600;
    color:#fff;
    padding:8px 20px;
    border-radius:20px;
    font-weight:bold;
    text-decoration:none;
    margin-top:15px;
}

/* BACK BUTTON – NAVBAR RIGHT */
.back-btn{
    background:#ff6600;
    color:#fff;
    padding:8px 18px;
    border-radius:20px;
    text-decoration:none;
    font-weight:bold;
    font-size:14px;
}

/* NO RESULT */
.no-result{
    text-align:center;
    color:red;
    font-size:18px;
    margin-top:40px;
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

    <a href="home.php" class="back-btn">← Back</a>
</div>

<h2 class="search-title">Search Results</h2>

<div class="search-wrapper">

<?php
$sql = "SELECT * FROM job_db WHERE 1";

if (!empty($keyword)) {
    $keyword = mysqli_real_escape_string($conn, $keyword);
    $sql .= " AND (
        job_title LIKE '%$keyword%' OR
        company_name LIKE '%$keyword%' OR
        description LIKE '%$keyword%'
    )";
}

if (!empty($location)) {
    $location = mysqli_real_escape_string($conn, $location);
    $sql .= " AND location LIKE '%$location%'";
}

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
    <div class="job-card">

        <div class="job-title"><?= htmlspecialchars($row['job_title']); ?></div>
        <div class="company"><?= htmlspecialchars($row['company_name']); ?></div>

        <span class="tag"><?= htmlspecialchars($row['employment_type']); ?></span>
        <span class="tag"><?= htmlspecialchars($row['location']); ?></span>

        <div class="job-desc">
            <?= nl2br(htmlspecialchars($row['description'])); ?>
        </div>

        <?php if(!empty($row['apply_link'])){ ?>
            <a href="<?= $row['apply_link']; ?>" target="_blank" class="apply-btn">
                Apply Now
            </a>
        <?php } ?>

    </div>
<?php
    }
} else {
    echo "<p class='no-result'>No jobs found ❌</p>";
}
?>

</div>

</body>
</html>
