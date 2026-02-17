<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* SORT */
$sort = $_GET['sort'] ?? 'latest';
$orderBy = "applications_db.applied_at DESC";

if($sort == 'oldest'){
    $orderBy = "applications_db.applied_at ASC";
}elseif($sort == 'status'){
    $orderBy = "applications_db.status ASC";
}

/* TOTAL COUNT */
$countQ = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM applications_db WHERE user_id='$user_id'"
);
$totalApplied = mysqli_fetch_assoc($countQ)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Applications - IT Job Hunt</title>

<link rel="stylesheet" href="home.css">

<style>
body{
    background:#f6f7f9;
    font-family:Arial;
    margin:0;
}

/* HEADER */
.app-header{
    width:85%;
    margin:60px auto 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.app-header h2{
    color:#ff6600;
    margin:0;
}
.total-box{
    background:#ff6600;
    color:#fff;
    padding:10px 22px;
    border-radius:25px;
    font-weight:bold;
}

/* SORT */
.sort-box{
    width:85%;
    margin:0 auto 25px;
    text-align:right;
}
.sort-box select{
    padding:8px 14px;
    border-radius:20px;
    border:1px solid #ccc;
}

/* LIST */
.app-list{
    width:85%;
    margin:0 auto 60px;
}

/* CARD */
.app-card{
    background:#fff;
    border-radius:16px;
    padding:22px 26px;
    margin-bottom:18px;
    box-shadow:0 8px 22px rgba(0,0,0,0.08);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* LEFT */
.app-left h3{
    margin:0;
    color:#ff6600;
}
.company{
    font-weight:bold;
    color:#444;
    margin:4px 0;
}
.date{
    font-size:14px;
    color:#777;
}

/* STATUS */
.status{
    padding:6px 16px;
    border-radius:18px;
    font-size:13px;
    font-weight:bold;
}
.status.Pending{
    background:#fff3cd;
    color:#ff9800;
}
.status.Selected{
    background:#d4edda;
    color:green;
}
.status.Rejected{
    background:#f8d7da;
    color:red;
}

/* EMPTY */
.empty{
    width:85%;
    margin:60px auto;
    background:#fff;
    padding:40px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 8px 22px rgba(0,0,0,0.08);
}

/* BOTTOM */
.bottom-actions{
    width:85%;
    margin:40px auto 80px;
    text-align:center;
}
.bottom-actions a{
    display:inline-block;
    margin:0 10px;
    padding:12px 26px;
    border-radius:25px;
    text-decoration:none;
    font-weight:bold;
}
.home-btn{
    background:#ff6600;
    color:#fff;
}
.jobs-btn{
    border:2px solid #ff6600;
    color:#ff6600;
}
.jobs-btn:hover{
    background:#ff6600;
    color:#fff;
}

/* MOBILE */
@media(max-width:768px){
    .app-card{
        flex-direction:column;
        align-items:flex-start;
        gap:12px;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="app-header">
    <h2>My Applications</h2>
    <div class="total-box">Total Applied: <?= $totalApplied ?></div>
</div>

<!-- SORT -->
<div class="sort-box">
<form method="GET">
    <select name="sort" onchange="this.form.submit()">
        <option value="latest" <?= $sort=='latest'?'selected':'' ?>>Latest</option>
        <option value="oldest" <?= $sort=='oldest'?'selected':'' ?>>Oldest</option>
        <option value="status" <?= $sort=='status'?'selected':'' ?>>Status</option>
    </select>
</form>
</div>

<?php
$sql = "SELECT applications_db.*, job_db.job_title, job_db.company_name
        FROM applications_db
        JOIN job_db ON applications_db.job_id = job_db.id
        WHERE applications_db.user_id='$user_id'
        ORDER BY $orderBy";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){
?>
<div class="app-list">
<?php while($row = mysqli_fetch_assoc($result)){ ?>
    <div class="app-card">
        <div class="app-left">
            <h3>
    <a href="job_details.php?id=<?= $row['job_id']; ?>" 
       style="color:#ff6600; text-decoration:none;">
        <?= $row['job_title']; ?>
    </a>
</h3>

            <div class="company"><?= $row['company_name']; ?></div>
            <div class="date">
                Applied on: <?= date("d M Y", strtotime($row['applied_at'])); ?>
            </div>
        </div>

        <div class="status <?= $row['status']; ?>">
            <?= $row['status']; ?>
        </div>
    </div>
<?php } ?>
</div>

<?php } else { ?>
<div class="empty">
    <h3>No Applications Found</h3>
    <p>You haven’t applied for any jobs yet.</p>
</div>
<?php } ?>

<!-- BOTTOM -->
<div class="bottom-actions">
    <a href="home.php" class="home-btn">🏠 Home</a>
    <a href="jobs.php" class="jobs-btn">⬅ Jobs</a>
</div>

</body>
</html>
