<?php
    include "connect.php";

    $username = isset($_POST['username']) ? mysqli_real_escape_string($conn, trim($_POST['username'])) : '';
    $password = isset($_POST['password']) ? mysqli_real_escape_string($conn, trim($_POST['password'])) : '';

    if(empty($username) || empty($password)){
        header("Location: index.php?error=1");
        exit();
    }

    $result = mysqli_query($conn, "SELECT 1 AS verified, status
                                   FROM users
                                   WHERE username = '$username'
                                   AND password = '$password'
                                   LIMIT 1");
    $row = mysqli_fetch_array($result);

    if($row && $row['verified']){
        // Block pending users
        if(isset($row['status']) && $row['status'] === 'pending'){
            header("Location: index.php?error=pending");
            exit();
        }
        $conn->close();
        header("Location: feed.php?username=$username");
        exit();
    } else {
        $conn->close();
        header("Location: index.php?error=1");
        exit();
    }
?>