
<?php

include("db.php");

// ================= SAVE CONTACT MESSAGE =================

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    $stmt = $conn->prepare(
        "INSERT INTO contact_messages (name, email, subject, message)
         VALUES (?, ?, ?, ?)"
    );

    if (!$stmt) {
        die("Insert query error: " . $conn->error);
    }

    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {

        echo "<script>
                alert('Message Sent Successfully 💌');
              </script>";

    } else {

        echo "Error: " . $stmt->error;

    }

    $stmt->close();
}

// ================= FETCH LIVE MESSAGES =================

$result = $conn->query(
    "SELECT * FROM contact_messages ORDER BY id DESC"
);

if ($result === false) {
    die("Messages query error: " . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Real-Time Contact Page</title>

<style>

* {
    box-sizing: border-box;
}

body {
    font-family: 'Comic Sans MS';
    margin: 0;
    background: #fff5fa;
}

header {
    background: #ffb6c1;
    padding: 15px;
    text-align: center;
}

header h1 {
    color: #4b0082;
}

nav {
    background: #ffe4e1;
    display: flex;
    justify-content: center;
    gap: 30px;
    padding: 10px;
}

nav a {
    text-decoration: none;
    color: #4b0082;
    font-weight: bold;
}

.contact-section {
    background: linear-gradient(120deg, #fcd5ce, #d8f3dc);
    padding: 50px 20px;
    text-align: center;
}

.contact-form {
    background: white;
    max-width: 600px;
    margin: auto;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}

.contact-form input,
.contact-form textarea {
    width: 90%;
    padding: 12px;
    margin: 10px 0;
    border: 2px solid #ffd6d6;
    border-radius: 10px;
    font-size: 16px;
}

.contact-form button {
    background: #ff69b4;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 10px;
    font-size: 18px;
    cursor: pointer;
}

.messages {
    max-width: 800px;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 20px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}

.message-box {
    background: #fdf0ff;
    padding: 15px;
    border-radius: 15px;
    margin: 15px 0;
    overflow-wrap: anywhere;
}

footer {
    background: #ffb6c1;
    text-align: center;
    padding: 15px;
}

</style>

</head>

<body>

<header>
    <h1>🌈 Kids Learning System 🌈</h1>
</header>

<nav>
    <a href="#">Home</a>
    <a href="#">About</a>
    <a href="#">Modules</a>
    <a href="#">Contact</a>
</nav>

<section class="contact-section">

    <h2>📞 Contact Us</h2>

    <p>
        Send your message below 💌
    </p>

    <div class="contact-form">

        <form method="POST">

            <input type="text"
                   name="name"
                   placeholder="👤 Your Name"
                   required>
            <br>

            <input type="email"
                   name="email"
                   placeholder="📧 Your Email"
                   required>
            <br>

            <input type="text"
                   name="subject"
                   placeholder="📱 Subject"
                   required>
            <br>

            <textarea name="message"
                      rows="5"
                      placeholder="✏ Write your message here..."
                      required></textarea>
            <br>

            <button type="submit" name="submit">
                Send Message 💌
            </button>

        </form>

    </div>

</section>


<!-- ================= LIVE MESSAGES ================= -->

<div class="messages">

    <h2 align="center">💬 Live Messages</h2>

    <?php

    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {

    ?>

        <div class="message-box">

            <h3>
                👤 <?php echo htmlspecialchars($row['name']); ?>
            </h3>

            <p>
                <b>📧 Email:</b>
                <?php echo htmlspecialchars($row['email']); ?>
            </p>

            <p>
                <b>📱 Subject:</b>
                <?php echo htmlspecialchars($row['subject']); ?>
            </p>

            <p>
                <b>💬 Message:</b>
                <?php echo nl2br(htmlspecialchars($row['message'])); ?>
            </p>

        </div>

    <?php

        }

    } else {

        echo "<p align='center'>No messages yet 💌</p>";

    }

    ?>

</div>


<footer>
    2026 Kids Learning System 💖
</footer>

</body>
</html>
