<?php
include('class_model.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ❗ Remove session checking here so index.php does NOT redirect to login.php
// Keep session check only in dashboard pages.
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<link rel="stylesheet" href="config/vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="config/libs/css/style.css">
<link rel="stylesheet" href="config/vendor/fontawesome-free/css/all.min.css">

<title>FaceTrack+ | Face Recognition Based Attendance System</title>

<style>
    .navbar-brand {
        color: #208de6 !important;
        font-weight: bold;
        font-size: 40px;
    }
</style>
</head>

<body>
<div class="dashboard-main-wrapper">
    <div class="dashboard-header">
        <nav class="navbar navbar-expand-lg bg-white fixed-top">
            <a class="navbar-brand" href="index.php">
                UA | Face Recognition Based Attendance System
            </a>
        </nav>
    </div>
</div>

<script src="config/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
