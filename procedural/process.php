<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($fullname) || empty($email) || empty($username) || empty($password) || empty($confirm)) {
        echo "Please fill out all the fields.";
        exit;
    }

    if ($password !== $confirm) {
        echo "Passwords do not match.";
        exit;
    }

    $user = [
        "fullname" => $fullname,
        "email" => $email, 
        "username" =>  $username,
        "password" => $password
    ];

    $file = "users.json";
    if (file_exists($file)) {
        $json = file_get_contents($file);
        $users = json_decode($json, true); 
    } else {
        $users = []; 
    }

    $users[] = $user;

    $jsonData = json_encode($users, JSON_PRETTY_PRINT);

    file_put_contents($file, $jsonData); 

    header("Location: index.php?success=1"); 
    exit; 
}

?>