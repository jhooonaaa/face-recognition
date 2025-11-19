<?php
 include('config/admin_header.php'); 
 include('config/admin_sidebar.php'); 
 
 $conn = new class_model();
$current_user_type = $_SESSION['user_type']; // 1=admin, 2=faculty, 3=staff

// Admin sees all users
$users = $conn->fetchAll_user();

$user_type_ar = array('', 'Administrator', 'Faculty', 'Staff');
$status_ar = array('Inactive', 'Active');
?>

<?php include('config/admin_header.php'); ?>
<?php include('config/admin_sidebar.php'); ?>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content">
        <!-- ============================================================== -->
        <!-- Page header -->
        <!-- ============================================================== -->
        <div class="row">
            <div class="col-12">
                <div class="page-header">
                    <h2 class="pageheader-title">
                        <i class="fa fa-fw fa-user-lock"></i> Users Overview
                    </h2>
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="admin_dashboard.php" class="breadcrumb-link">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Users</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- Users table -->
        <!-- ============================================================== -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <h5 class="card-header">All Registered Users</h5>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered first">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Complete Name</th>
                                        <th>Designation</th>
                                        <th>Username</th>
                                        <th>Status</th>
                                        <th>Date Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $row): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['name']); ?></td>
                                            <td><?= $user_type_ar[$row['user_type']]; ?></td>
                                            <td><?= htmlspecialchars($row['username']); ?></td>
                                            <td>
                                                <?php if ($row['status'] == 1): ?>
                                                    <span class="badge badge-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($row['date_updated']); ?></td>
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

<!-- ============================================================== -->
<!-- Scripts -->
<!-- ============================================================== -->
<script src="jquery/3.5.1/jquery.min.js"></script>
<script src="config/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script type="text/javascript">
$(document).ready(function(){
  var firstName = $('#firstName').text();
  var lastName = $('#lastName').text();
  var initials = firstName.charAt(0) + lastName.charAt(0);
  $('#profileImage').text(initials);
});
</script>

</body>
</html>
