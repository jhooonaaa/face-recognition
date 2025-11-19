<?php
date_default_timezone_set('Asia/Manila');

$emp_id = $_POST['emp_id'];
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "frbeas";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$today = date('Y-m-d');
$yyyy = date('Y');
$mm = date('m');
$dd = date('d');

$sql = "SELECT * FROM time_record_v2 
        WHERE emp_id='$emp_id' AND yyyy='$yyyy' AND mm='$mm' AND dd='$dd'";
$result = $conn->query($sql);

$status = "time_in"; // default first button
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $hour = date('H');

    if ($hour < 12) {
        // Morning
        if ($row['in_am'] != '' && $row['out_am'] == '') $status = "time_out";
        elseif ($row['in_am'] != '' && $row['out_am'] != '') $status = "pm_wait";
    } else {
        // Afternoon
        if ($row['out_am'] != '' && $row['in_pm'] == '') $status = "time_in_pm";
        elseif ($row['in_pm'] != '' && $row['out_pm'] == '') $status = "time_out_pm";
        elseif ($row['in_pm'] != '' && $row['out_pm'] != '') $status = "done";
    }
}

echo json_encode(["status" => $status]);
$conn->close();
?>
