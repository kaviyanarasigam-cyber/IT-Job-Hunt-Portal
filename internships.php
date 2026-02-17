<?php
include "db.php";

$result = mysqli_query(
    $conn,
    "SELECT * FROM job_db WHERE job_type='Internship' ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Internships - IT Job Hunt</title>

<link rel="stylesheet" href="home.css">

<style>
body{
    margin:0;
    background:#f6f7f9;
    font-family: Arial, sans-serif;
}

/* PAGE TITLE */
.page-title{
    text-align:center;
    margin:60px 0 5px;
    font-size:28px;
    color:#ff6600;
}
.page-sub{
    text-align:center;
    color:#666;
    margin-bottom:35px;
    font-size:15px;
}

/* BACK */
.back-home{
    text-align:center;
    margin-bottom:30px;
}
.back-home a{
    color:#ff6600;
    font-weight:bold;
    text-decoration:none;
    font-size:15px;
}
.back-home a:hover{
    text-decoration:underline;
}

/* GRID */
.internship-wrapper{
    width:85%;
    margin:0 auto 80px;
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:45px;
}

/* CARD */
.job-box{
    background:#fff;
    border-radius:18px;
    padding:26px;
    box-shadow:0 12px 28px rgba(0,0,0,0.08);
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    transition:0.3s;
}
.job-box:hover{
    transform:translateY(-5px);
}

/* TEXT */
.job-box h3{
    margin:0 0 6px;
    color:#ff6600;
    font-size:20px;
}
.company{
    font-size:14px;
    color:#555;
    margin-bottom:10px;
}

/* TAG */
.tag{
    display:inline-block;
    background:#fff3e6;
    color:#ff6600;
    padding:5px 12px;
    border-radius:18px;
    font-size:13px;
    margin-right:6px;
    margin-bottom:8px;
}

/* DESC */
.job-box p{
    font-size:14px;
    color:#444;
    line-height:1.8;
    margin-top:10px;
}

/* APPLY */
.apply-btn{
    margin-top:20px;
    background:#ff6600;
    color:#fff;
    padding:12px;
    border-radius:25px;
    text-decoration:none;
    font-weight:bold;
    text-align:center;
}

/* EMPTY */
.no-data{
    text-align:center;
    color:#777;
    font-size:16px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .internship-wrapper{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<h2 class="page-title">Available Internships</h2>
<p class="page-sub">🎓 Browse internship opportunities and apply easily</p>

<div class="back-home">
    <a href="home.php">← Back to Home</a>
</div>

<?php if(mysqli_num_rows($result) > 0){ ?>

<div class="internship-wrapper">

<?php while($row = mysqli_fetch_assoc($result)){ ?>
    <div class="job-box">

        <div>
            <h3><?= htmlspecialchars($row['job_title']); ?></h3>
            <div class="company"><?= htmlspecialchars($row['company_name']); ?></div>

            <span class="tag"><?= htmlspecialchars($row['location']); ?></span>
            <span class="tag"><?= htmlspecialchars($row['salary']); ?></span>

            <p><?= nl2br(htmlspecialchars($row['description'])); ?></p>
        </div>

        <?php if(!empty($row['apply_link'])){ ?>
            <a href="<?= $row['apply_link']; ?>" 
               target="_blank" 
               class="apply-btn">
                Apply Internship
            </a>
        <?php } else { ?>
            <span style="color:red;text-align:center;">
                Apply link not available
            </span>
        <?php } ?>

    </div>
<?php } ?>

</div>

<?php } else { ?>
    <p class="no-data">No internships found</p>
<?php } ?>

</body>
</html>
