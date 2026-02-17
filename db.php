<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "job_hunt",
    3307
);

if (!$conn) {
    die("Database connection failed");
}
?>
