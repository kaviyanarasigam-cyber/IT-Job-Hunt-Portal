<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer'){
    header("Location: home.php");
    exit;
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn,"DELETE FROM job_db WHERE id='$id'");
}

header("Location: manage_jobs.php");
exit;
