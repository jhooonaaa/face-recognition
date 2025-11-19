<?php
include('class_model.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id']) || trim($_SESSION['user_id']) == ''){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$conn = new class_model();
$user = $conn->user_account($user_id);

$username = isset($user['username']) ? $user['username'] : '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="config/vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="config/libs/css/style.css">
<link rel="stylesheet" href="config/vendor/fontawesome-free/css/all.min.css">

<title>FaceTrack+ | Attendance System</title>

<style>
    .dashboard-header .navbar {
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        padding: 12px 20px;
    }

    .navbar-brand {
        color: #1b334a !important;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .profile-image {
        background-color: #1b334a;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        color: #fff;
        font-weight: 600;
        text-align: center;
        line-height: 42px;
        font-size: 16px;
        cursor: pointer;
    }

    .dropdown-menu {
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        padding-top: 10px;
    }

    .dropdown-avatar {
        font-size: 38px;
        width: 75px;
        height: 75px;
        line-height: 75px;
        border-radius: 50%;
        margin: 0 auto 10px auto;
        background: #1b334a;
        color: #fff;
        font-weight: bold;
    }

    .dropdown-user-name {
        font-size: 17px;
        font-weight: 600;
        margin-bottom: 0;
    }

    .dropdown-user-username {
        color: #888;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .dropdown-item i {
        margin-right: 10px;
        color: #1b334a;
    }

    .dashboard-main-wrapper {
    padding-top: 70px; /* height of your navbar + a little extra */
}
.dashboard-header .navbar {
    height: 60px; /* adjust if you want taller */
}

</style>
</head>

<body>
<div class="dashboard-main-wrapper">
    <div class="dashboard-header">
        <nav class="navbar navbar-expand-lg fixed-top">

            <a class="navbar-brand" href="dashboard.php">UA | Attendance System</a>

            <button class="navbar-toggler" type="button" data-toggle="collapse"
                data-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                <ul class="navbar-nav ml-auto">

                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown">
                            <div id="profileImage" class="profile-image"></div>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="text-center p-3">
                                <div id="dropdownAvatar" class="dropdown-avatar"></div>
                                <h5 class="dropdown-user-name"><?= ucfirst($user['complete_name']); ?></h5>
                                <?php if($username): ?>
                                    <p class="dropdown-user-username">@<?= $username; ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="config/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </li>

                </ul>

            </div>
        </nav>
    </div>
</div>

<script src="config/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let name = "<?= ucfirst($user['complete_name']); ?>";
    let initials = name.split(" ").map(n => n.charAt(0)).join("").toUpperCase();

    document.getElementById("profileImage").innerText = initials;
    document.getElementById("dropdownAvatar").innerText = initials;
});
</script>
</body>
</html>
