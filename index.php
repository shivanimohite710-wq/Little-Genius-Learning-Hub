
<?php

include("db.php");

session_start();

$message = "";

// ================= SIGNUP =================

if (isset($_POST['signup'])) {

    $username = trim($_POST['username']);
    $age = $_POST['age'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE username='$username'"
    );

    if (mysqli_num_rows($check) > 0) {

        $message = "⚠ Username already exists!";

    } else {

        $insert = mysqli_query(
            $conn,
            "INSERT INTO users (username, age, password)
             VALUES ('$username', '$age', '$password')"
        );

        if ($insert) {
            $message = "✅ Signup successful! Please Login.";
        } else {
            $message = "❌ Signup failed! " . mysqli_error($conn);
        }
    }
}

// ================= LOGIN =================

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE username='$username'"
    );

    if ($result) {

        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user'] = $user['username'];
            $_SESSION['age'] = $user['age'];

            header("Location: home.php");
            exit();

        } else {

            $message = "❌ Invalid username or password!";
        }

    } else {

        $message = "❌ Database error: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kids Learning System</title>

<style>

body {
    font-family: 'Comic Sans MS', sans-serif;
    background: linear-gradient(135deg, #fff5fa 0%, #ffeef3 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    margin: 0;
}

.login-box {
    background-color: #ffe6f2;
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 10px 20px rgba(255,192,203,0.5);
    text-align: center;
    width: 320px;
    max-width: calc(100% - 60px);
}

h2 {
    color: #ff69b4;
    margin-bottom: 20px;
}

input, select {
    width: 90%;
    padding: 10px;
    margin: 8px 0;
    border: 2px solid #ffb6c1;
    border-radius: 12px;
    outline: none;
    font-size: 14px;
    box-sizing: border-box;
}

button {
    background-color: #ff69b4;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    cursor: pointer;
    font-size: 15px;
    margin: 5px;
}

button:hover {
    background-color: #ff85c1;
}

.msg {
    color: #ff1493;
    font-weight: bold;
}

</style>

</head>

<body>

<div class="login-box">

    <h2>🌟 Kids Learning 🌟</h2>

    <?php
    if (!empty($message)) {
        echo "<p class='msg'>$message</p>";
    }
    ?>

    <form method="POST" autocomplete="off">

        <input
            type="text"
            name="username"
            placeholder="Enter Username"
            required
        >

        <br>

        <select name="age" required>

            <option value="">Select Age</option>
            <option value="3-5">3-5</option>
            <option value="6-8">6-8</option>
            <option value="9-10">9-10</option>

        </select>

        <br>

        <input
            type="password"
            name="password"
            placeholder="Enter Password"
            required
        >

        <br><br>

        <button type="submit" name="login">
            Login
        </button>

        <button type="submit" name="signup">
            Signup
        </button>

    </form>

</div>

</body>
</html>
