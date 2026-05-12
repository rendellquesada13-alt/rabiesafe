<?php
    include_once 'connect.php';
    
    $follower  = isset($_GET['follower'])  ? mysqli_real_escape_string($conn, $_GET['follower'])  : '';
    $following = isset($_GET['following']) ? mysqli_real_escape_string($conn, $_GET['following']) : '';
    $return    = isset($_GET['return'])    ? $_GET['return'] : 'profile';

    $for_us = '';
    $get    = '';
    if ($return == 'explore') {
        $for_us = isset($_GET['for']) ? $_GET['for'] : '';
        $get    = isset($_GET['get']) ? $_GET['get'] : '';
    }

    if (!empty($follower) && !empty($following) && $follower !== $following) {
        $create_relation = mysqli_query($conn, "INSERT INTO followings (username, following)
                                                VALUES ('$follower', '$following')");
        
        if ($create_relation) {
            mysqli_query($conn, "UPDATE users SET followers = followers + 1
                                 WHERE username = '$following'");
            mysqli_query($conn, "UPDATE users SET followings = followings + 1
                                 WHERE username = '$follower'");
        }
    }

    if ($return == 'profile')
        header("Location: profile.php?curr_us=$follower&profile_for=$following");
    else if ($return == 'explore')
        header("Location: explore.php?curr=$follower&for=$for_us&get=$get");
    else
        header("Location: feed.php?username=$follower");
    exit();
?>