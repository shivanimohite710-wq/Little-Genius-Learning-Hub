<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile</title>

<style>

body{
    font-family:'Comic Sans MS',sans-serif;
    background:#fff5fa;
    margin:0;
}

.profile-container{
    width:350px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.profile-img{
    width:100px;
    height:100px;
    border-radius:50%;
    border:4px solid #ff69b4;
    object-fit:cover;
}

h2{
    color:#4b0082;
}

.info{
    margin-top:20px;
    font-size:18px;
    color:#555;
}

.btn{
    display:inline-block;
    margin-top:20px;
    background:#ff69b4;
    color:white;
    padding:10px 20px;
    border-radius:25px;
    text-decoration:none;
    font-weight:bold;
}

.btn:hover{
    background:#ff1493;
}

</style>
</head>

<body>

<div class="profile-container">

    <img src="profile.png" class="profile-img">

    <h2>👤 My Profile</h2>

    <div class="info">

        <p>
            <strong>Username:</strong>
            <?php echo $_SESSION['user']; ?>
        </p>

        <p>
            <strong>Status:</strong>
            Active User
        </p>

    </div>

    <a href="home.php" class="btn">
        ⬅ Back to Home
    </a>

</div>

</body>
</html>