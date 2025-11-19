<?php
// admin_employee.php
include('config/admin_header.php');
include('config/admin_sidebar.php');

$conn = new class_model();
$employees = $conn->fetchAll_employees(); // fetch all employees
?>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content">
        <!-- Page header -->
        <div class="row">
            <div class="col-12">
                <div class="page-header">
                    <h2 class="pageheader-title"><i class="fa fa-fw fa-user-lock"></i> Employees Overview</h2>
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="admin_dashboard.php" class="breadcrumb-link">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Employees</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employees table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <h5 class="card-header">All Employees</h5>
                    <div class="card-body">
                        <div id="message"></div>
                        <div class="table-responsive">

                            <table id="employeeTable" class="table table-striped table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Last Name</th>
                                        <th>First Name</th>
                                        <th>Middle Name</th>
                                        <th>Position</th>
                                        <th>Department</th>
                                        <th>Biometric Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($employees as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['lastname']); ?></td>
                                        <td><?= htmlspecialchars($row['firstname']); ?></td>
                                        <td><?= htmlspecialchars($row['middlename']); ?></td>
                                        <td><?= htmlspecialchars($row['position']); ?></td>
                                        <td><?= htmlspecialchars($row['department']); ?></td>
                                        <td><?= htmlspecialchars($row['biometric']); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- end container -->
</div> <!-- end dashboard wrapper -->

<!-- Scripts -->
<script src="jquery/3.5.1/jquery.min.js"></script>
<script src="config/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- DataTables CDN -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script type="text/javascript">
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#employeeTable').DataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": true
    });

    // Link custom search input to DataTable search
    $('#employeeSearch').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Profile initials
    var firstName = $('#firstName').text();
    var lastName = $('#lastName').text();
    if(firstName && lastName){
        var initials = firstName.charAt(0) + lastName.charAt(0);
        $('#profileImage').text(initials);
    }
});
</script>

</body>
</html>
