<?php
function generateMonthlyReport($yyyy_mm) {
    // Connect to database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "frbeas";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Split year & month
    $yyyy = substr($yyyy_mm, 0, 4);
    $mm = intval(substr($yyyy_mm, 5, 2));

    // Fetch all records for that month
    $sql = "
        SELECT e.emp_id, e.firstname, e.lastname, e.position, e.department,
               t.dd, t.in_am, t.out_am, t.in_pm, t.out_pm
        FROM employee e
        INNER JOIN time_record_v2 t ON e.emp_id = t.emp_id
        WHERE t.yyyy = '$yyyy' AND t.mm = '$mm'
        ORDER BY e.lastname ASC, t.dd ASC
    ";
    $result = $conn->query($sql);

    echo "<center>
            <h2>University of Abra<br>Main Campus, Lagangilang Abra<br>Monthly Attendance Report</h2>
          </center>
          <h4>Month: <b>$yyyy_mm</b></h4><br>";

    if ($result && $result->num_rows > 0) {
        echo "<table border='1' class='table table-striped table-bordered first' style='width:100%; border-collapse: collapse;'>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Time In (AM)</th>
                        <th>Time Out (AM)</th>
                        <th>Time In (PM)</th>
                        <th>Time Out (PM)</th>
                    </tr>
                </thead>
                <tbody>";

        while ($row = $result->fetch_assoc()) {
            $date = $yyyy . "-" . str_pad($mm, 2, '0', STR_PAD_LEFT) . "-" . str_pad($row['dd'], 2, '0', STR_PAD_LEFT);
            echo "<tr>
                    <td>$date</td>
                    <td>{$row['lastname']}, {$row['firstname']}</td>
                    <td>{$row['position']}</td>
                    <td>{$row['department']}</td>
                    <td>" . ($row['in_am'] ?: '—') . "</td>
                    <td>" . ($row['out_am'] ?: '—') . "</td>
                    <td>" . ($row['in_pm'] ?: '—') . "</td>
                    <td>" . ($row['out_pm'] ?: '—') . "</td>
                  </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "<p>No attendance records found for <b>$yyyy_mm</b>.</p>";
    }

    $conn->close();
}

// Trigger
if (isset($_GET['yyyy_mm']) && !empty($_GET['yyyy_mm'])) {
    $yyyy_mm = $_GET['yyyy_mm'];
    generateMonthlyReport($yyyy_mm);
}
?>
