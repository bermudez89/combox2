
<?php

    session_start();

    if(!isset($_SESSION['userId'])){
        header('Location: login.html');
        exit;
    }

    require(__DIR__ . '/config/database.php');

    // Get user ID and status
    if(!isset($_GET['id']) || empty($_GET['id']) ||
       !isset($_GET['status'])){
        header('Location: list_users.php');
        exit;
    }

    $id = $_GET['id'];
    $status = $_GET['status'];

    // Validate status
    if($status != 'true' && $status != 'false'){
        header('Location: list_users.php');
        exit;
    }

    // Update user status
    $sql = "UPDATE users SET status = $1 WHERE id = $2";

    $result = pg_query_params(
        $supa_conn,
        $sql,
        array($status, $id)
    );

    if(!$result){
        die("Error updating status: " . pg_last_error($supa_conn));
    }

    // Return to users list
    header('Location: list_users.php');
    exit;

?>
