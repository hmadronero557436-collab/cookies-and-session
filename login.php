<?php
require_once 'session.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $username = trim(htmlspecialchars($_POST['username']));
    $password = trim(htmlspecialchars($_POST['password']));

    // File to store user credentials
    $file = 'users.txt';

    // Read the users file
    $users = file($file, FILE_IGNORE_NEW_LINES);

    $isValidUser = false;

    foreach ($users as $user) {
        list($storedUsername, $storedPasswordHash) = explode(",", $user);

        // Check if the username exists and the password matches (what happen vella why you cry again)
        if ($username === $storedUsername && password_verify($password, $storedPasswordHash)) {
            $isValidUser = true;
            break;
        }
    }

    if ($isValidUser) {
        // Log the user in via session
        loginUser($username);
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid username or password.";
    }
}
?>

<form action="login.php" method="post">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>
    <br><br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    <br><br>
    <button type="submit">Login</button>
</form>