<!DOCTYPE html>
<html>
<head>
    <title>User Registration (OOP PHP)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>User Registration</h1>

<form method="POST" action="process.php">
    
    <label for="fullname">Full Name</label><br>
    <input type="text" name="fullname" id="fullname" placeholder="Juan Dela Cruz"><br>

    <label for="email">Email</label><br>
    <input type="email" name="email" id="email" placeholder="juan.dela.cruz@gmail.com"><br>

    <label for="username">Username</label><br>
    <input type="text" name="username" id="username"><br>

    <label for="password">Password</label><br>
    <input type="password" name="password" id="password"><br>

    <label for="confirm">Confirm Password</label><br>
    <input type="password" name="confirm_password" id="confirm"><br>

    <button type="submit">Register</button>

</form>

<br><br>

<?php if (isset($_GET['success'])) { ?>
    <h2 id="successMsg" style="color:green;">Registered Successfully!</h2>

    <script>
        setTimeout(function() {
            document.getElementById('successMsg').style.display = 'none';
        }, 3000);

        window.history.replaceState({}, document.title, "index.php");s
    </script>

<h1>Registered Users</h1>

    <?php
    require "User.php";
    $user = new User();
    $user->displayUsersTable();
}
?>
</body>
</html>