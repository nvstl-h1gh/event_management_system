<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: app/Views/auth/login.php");
    exit;
}

header("Location: app/Views/dashboard/dashboard.php");
exit;