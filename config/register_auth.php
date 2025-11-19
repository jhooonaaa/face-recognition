<?php
include 'connection2.php';

$name = $_POST['name'];
$username = $_POST['username'];
$password = $_POST['password'];
$user_type = $_POST['user_type'];
$status = 1; // active by default

// Check if username already exists
$check = $conn->prepare("SELECT * FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo 2; // username exists
    exit;
}

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (name, username, password, user_type, status, date_updated) VALUES (?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("sssii", $name, $username, $password, $user_type, $status);

if ($stmt->execute()) {
    echo 1; // success
} else {
    echo 0; // fail
}

$stmt->close();
$conn->close();
?>
