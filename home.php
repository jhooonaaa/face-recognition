<?php include('config/admin_header.php'); ?>
<?php include('config/admin_sidebar.php'); ?>

<div class="dashboard-wrapper">
  <div class="container-fluid dashboard-content">

    <!-- Page Header -->
    <div class="row">
      <div class="col-12">
        <div class="page-header">
          <h2 class="pageheader-title"><i class="fas fa-home"></i> Home</h2>
        </div>
      </div>
    </div>

    <?php
    // Database connection
    $conn = new mysqli("localhost", "root", "", "frbeas");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Default date = today
    $selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-n-j'); // ✅ yyyy-m-d format
    $yyyy = date('Y', strtotime($selectedDate));
    $mm = intval(date('n', strtotime($selectedDate))); // no leading zero
    $dd = intval(date('j', strtotime($selectedDate))); // no leading zero

    // Fetch records for that exact date
    $sql = "
      SELECT e.emp_id, e.firstname, e.lastname, e.position, e.department,
             t.in_am, t.out_am, t.in_pm, t.out_pm, t.yyyy, t.mm, t.dd
      FROM employee e
      INNER JOIN time_record_v2 t ON e.emp_id = t.emp_id
      WHERE t.yyyy = '$yyyy' AND t.mm = '$mm' AND t.dd = '$dd'
      ORDER BY e.lastname ASC
    ";
    $result = $conn->query($sql);
    ?>

    <!-- Calendar Section -->
    <div class="container-fluid mt-4">
      <div class="row mb-3 align-items-center">
        <div class="col-md-8">
          <h4><i class="fas fa-calendar-alt"></i> Attendance for 
            <strong><?php echo date("F j, Y", strtotime($selectedDate)); ?></strong>
          </h4>
        </div>
        <div class="col-md-4 text-right">
          <input 
            type="date" 
            id="datePicker" 
            class="form-control"
            value="<?php echo date('Y-m-d', strtotime($selectedDate)); ?>"
            max="<?php echo date('Y-m-d'); ?>"
            style="display:inline-block; width:auto;"
          >
          <button 
            type="button" 
            class="btn btn-success btn-sm ml-2" 
            onclick="window.open('time_record_monthly.php?date=<?php echo $selectedDate; ?>', '_blank')"
          >
            <i class="fas fa-print"></i> Print
          </button>
        </div>
      </div>

      <!-- Attendance Table -->
      <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
        <table class="table table-striped table-bordered">
          <thead class="thead-dark">
            <tr>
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
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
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
                echo "<tr><td colspan='7' class='text-center text-muted'>No attendance records found for this date.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php $conn->close(); ?>
  </div>
</div>

<!-- JS: Auto-load when picking date -->
<script>
  document.getElementById('datePicker').addEventListener('change', function() {
    const newDate = this.value;
    // convert YYYY-MM-DD to YYYY-M-D (no leading zeros)
    const parts = newDate.split("-");
    const cleanDate = `${parts[0]}-${parseInt(parts[1])}-${parseInt(parts[2])}`;
    window.location.href = 'home.php?date=' + cleanDate;
  });
</script>

</body>
</html>
