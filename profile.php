<?php
include('config/class_model.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "User not logged in.";
    exit;
}

$conn = new class_model();
$user = $conn->user_account($_SESSION['user_id']);

// Convert user_type number to label
$userType = "";
if ($user['user_type'] == 1) {
    $userType = "Administrator";
} elseif ($user['user_type'] == 2) {
    $userType = "Faculty";
} elseif ($user['user_type'] == 3) {
    $userType = "Staff";
} else {
    $userType = "Unknown";
}
?>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">My Profile</h4>
        </div>

        <div class="card-body">

            <div class="text-center mb-3">
                <div id="profileImage" 
                     style="width:70px; height:70px; border-radius:50%; background:#1b334a;
                            color:#fff; font-size:26px; font-weight:bold; line-height:70px; margin:auto;">
                </div>
            </div>

            <p><strong>Name:</strong> <?= ucfirst($user['complete_name']); ?></p>

            <p><strong>User Type:</strong> <?= $userType; ?></p>

            <p><strong>Username:</strong> <?= $user['username']; ?></p>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    let name = "<?= ucfirst($user['complete_name']); ?>";
    let initials = name.split(" ")
                       .map(n => n.charAt(0))
                       .join("")
                       .toUpperCase();

    document.getElementById("profileImage").innerText = initials;
});
</script>


