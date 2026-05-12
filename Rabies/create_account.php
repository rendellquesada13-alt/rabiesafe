<?php
    function usercheck($username) {
        include "connect.php";
        $username = mysqli_real_escape_string($conn, $username);
        $result = mysqli_query($conn, "SELECT 1 AS verified FROM users WHERE username = '$username'");
        $row = mysqli_fetch_array($result);
        return !empty($row['verified']);
    }

    if (isset($_POST["register"])) {   
        $username    = $_POST['username']    ?? '';
        $password    = $_POST['password']    ?? '';
        $profilename = $_POST['profilename'] ?? '';
        $email       = $_POST['email']       ?? '';
        $bio         = $_POST['bio']         ?? '';

        if (usercheck($username)) {
            header("Location: registration.php?reg=0");
            exit();
        }

        include "connect.php";

        $username    = mysqli_real_escape_string($conn, $username);
        $password    = mysqli_real_escape_string($conn, $password);
        $profilename = mysqli_real_escape_string($conn, $profilename);
        $email       = mysqli_real_escape_string($conn, $email);
        $bio         = mysqli_real_escape_string($conn, $bio);

        $image  = $_FILES['image']['name'] ?? '';
        $target = "photos/" . basename($image);

        $query = "INSERT INTO users (username, password, profile_name, profile_picture, email, bio)
                  VALUES ('$username', '$password', '$profilename', 'photos/$image', '$email', '$bio')";

        $result = mysqli_query($conn, $query);

        if ($result) {
            if (!empty($image)) {
                move_uploaded_file($_FILES['image']['tmp_name'], $target);
            }
            $conn->close();
            header("Location: registration.php?reg=1");
            exit();
        } else {
            // ✅ Log error before redirect — echo after exit() never runs
            error_log("Registration failed: " . mysqli_error($conn));
            $conn->close();
            header("Location: registration.php?reg=0");
            exit();
        }
    } else {
        header("Location: index.php");
        exit(); 
    }  
?>