<!DOCTYPE html>
<html>
<head>
    <title>User Registration (Procedural PHP)</title>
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

<?php
if (isset($_GET['success'])) { ?>

    <?php if (isset($_GET['success'])) { ?>

    <h2 id="successMsg" style='color:green;'>Registered Successfully!</h2>

    <script>
        setTimeout(function() {
            document.getElementById('successMsg').style.display = 'none';
        }, 3000);

        window.history.replaceState({}, document.title, "index.php");
    </script>

    <?php
    $file = "users.json";
    if (file_exists($file)) {
        $json  = file_get_contents($file);
        $users = json_decode($json, true);

        if (!empty($users)) { ?>
            <h1>Registered Users</h1>
            <table>
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Username</th>
                </tr>
                <?php foreach ($users as $user) { ?>
                    <tr>
                        <td><?php echo $user["fullname"]; ?></td>
                        <td><?php echo $user["email"]; ?></td>
                        <td><?php echo $user["username"]; ?></td>
                    </tr>
                <?php } ?>
            </table>
        <?php }
    } ?>
<?php }} ?>

</body>
</html>