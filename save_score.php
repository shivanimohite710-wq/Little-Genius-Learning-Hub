<?php
session_start();
include("db.php");

if (!isset($_SESSION['user'])) {
    die("Please login first");
}

if (isset($_POST['score'], $_POST['total_questions'], $_POST['quiz_name'])) {

    $username = $_SESSION['user'];
    $score = (int)$_POST['score'];
    $total = (int)$_POST['total_questions'];
    $quiz_name = $_POST['quiz_name'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $user_id = $row['id'];

        $stmt2 = $conn->prepare(
            "INSERT INTO quiz_scores (user_id, quiz_name, score, total_questions)
             VALUES (?, ?, ?, ?)"
        );

        $stmt2->bind_param("isii", $user_id, $quiz_name, $score, $total);

        if ($stmt2->execute()) {
            echo "Score saved successfully!";
        } else {
            echo "Error saving score";
        }
    } else {
        echo "User not found";
    }
}
?>