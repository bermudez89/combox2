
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

    // Get current photo
    $photo = $user['photo_url'];

    if(empty($photo) || !file_exists(__DIR__ . '/' . $photo)){
        $photo = 'photos/user_default.png';
    }

    $photo_version = filemtime(__DIR__ . '/' . $photo);

    $full_name = ($_SESSION['fName'] ?? '') . ' ' . ($_SESSION['lName'] ?? '');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SB Admin 2 - Edit User</title>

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
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-toggle="dropdown">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?php echo htmlspecialchars($full_name); ?>
                                </span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow">
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>

                </nav>
                <!-- End Topbar -->

                <div class="container-fluid">

                    <h1 class="h3 mb-4 text-gray-800">Edit User</h1>

                    <div class="card shadow mb-4">

                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
                        </div>

                        <div class="card-body">

                            <form action="update_user.php" method="post" enctype="multipart/form-data">

                                <input type="hidden" name="id"
                                       value="<?php echo htmlspecialchars($user['id']); ?>">

                                <div class="form-group">
                                    <label>Firstname</label>
                                    <input type="text" class="form-control" name="firstname"
                                           value="<?php echo htmlspecialchars($user['firstname']); ?>"
                                           required>
                                </div>

                                <div class="form-group">
                                    <label>Lastname</label>
                                    <input type="text" class="form-control" name="lastname"
                                           value="<?php echo htmlspecialchars($user['lastname']); ?>"
                                           required>
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email"
                                           value="<?php echo htmlspecialchars($user['email']); ?>"
                                           required>
                                </div>

                                <div class="form-group">
                                    <label>Mobile phone</label>
                                    <input type="text" class="form-control" name="mobile_phone"
                                           value="<?php echo htmlspecialchars($user['mobile_phone']); ?>"
                                           required>
                                </div>

                                <div class="form-group">
                                    <label>Current photo</label><br>

                                    <img src="<?php echo htmlspecialchars($photo); ?>?v=<?php echo $photo_version; ?>"
                                         width="120" height="120" alt="User photo">
                                </div>

                                <div class="form-group">
                                    <label>Change photo (JPG, PNG or WEBP)</label>
                                    <input type="file" class="form-control-file" name="photo"
                                           accept=".jpg,.jpeg,.png,.webp">
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Save changes
                                </button>

                                <a href="list_users.php" class="btn btn-secondary">
                                    Cancel
                                </a>

                            </form>

                        </div>
                    </div>

                </div>

            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2021</span>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

</body>
</html>
