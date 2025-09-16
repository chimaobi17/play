<?php

session_start();
unset($_SESSION['ra_app_rental']);
$_SESSION['loginMsg'] = "you have been successfully logged out";
header("Location: login.php");
