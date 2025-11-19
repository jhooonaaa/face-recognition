<?php
include 'connection2.php';
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// Prevent SQL injection
$username = mysqli_real_escape_string($conn, $username);
$password = mysqli_real_escape_string($conn, $password);

// Check user
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password' AND status=1 LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row) {
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['login_name'] = $row['name'];
    $_SESSION['user_type'] = $row['user_type']; // 1=admin, 2=faculty, 3=staff

    // Redirect response based on role
    if ($row['user_type'] == 1) {
        echo 'admin';
    } elseif ($row['user_type'] == 2) {
        echo 'faculty';
    } elseif ($row['user_type'] == 3) {
        echo 'staff';
    }
} else {
    echo 0;
}
?>
