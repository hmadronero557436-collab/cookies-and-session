<?php
require_once 'session.php';

if (isUserLoggedIn()) {
    $username = currentUser();
    echo "Welcome, " . $username . "! You are logged in via session.";
    echo '<br><a href="logout.php">Logout</a>';
} else {
    echo "You are not logged in. Please try again <a href='login.php'>login</a>.";
}
?>