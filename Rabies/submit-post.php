<?php
    include_once 'connect.php';

    if(isset($_POST['submit'])){
        $username    = mysqli_real_escape_string($conn, $_POST['user_name']    ?? '');
        $description = mysqli_real_escape_string($conn, $_POST['discription']  ?? '');

        if(empty($username) || empty($description)){
            header("Location: feed.php?username=$username&error=Missing+fields");
            exit();
        }

        $target = "photos/" . basename($_FILES['fileToUpload']['name']);
        $image  = $_FILES['fileToUpload']['name'];

        // Table name is lowercase 'posts' — uppercase POSTS fails on Linux servers
        $query = "INSERT INTO posts (username, photo, description)
                  VALUES ('$username', 'photos/$image', '$description')";

        if(mysqli_query($conn, $query)){
            move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $target);

            mysqli_query($conn, "UPDATE users SET posts = posts + 1 WHERE username = '$username'");

            $conn->close();
            header("Location: feed.php?username=$username");
            exit();
        } else {
            error_log("Post insert failed: " . mysqli_error($conn));
            header("Location: feed.php?username=$username&error=Post+failed");
            exit();
        }
    }
?>