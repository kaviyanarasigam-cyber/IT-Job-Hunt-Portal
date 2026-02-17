<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Register - IT JOB HUNT</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- toggle checkbox -->
    <input type="checkbox" id="toggle">

    <!-- LOGIN FORM -->
    <div class="form login">
        <form action="login.php" method="POST">
            <h2>Login</h2>

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="login">Login</button>

            <p>
                New user?
                <label for="toggle">Create account</label>
            </p>
        </form>
    </div>

    <!-- REGISTER FORM -->
    <div class="form register">
        <form action="register.php" method="POST">
            <h2>Register</h2>

            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <select name="role" required>
    <option value="">Select Role</option>
    <option value="Employer">Employer</option>
    <option value="Job Seeker">Job Seeker</option>
</select>
            <button type="submit" name="register">Register</button>

            <p>
                Already have account?
                <label for="toggle">Login</label>
            </p>
        </form>
    </div>

    <!-- OVERLAY -->
    <div class="overlay">
        <h1>Welcome 👋</h1>
        <p>IT JOB HUNT</p>
    </div>

</div>
    <script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("toggle").checked = false;
});
</script>

</body>
</html>
