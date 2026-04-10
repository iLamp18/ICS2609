<?php

require "User.php";
$user = new User();

$user -> setUserData(
    $_POST['fullname'],
    $_POST['email'],
    $_POST['username'],
    $_POST['password'],
    $_POST['confirm_password']
);

if ($user->validateInput()) {
    echo "All fields are required.";
    exit;
}

if ($user->checkPasswordMatch()) {
    echo "Passwords do not match.";
    exit;
}

$user -> saveUser();

header("Location: index.php?success=1");
exit;

?>