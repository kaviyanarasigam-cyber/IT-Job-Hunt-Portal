<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM job_db ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Jobs</title>
<style>
.job-box{
  background:#fff;
  padding:20px;
  margin:15px auto;
  width:70%;
  border-radius:10px;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
.apply-btn{
  background:orange;
  color:white;
  padding:8px 15px;
  text-decoration:none;
  border-radius:5px;
}
</style>
</head>
<body>

<h2 align="center">Available Jobs</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
  <div class="job-box">
    <h3><?= $row['title']; ?></h3>
    <p><b>Company:</b> <?= $row['company']; ?></p>
    <p><b>Location:</b> <?= $row['location']; ?></p>
    <p><?= $row['description']; ?></p>

    <a class="apply-btn" href="apply.php?job_id=<?= $row['id']; ?>">Apply</a>
  </div>
<?php } ?>

</body>
</html>
