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

    $hour = date('H');
    $isMorning = ($hour < 12);
    $year = date('Y');
    $month = date('m');
    $day = date('d');

    $baseDir = "time_record_img/";
    $empDir = $baseDir . $emp_id . "/";
    $yearDir = $empDir . $year . "/";
    $monthDir = $yearDir . $month . "/";
    $dayDir = $monthDir . $day . "/";
    if (!is_dir($dayDir)) {
        mkdir($dayDir, 0777, true);
    }

    if ($result->num_rows == 0) {
        echo 'No record detected. Please Time In!';
    } else {
        $row = $result->fetch_assoc();

        if ($isMorning) {
            // Morning Time Out
            if ($row['in_am'] != '' && $row['out_am'] == '') {
                $filename = $dayDir . "out_am.png";
                $image_data = str_replace('data:image/png;base64,', '', $image_data);
                $image_data = str_replace(' ', '+', $image_data);
                $image_data = base64_decode($image_data);
                file_put_contents($filename, $image_data);

                $sql_update = "UPDATE time_record_v2 SET out_am = TIME_FORMAT(NOW(), '%h:%i %p'), out_am_img = '$filename' 
                               WHERE emp_id = '$emp_id' AND yyyy = YEAR('$today') AND mm = MONTH('$today') AND dd = DAY('$today')";
                if ($conn->query($sql_update) === TRUE) {
                    echo "Timed Out (AM)";
                } else {
                    echo "Error updating record: " . $conn->error;
                }
            } else {
                echo 'No valid AM Time In detected or already Timed Out (AM)!';
            }
        } else {
            // Afternoon Time Out
            if ($row['in_pm'] != '' && $row['out_pm'] == '') {
                $filename = $dayDir . "out_pm.png";
                $image_data = str_replace('data:image/png;base64,', '', $image_data);
                $image_data = str_replace(' ', '+', $image_data);
                $image_data = base64_decode($image_data);
                file_put_contents($filename, $image_data);

                $sql_update = "UPDATE time_record_v2 SET out_pm = TIME_FORMAT(NOW(), '%h:%i %p'), out_pm_img = '$filename' 
                               WHERE emp_id = '$emp_id' AND yyyy = YEAR('$today') AND mm = MONTH('$today') AND dd = DAY('$today')";
                if ($conn->query($sql_update) === TRUE) {
                    echo "Timed Out (PM)";
                } else {
                    echo "Error updating record: " . $conn->error;
                }
            } else {
                echo 'No valid PM Time In detected or already Timed Out (PM)!';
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
