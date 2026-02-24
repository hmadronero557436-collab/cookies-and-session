<?php
require_once 'session.php';

// log the user out and redirect
logoutUser();
header('Location: login.php');
exit();
