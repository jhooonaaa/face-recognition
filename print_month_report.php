<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "frbeas";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$month = $_GET['month'] ?? date('Y-m');
$yyyy = substr($month, 0, 4);
$mm = intval(substr($month, 5, 2));

$sql = "
  SELECT e.emp_id, e.firstname, e.lastname, e.position, e.department,
         t.in_am, t.out_am, t.in_pm, t.out_pm, t.yyyy, t.mm, t.dd
  FROM employee e
  INNER JOIN time_record_v2 t ON e.emp_id = t.emp_id
  WHERE t.yyyy = '$yyyy' AND t.mm = '$mm'
  ORDER BY t.dd ASC, e.lastname ASC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Monthly Attendance Report - <?php echo date("F Y", strtotime($month . "-01")); ?></title>
  <link rel="stylesheet" href="config/vendor/bootstrap/css/bootstrap.min.css">
  <style>
    @media print {
      button { display: none; }
    }
  </style>
</head>
<body>
  <div class="container mt-4">
    <center>
      <h3>University of Abra - Main Campus</h3>
      <h4>Monthly Attendance Report</h4>
      <h5><?php echo date("F Y", strtotime($month . "-01")); ?></h5>
    </center>
    <br>

    <table class="table table-bordered table-striped">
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
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $date = "{$row['yyyy']}-" . str_pad($row['mm'], 2, '0', STR_PAD_LEFT) . "-" . str_pad($row['dd'], 2, '0', STR_PAD_LEFT);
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
        } else {
          echo "<tr><td colspan='8' class='text-center text-muted'>No attendance records found.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <center><button class="btn btn-primary mt-3" onclick="window.print()">Print</button></center>
  </div>
</body>
</html>

<?php $conn->close(); ?>
