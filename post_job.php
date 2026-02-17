<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer'){
    header("Location: home.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['post_job'])){

    $job_title        = mysqli_real_escape_string($conn,$_POST['job_title']);
    $company_name     = mysqli_real_escape_string($conn,$_POST['company_name']);
    $location         = mysqli_real_escape_string($conn,$_POST['location']);
    $salary           = mysqli_real_escape_string($conn,$_POST['salary']);
    $job_type         = mysqli_real_escape_string($conn,$_POST['job_type']);
    $employment_type  = mysqli_real_escape_string($conn,$_POST['employment_type']);
    $description      = mysqli_real_escape_string($conn,$_POST['description']);
    $apply_link       = mysqli_real_escape_string($conn,$_POST['apply_link']);

    $query = "INSERT INTO job_db
        (user_id, job_title, company_name, location, salary, job_type, employment_type, description, apply_link)
        VALUES
        ('$user_id','$job_title','$company_name','$location','$salary','$job_type','$employment_type','$description','$apply_link')";

    if(mysqli_query($conn,$query)){
        echo "<script>
            alert('Job / Internship Posted Successfully');
            window.location.href='manage_jobs.php';
        </script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Post Job / Internship</title>

<style>
body{
    background:#f4f4f4;
    font-family:Arial, sans-serif;
}

/* 🔥 PAGE TOP BUTTONS */
.page-actions{
    position:relative;
    height:60px;
    margin-top:20px;
}

.page-actions a{
    position:absolute;
    top:0;
    background:#ff6600;
    color:#fff;
    padding:8px 18px;
    border-radius:20px;
    text-decoration:none;
    font-size:13px;
}

/* LEFT */
.page-actions .back{
    left:40px;   /* 🔥 screen edge-ku illa */
}

/* RIGHT */
.page-actions .home{
    right:40px;  /* 🔥 screen edge-ku illa */
}

/* 🔥 CARD WRAPPER */
.wrapper{
    width:460px;
    margin:-20px auto;   
}

.form-box{
    background:#fff;
    padding:22px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:18px;
    color:#ff6600;
}

input, select, textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

textarea{
    resize:none;
    height:120px;
}

/* POST BUTTON */
button{
    width:100%;
    padding:12px;
    background:#ff6600;
    border:none;
    color:#fff;
    font-size:16px;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#e65c00;
}
</style>
</head>

<body>

<!-- 🔥 TOP CORNER BUTTONS (VELIYA) -->
<div class="page-actions">
    <a href="manage_jobs.php" class="back">← Back</a>
    <a href="home.php" class="home">🏠 Back to Home</a>
</div>

<!-- 🔥 CENTER CARD -->
<div class="wrapper">
    <div class="form-box">

        <h2>Post Job / Internship</h2>

        <form method="post">

            <input type="text" name="job_title" placeholder="Job Title" required>

            <input type="text" name="company_name" placeholder="Company Name" required>

            <input type="text" name="location" placeholder="Location (Eg: Chennai)" required>

            <input type="text" name="salary" placeholder="Salary (Eg: ₹20,000 – ₹30,000)" required>

            <select name="job_type" required>
                <option value="">Select Job Category</option>
                <option value="Job">Job</option>
                <option value="Internship">Internship</option>
            </select>

            <select name="employment_type" required>
                <option value="">Employment Type</option>
                <option value="Full Time">Full Time</option>
                <option value="Part Time">Part Time</option>
            </select>

            <textarea name="description" placeholder="Job Description" required></textarea>

            <input type="url" name="apply_link"
                   placeholder="Apply Link (Eg: https://company.com/apply)"
                   required>

            <button type="submit" name="post_job">Post</button>

        </form>

    </div>
</div>

</body>
</html>
