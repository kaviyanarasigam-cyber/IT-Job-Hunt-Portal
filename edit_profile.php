<?php
session_start();
include "db.php";

/* LOGIN CHECK */
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* FETCH PROFILE */
$profile = mysqli_query($conn,"SELECT * FROM user_profile WHERE user_id='$user_id'");
$data = mysqli_fetch_assoc($profile);

/* SAVE PROFILE */
if(isset($_POST['save'])){

    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $mobile     = $_POST['mobile'];
    $skills     = $_POST['skills'];
    $experience = $_POST['experience'];
    $education  = $_POST['education'];
    $city       = $_POST['city'];
    $state      = $_POST['state'];

    /* PHOTO UPLOAD */
    if(!empty($_FILES['photo']['name'])){
        $photo = time().'_'.$_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "images/".$photo);
    }else{
        $photo = $data['photo'] ?? '';
    }

    /* RESUME UPLOAD */
    if(!empty($_FILES['resume']['name'])){
        $resume = time().'_'.$_FILES['resume']['name'];
        move_uploaded_file($_FILES['resume']['tmp_name'], "resumes/".$resume);
    }else{
        $resume = $data['resume'] ?? '';
    }

    /* UPDATE / INSERT */
    if($data){
        mysqli_query($conn,"UPDATE user_profile SET
            name='$name',
            email='$email',
            mobile='$mobile',
            skills='$skills',
            experience='$experience',
            education='$education',
            city='$city',
            state='$state',
            photo='$photo',
            resume='$resume'
            WHERE user_id='$user_id'
        ");
    }else{
        mysqli_query($conn,"INSERT INTO user_profile
        (user_id,name,email,mobile,skills,experience,education,city,state,photo,resume)
        VALUES
        ('$user_id','$name','$email','$mobile','$skills','$experience','$education','$city','$state','$photo','$resume')");
    }

    header("Location: profile.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>

<style>
body{
    background:#f4f6f8;
    font-family:Arial;
}

/* BACK BUTTON */
.back-btn{
    position:fixed;
    top:20px;
    left:20px;
    background:#ff6600;
    color:#fff;
    padding:8px 18px;
    border-radius:20px;
    text-decoration:none;
    font-weight:bold;
    z-index:9999;
}

.back-btn:hover{
    background:#e65c00;
}

/* CONTAINER */
.profile-container{
    width:450px;
    background:#fff;
    margin:60px auto;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

h2{
    text-align:center;
    color:#ff6600;
}

/* PHOTO */
.photo-box{
    text-align:center;
    margin-bottom:20px;
}

.photo-box img{
    width:110px;
    height:110px;
    border-radius:50%;
    border:3px solid #ff6600;
    object-fit:cover;
}

label{
    font-weight:bold;
    display:block;
    margin-top:12px;
}

input, select{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    width:100%;
    margin-top:25px;
    background:#ff6600;
    color:#fff;
    border:none;
    padding:12px;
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

<!-- BACK BUTTON -->
<a href="profile.php" class="back-btn">← Back</a>

<div class="profile-container">
<h2>Edit Profile</h2>

<form method="POST" enctype="multipart/form-data">

<div class="photo-box">
    <img src="images/<?= !empty($data['photo']) ? $data['photo'] : 'user.png' ?>">
</div>

<label>Profile Photo</label>
<input type="file" name="photo" accept="image/*">

<label>Full Name</label>
<input type="text" name="name" value="<?= $data['name'] ?? '' ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?= $data['email'] ?? '' ?>" required>

<label>Mobile</label>
<input type="text" name="mobile" value="<?= $data['mobile'] ?? '' ?>">

<label>Skills</label>
<input type="text" name="skills" value="<?= $data['skills'] ?? '' ?>">

<label>Experience</label>
<select name="experience">
    <option <?= ($data['experience'] ?? '')=='Fresher'?'selected':'' ?>>Fresher</option>
    <option <?= ($data['experience'] ?? '')=='1-2 Years'?'selected':'' ?>>1-2 Years</option>
    <option <?= ($data['experience'] ?? '')=='3+ Years'?'selected':'' ?>>3+ Years</option>
</select>

<label>Education</label>
<input type="text" name="education" value="<?= $data['education'] ?? '' ?>">

<label>City</label>
<input type="text" name="city" value="<?= $data['city'] ?? '' ?>">

<label>State</label>
<input type="text" name="state" value="<?= $data['state'] ?? '' ?>">

<label>Resume</label>
<input type="file" name="resume">

<button type="submit" name="save">Save Profile</button>

</form>
</div>

</body>
</html>
