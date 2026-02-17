<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer'){
    header("Location: home.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: manage_jobs.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

/* FETCH JOB */
$result = mysqli_query($conn,
    "SELECT * FROM job_db WHERE id='$id' AND user_id='$user_id'"
);

if(mysqli_num_rows($result) != 1){
    header("Location: manage_jobs.php");
    exit;
}

$job = mysqli_fetch_assoc($result);

/* UPDATE JOB */
if(isset($_POST['update_job'])){
    $job_title       = $_POST['job_title'];
    $company_name    = $_POST['company_name'];
    $location        = $_POST['location'];
    $salary          = $_POST['salary'];
    $employment_type = $_POST['employment_type'];
    $description     = $_POST['description'];
    $apply_link      = $_POST['apply_link'];

    mysqli_query($conn,"
        UPDATE job_db SET
        job_title='$job_title',
        company_name='$company_name',
        location='$location',
        salary='$salary',
        employment_type='$employment_type',
        description='$description',
        apply_link='$apply_link'
        WHERE id='$id' AND user_id='$user_id'
    ");

    header("Location: manage_jobs.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Job - IT Job Hunt</title>
<link rel="stylesheet" href="home.css">

<style>
body{
    background:#f4f4f4;
    font-family:Arial;
}

/* BACK BUTTON – TOP LEFT */
.back-btn{
    position:fixed;
    top:120px;
    left:30px;
    background:#ff6600;
    color:#fff;
    padding:8px 18px;
    border-radius:20px;
    text-decoration:none;
    font-size:14px;
    z-index:1000;
}

/* CARD */
.form-box{
    width:480px;
    margin:120px auto;
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

h2{
    text-align:center;
    color:#ff6600;
    margin-bottom:20px;
}

input,select,textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

textarea{
    height:130px;
    resize:none;
}

button{
    width:100%;
    padding:12px;
    background:#ff6600;
    border:none;
    color:#fff;
    font-size:16px;
    border-radius:10px;
    cursor:pointer;
}

button:hover{
    background:#e65c00;
}
</style>
</head>

<body>

<?php include "navbar.php"; ?>

<!-- BACK -->
<a href="manage_jobs.php" class="back-btn">← Back</a>

<div class="form-box">
<h2>Edit Job</h2>

<form method="post">

<input type="text" name="job_title" value="<?= $job['job_title'] ?>" required>
<input type="text" name="company_name" value="<?= $job['company_name'] ?>" required>
<input type="text" name="location" value="<?= $job['location'] ?>" required>
<input type="text" name="salary" value="<?= $job['salary'] ?>" required>

<select name="employment_type" required>
    <option value="Full Time" <?= $job['employment_type']=='Full Time'?'selected':'' ?>>Full Time</option>
    <option value="Part Time" <?= $job['employment_type']=='Part Time'?'selected':'' ?>>Part Time</option>
</select>

<textarea name="description" required><?= $job['description'] ?></textarea>

<input type="url" name="apply_link" value="<?= $job['apply_link'] ?>" required>

<button type="submit" name="update_job">Update Job</button>

</form>
</div>

</body>
</html>
