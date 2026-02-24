<?php
require_once 'session.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $username = trim(htmlspecialchars($_POST['username']));
    $password = trim(htmlspecialchars($_POST['password']));

    // Check if the username or password is empty
    if (empty($username) || empty($password)) {
        echo "Username and password cannot be empty.";
    } else {
        // File to store user credentials
        $file = 'users.txt';

        // Check if the username already exists
        $users = file($file, FILE_IGNORE_NEW_LINES);
        foreach ($users as $user) {
            list($storedUsername, $storedPasswordHash) = explode(",", $user);
            if ($username === $storedUsername) {
                echo "Username already exists. Please choose a different username.";
                exit();
            }
        }

        // Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Save the credentials to the file
        $userData = $username . "," . $hashedPassword . "\n";
        file_put_contents($file, $userData, FILE_APPEND);

        echo "Registration successful! <a href='login.php'>Click here to login</a>";
    }
}
?>

<form action="register.php" method="post">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>
    <br><br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    <br><br>
    <button type="submit">Register</button>
</form>