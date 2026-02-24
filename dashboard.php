<?php
require_once 'session.php';

// ensure authenticated
requireLogin();

// fetch display name
$username = currentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="design.css">
</head>
<body>
    <header>
        <h1>Welcome to Your Dashboard</h1>
    </header>
    <div class="container">
        <h1>Hello, <?php echo $username; ?>!</h1>
        <p>Welcome to your dashboard. Here you can manage your account and access other features.</p>

        <ul>
            <li><a href="register.php">Register a New Account</a></li>
            <li><a href="cookie.php">View Cookie Details</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</body>
</html>