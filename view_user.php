
<?php

    session_start();

    if(!isset($_SESSION['userId'])){
        header('Location: login.html');
        exit;
    }

    require(__DIR__ . '/config/database.php');

    // Get user ID
    $id = $_GET['id'] ?? '';

    if($id == ''){
        header('Location: list_users.php');
        exit;
    }

    // Search user
    $sql = "SELECT * FROM users WHERE id = $1";

    $result = pg_query_params($supa_conn, $sql, array($id));

    if(!$result){
        die("Error searching user: " . pg_last_error($supa_conn));
    }

    $user = pg_fetch_assoc($result);

    if(!$user){
        die("User not found");
    }

    // Get user photo
    $photo = $user['photo_url'];

    if(empty($photo) || !file_exists(__DIR__ . '/' . $photo)){
        $photo = 'photos/user_default.png';
    }

    // Avoid browser cache
    $photo_version = filemtime(__DIR__ . '/' . $photo);

    // Get user status
    $status = ($user['status'] === 't' ||
               $user['status'] === '1' ||
               $user['status'] === true);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SB Admin 2 - Search User</title>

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

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown"
                               role="button" data-toggle="dropdown">

                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?php
                                        echo htmlspecialchars(
                                            trim(($_SESSION['fName'] ?? '') . ' ' . ($_SESSION['lName'] ?? ''))
                                        );
                                    ?>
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

                    <h1 class="h3 mb-4 text-gray-800">Search User</h1>

                    <div class="card shadow mb-4">

                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                User Information
                            </h6>
                        </div>

                        <div class="card-body">

                            <div class="text-center mb-4">

                                <img src="<?php echo htmlspecialchars($photo); ?>?v=<?php echo $photo_version; ?>"
                                     width="120"
                                     height="120"
                                     class="rounded-circle"
                                     alt="User photo">

                            </div>

                            <p>
                                <strong>Firstname:</strong>
                                <?php echo htmlspecialchars($user['firstname']); ?>
                            </p>

                            <p>
                                <strong>Lastname:</strong>
                                <?php echo htmlspecialchars($user['lastname']); ?>
                            </p>

                            <p>
                                <strong>Email:</strong>
                                <?php echo htmlspecialchars($user['email']); ?>
                            </p>

                            <p>
                                <strong>Mobile phone:</strong>
                                <?php echo htmlspecialchars($user['mobile_phone']); ?>
                            </p>

                            <p>
                                <strong>Status:</strong>

                                <?php if($status){ ?>

                                    <span class="badge badge-success">Active</span>

                                <?php } else { ?>

                                    <span class="badge badge-danger">Inactive</span>

                                <?php } ?>

                            </p>

                            <a href="list_users.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to users list
                            </a>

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

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

</body>
</html>
