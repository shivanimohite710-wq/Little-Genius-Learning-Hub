<?php

session_start();

include("db.php");

if(isset($_POST['score'])){

    $score = $_POST['score'];

    $username = $_SESSION['user'];

    mysqli_query(
        $conn,
        "UPDATE users
         SET latest_score='$score'
         WHERE username='$username'"
    );

    echo "success";
}

?>