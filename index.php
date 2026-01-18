<?php
session_start();
require_once 'db_config.php';
$conn = get_db_connection();

// Mock User Session handle (Simulating the 'user' state in React)
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

// Global Variables
$theme = isset($_COOKIE['isdn-theme']) ? $_COOKIE['isdn-theme'] : 'light';
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// If not logged in, force login page regardless of routing
if (!$user) {
    include 'pages/login.php';
    exit();
}

require 'layout.php';
?>
