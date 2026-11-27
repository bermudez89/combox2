
<?php

    session_start();

    if(!isset($_SESSION['userId'])){
        header('Location: login.html');
        exit;
    }

    $full_name = ($_SESSION['fName'] ?? '') . ' ' . ($_SESSION['lName'] ?? '');

    require(__DIR__ . '/config/database.php');

    // Get users from Supabase
    $sql = "
        SELECT
            id,
            firstname,
            lastname,
            mobile_phone,
            email,
            status,
            photo_url
        FROM users
        ORDER BY lastname ASC;
    ";

    $result = pg_query($supa_conn, $sql);

    if(!$result){
        die("Error getting users: " . pg_last_error($supa_conn));
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SB Admin 2 - Users</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="list_users.php">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Users</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                Interface
            </div>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Components</span>
                </a>

                <div id="collapseTwo" class="collapse">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Custom Components:</h6>
                        <a class="collapse-item" href="buttons.html">Buttons</a>
                        <a class="collapse-item" href="cards.html">Cards</a>
                    </div>
                </div>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End Sidebar -->

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">

                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown"
                               role="button" data-toggle="dropdown">

                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?php echo htmlspecialchars($full_name); ?>
                                </span>

                                <img class="img-profile rounded-circle"
                                     src="img/undraw_profile.svg">

                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">

                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>

                            </div>

                        </li>

                    </ul>

                </nav>
                <!-- End Topbar -->

                <!-- Page Content -->
                <div class="container-fluid">

                    <h1 class="h3 mb-4 text-gray-800">Users</h1>

                    <div class="card shadow mb-4">

                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                Users List
                            </h6>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table table-bordered" width="100%" cellspacing="0">

                                    <thead>
                                        <tr>
                                            <th>Firstname</th>
                                            <th>Lastname</th>
                                            <th>Mobile phone</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Photo</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php while($row = pg_fetch_assoc($result)){ ?>

                                            <tr>

                                                <td>
                                                    <?php echo htmlspecialchars($row['firstname']); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['lastname']); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['mobile_phone']); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['email']); ?>
                                                </td>

                                                <td>
                                                    <?php
                                                        $is_active = (
                                                            $row['status'] === 't' ||
                                                            $row['status'] === '1' ||
                                                            $row['status'] === true
                                                        );

                                                        if($is_active){
                                                            echo '<span class="badge badge-success">Active</span>';
                                                        }else{
                                                            echo '<span class="badge badge-danger">Inactive</span>';
                                                        }
                                                    ?>
                                                </td>

                                                <td align="center">

                                                    <?php

                                                        $photo = $row['photo_url'];

                                                        if(empty($photo) || !file_exists(__DIR__ . '/' . $photo)){
                                                            $photo = 'photos/user_default.png';
                                                        }

                                                        $photo_version = filemtime(__DIR__ . '/' . $photo);

                                                    ?>

                                                    <img src="<?php echo htmlspecialchars($photo); ?>?v=<?php echo $photo_version; ?>"
                                                         width="70"
                                                         height="70"
                                                         alt="User photo">

                                                </td>

                                                <td>

                                                    <a href="view_user.php?id=<?php echo urlencode($row['id']); ?>"
                                                       class="btn btn-info btn-sm">
                                                        <i class="fas fa-search"></i> Search
                                                    </a>

                                                    <a href="edit_user.php?id=<?php echo urlencode($row['id']); ?>"
                                                       class="btn btn-primary btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>

                                                    <a href="delete_user.php?id=<?php echo urlencode($row['id']); ?>"
                                                       class="btn btn-danger btn-sm"
                                                       onclick="return confirm('Are you sure you want to delete this user?')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>

                                                    <?php if($is_active){ ?>

                                                        <a href="change_status.php?id=<?php echo urlencode($row['id']); ?>&status=false"
                                                           class="btn btn-warning btn-sm"
                                                           onclick="return confirm('Do you want to deactivate this user?')">
                                                            Deactivate
                                                        </a>

                                                    <?php } else { ?>

                                                        <a href="change_status.php?id=<?php echo urlencode($row['id']); ?>&status=true"
                                                           class="btn btn-success btn-sm"
                                                           onclick="return confirm('Do you want to activate this user?')">
                                                            Activate
                                                        </a>

                                                    <?php } ?>

                                                </td>

                                            </tr>

                                        <?php } ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>
                <!-- End Page Content -->

            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2021</span>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <!-- Scroll to Top -->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body">
                    Select "Logout" below if you are ready to end your current session.
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">
                        Cancel
                    </button>

                    <a class="btn btn-primary" href="logout.php">
                        Logout
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

</body>
</html>
