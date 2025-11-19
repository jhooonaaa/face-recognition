<?php
date_default_timezone_set('Asia/Manila');

function time_in($emp_id, $image_data) {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "frbeas";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $today = date('Y-m-d');
    $sql = "SELECT * FROM time_record_v2 WHERE emp_id = '$emp_id' AND yyyy = YEAR('$today') AND mm = MONTH('$today') AND dd = DAY('$today')";
    $result = $conn->query($sql);

    // get current hour
    $hour = date('H');
    $year = date('Y');
    $month = date('m');
    $day = date('d');

    // define directory
    $baseDir = "time_record_img/";
    $empDir = $baseDir . $emp_id . "/";
    $yearDir = $empDir . $year . "/";
    $monthDir = $yearDir . $month . "/";
    $dayDir = $monthDir . $day . "/";
    if (!is_dir($dayDir)) {
        mkdir($dayDir, 0777, true);
    }

    // Determine if AM or PM
    $isMorning = ($hour < 12);

    if ($result->num_rows == 0) {
        // New record
        $filename = $isMorning ? $dayDir . "in_am.png" : $dayDir . "in_pm.png";
        $image_data = str_replace('data:image/png;base64,', '', $image_data);
        $image_data = str_replace(' ', '+', $image_data);
        $image_data = base64_decode($image_data);
        file_put_contents($filename, $image_data);

        if ($isMorning) {
            $sql_insert = "INSERT INTO time_record_v2 (emp_id, in_am, in_am_img, yyyy, mm, dd) VALUES (?,?,?,?,?,?)";
        } else {
            $sql_insert = "INSERT INTO time_record_v2 (emp_id, in_pm, in_pm_img, yyyy, mm, dd) VALUES (?,?,?,?,?,?)";
        }

        $stmt = $conn->prepare($sql_insert);
        $in_time = date('H:i:s');
        $stmt->bind_param("isssii", $emp_id, $in_time, $filename, $year, $month, $day);
        if ($stmt->execute()) {
            echo $isMorning ? "Timed in (AM)" : "Timed in (PM)";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();

    } else {
        // Existing record
        $row = $result->fetch_assoc();

        if ($isMorning) {
            $filename = $dayDir . "in_am.png";
            if ($row['in_am'] == '') {
                $image_data = str_replace('data:image/png;base64,', '', $image_data);
                $image_data = str_replace(' ', '+', $image_data);
                $image_data = base64_decode($image_data);
                file_put_contents($filename, $image_data);
                $sql_update = "UPDATE time_record_v2 SET in_am = TIME_FORMAT(NOW(), '%h:%i %p'), in_am_img = '$filename' WHERE emp_id = '$emp_id' AND yyyy = YEAR('$today') AND mm = MONTH('$today') AND dd = DAY('$today')";
                if ($conn->query($sql_update) === TRUE) {
                    echo "Timed in (AM)";
                } else {
                    echo "Error updating record: " . $conn->error;
                }
            } else {
                echo "You already Timed In (AM)!";
            }
        } else {
            $filename = $dayDir . "in_pm.png";
            if ($row['in_pm'] == '' && $row['out_am'] != '') {
                $image_data = str_replace('data:image/png;base64,', '', $image_data);
                $image_data = str_replace(' ', '+', $image_data);
                $image_data = base64_decode($image_data);
                file_put_contents($filename, $image_data);
                $sql_update = "UPDATE time_record_v2 SET in_pm = TIME_FORMAT(NOW(), '%h:%i %p'), in_pm_img = '$filename' WHERE emp_id = '$emp_id' AND yyyy = YEAR('$today') AND mm = MONTH('$today') AND dd = DAY('$today')";
                if ($conn->query($sql_update) === TRUE) {
                    echo "Timed in (PM)";
                } else {
                    echo "Error updating record: " . $conn->error;
                }
            } else if ($row['in_pm'] != '') {
                echo "You already Timed In (PM)!";
            } else {
                echo "Please Time Out (AM) before Timing In (PM)!";
            }
        }
    }

    $conn->close();
}

if (isset($_POST['emp_id'])) {
    $emp_id = $_POST['emp_id'];
    $image_data = $_POST['image_data'];
    time_in($emp_id, $image_data);
}
?>
