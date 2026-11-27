
<?php

    session_start();

    if(!isset($_SESSION['userId'])){
        header('Location: login.html');
        exit;
    }

    require(__DIR__ . '/config/database.php');

    // Get user data
    $id = $_POST['id'] ?? '';
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile_phone = trim($_POST['mobile_phone'] ?? '');

    // Validate fields
    if($id == '' || $firstname == '' || $lastname == '' ||
       $email == '' || $mobile_phone == ''){
        die("All fields are required");
    }

    // Check email
    $sql = "SELECT id FROM users
            WHERE email = $1 AND id != $2";

    $result = pg_query_params($supa_conn, $sql, array($email, $id));

    if(!$result){
        die("Error checking email: " . pg_last_error($supa_conn));
    }

    if(pg_num_rows($result) > 0){
        die("Email already exists");
    }

    // Check phone
    $sql = "SELECT id FROM users
            WHERE mobile_phone = $1 AND id != $2";

    $result = pg_query_params($supa_conn, $sql, array($mobile_phone, $id));

    if(!$result){
        die("Error checking phone: " . pg_last_error($supa_conn));
    }

    if(pg_num_rows($result) > 0){
        die("Phone number already exists");
    }

    // Get current photo
    $sql = "SELECT photo_url FROM users WHERE id = $1";

    $result = pg_query_params($supa_conn, $sql, array($id));

    if(!$result || pg_num_rows($result) == 0){
        die("User not found");
    }

    $user = pg_fetch_assoc($result);

    // Keep current photo
    $photo_url = $user['photo_url'];

    // Check if a new photo was selected
    if(isset($_FILES['photo']) &&
       $_FILES['photo']['error'] != UPLOAD_ERR_NO_FILE){

        if($_FILES['photo']['error'] != UPLOAD_ERR_OK){
            die("Error uploading photo");
        }

        // Validate image
        $image_info = getimagesize($_FILES['photo']['tmp_name']);

        if($image_info === false){
            die("Invalid image");
        }

        // Check image format
        if($image_info['mime'] == 'image/jpeg'){
            $ext = 'jpg';
        } elseif($image_info['mime'] == 'image/png'){
            $ext = 'png';
        } elseif($image_info['mime'] == 'image/webp'){
            $ext = 'webp';
        } else {
            die("Only JPG, PNG and WEBP photos are allowed");
        }

        // Use phone number as photo name
        $photo_name = preg_replace('/[^0-9]/', '', $mobile_phone);

        if($photo_name == ''){
            die("Invalid phone number");
        }

        // Create photos folder
        $photo_folder = __DIR__ . '/photos';

        if(!is_dir($photo_folder)){
            if(!mkdir($photo_folder, 0777, true)){
                die("Error creating photos folder");
            }
        }

        // Photo path
        $photo_url = 'photos/' . $photo_name . '.' . $ext;
        $photo_path = __DIR__ . '/' . $photo_url;

        // Replace old photo
        if(!move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path)){
            die("Error saving new photo");
        }
    }

    // Update user in Supabase
    $sql = "UPDATE users
            SET firstname = $1,
                lastname = $2,
                email = $3,
                mobile_phone = $4,
                photo_url = $5
            WHERE id = $6";

    $result = pg_query_params($supa_conn, $sql, array(
        $firstname,
        $lastname,
        $email,
        $mobile_phone,
        $photo_url,
        $id
    ));

    if(!$result){
        die("Error updating user: " . pg_last_error($supa_conn));
    }

    header('Location: list_users.php');
    exit;

?>
