<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Welcome | Kids Learning</title>
  <style>
    body {
      font-family: 'Comic Sans MS', sans-serif;
      background-color: #fff0f5;
      text-align: center;
      margin-top: 100px;
    }
    h1 {
      color: #ff69b4;
    }
    a {
      text-decoration: none;
      color: white;
      background: #ff69b4;
      padding: 10px 20px;
      border-radius: 12px;
    }
    a:hover {
      background: #ff85c1;
    }
  </style>
</head>
<body>
  <h1>Welcome, <?php echo $_SESSION['user']; ?>! 🎉</h1>
  <a href="logout.php">Logout</a>
</body>
</html>