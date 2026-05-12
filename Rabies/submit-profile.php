<?php
    // ✅ Always get curr_us first so redirect always has it
    $curr_us = isset($_GET['curr_us']) ? $_GET['curr_us'] : '';

    if (isset($_POST['submit'])) {

        include_once 'connect.php';

        $curr_us      = mysqli_real_escape_string($conn, $curr_us);
        $new_username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
        $name         = mysqli_real_escape_string($conn, $_POST['name']     ?? '');
        $password     = mysqli_real_escape_string($conn, $_POST['password'] ?? '');
        $email        = mysqli_real_escape_string($conn, $_POST['email']    ?? '');
        $bio          = mysqli_real_escape_string($conn, $_POST['bio']      ?? '');

        $result = mysqli_query($conn, "UPDATE users
                                        SET 
                                            username     = '$new_username',
                                            profile_name = '$name',
                                            password     = '$password',
                                            email        = '$email',
                                            bio          = '$bio'
                                        WHERE 
                                            username     = '$curr_us'");
        if (!$result) {
            // ✅ Log error instead of echoing after redirect
            error_log("Profile update failed: " . mysqli_error($conn));
        }

        // Use new username for redirect in case it changed
        $curr_us = $new_username;
    }
    
    header("Location: edit-profile.php?username=$curr_us");
    exit();
?>