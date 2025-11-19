<div class="nav-left-sidebar sidebar-dark" style="background-color:#1b334a;">
    <style>
        .nav-left-sidebar .nav-link {
            color: #dfe9f3;
            padding: 12px 20px;
            border-radius: 6px;
            margin: 4px 8px;
            transition: 0.3s;
            font-size: 15px;
        }
        .nav-left-sidebar .nav-link i {
            margin-right: 10px;
        }
        .nav-left-sidebar .nav-link:hover {
            background-color: #2a425e;
            color: #ffffff;
        }
        .nav-left-sidebar .active {
            background-color: #163b60 !important;
            color: #fff !important;
        }
        .badge {
            background: #0fbc58;
            padding: 4px 8px;
            border-radius: 6px;
        }
    </style>

    <div class="menu-list">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="d-xl-none d-lg-none text-white" href="dashboard.php">Menu</a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav flex-column">

                    <li class="nav-item">
                        <a class="nav-link active"><i class="fa fa-fw fa-tachometer-alt"></i>Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i>Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="data_employees.php"><i class="fas fa-user-friends"></i>Employees</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="users.php"><i class="fas fa-user-lock"></i>Users</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-sign-in-alt"></i>Time In</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="print_employee.php"><i class="fas fa-print"></i>Print</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="config/logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
                    </li>

                </ul>
            </div>
        </nav>
    </div>
</div>
