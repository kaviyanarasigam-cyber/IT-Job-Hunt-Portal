<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT 
            applications_db.id,
            job_db.title,
            job_db.company,
            applications_db.resume,
            applications_db.applied_at
        FROM applications_db
        JOIN job_db ON applications_db.job_id = job_db.id
        WHERE applications_db.user_id = $user_id
        ORDER BY applications_db.applied_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Applications</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
        }
        table{
            width:80%;
            margin:40px auto;
            border-collapse:collapse;
            background:white;
        }
        th, td{
            padding:12px;
            border:1px solid #ddd;
            text-align:center;
        }
        th{
            background:#4a6cf7;
            color:white;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">📄 My Job Applications</h2>

<table>
<tr>
    <th>Job Title</th>
    <th>Company</th>
    <th>Resume</th>
    <th>Applied Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['company']; ?></td>
    <td>
        <a href="resumes/<?php echo $row['resume']; ?>" target="_blank">
            View Resume
        </a>
    </td>
    <td><?php echo $row['applied_at']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
