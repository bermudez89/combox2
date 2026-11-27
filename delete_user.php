
<?php

    session_start();

    if(!isset($_SESSION['userId'])){
        header('Location: login.html');
        exit;
    }

    require(__DIR__ . '/config/database.php');

    // Get user ID
    if(!isset($_GET['id']) || empty($_GET['id'])){
        header('Location: list_users.php');
        exit;
    }

    $id = $_GET['id'];

    // Delete user
    $sql = "DELETE FROM users WHERE id = $1";

    $result = pg_query_params($supa_conn, $sql, array($id));

    if(!$result){
        die("Error deleting user: " . pg_last_error($supa_conn));
    }

    // Return to users list
    header('Location: list_users.php');
    exit;

?>
