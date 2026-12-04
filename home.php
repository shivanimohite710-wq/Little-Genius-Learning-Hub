<?php

session_start();

if (!isset($_SESSION['user'])) {

    header("Location: index.php");
    exit();
}

$age = str_replace(' ', '', trim($_SESSION['age']));


?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Little Genius Learning Hub</title>

<style>

body{
    font-family:'Comic Sans MS',sans-serif;
    margin:0;
    background-color:#fff5fa;
    color:#333;
}

header{
    background-color:#ffb6c1;
    padding:15px 0;
    text-align:center;
    box-shadow:0 3px 8px rgba(0,0,0,0.1);
    position:relative;
}

header h1{
    color:#4b0082;
    font-size:36px;
}

.profile-container{
    position:absolute;
    top:10px;
    right:20px;
}

.profile-icon{
    width:60px;
    height:60px;
    border-radius:50%;
    border:3px solid white;
    cursor:pointer;
    object-fit:cover;
}

.profile-card{
    position:absolute;
    top:75px;
    right:0;
    width:240px;
    background:white;
    border-radius:20px;
    padding:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    display:none;
    z-index:999;
    text-align:center;
}

.profile-container:hover .profile-card{
    display:block;
}

.profile-img{
    width:90px;
    height:90px;
    border-radius:50%;
    border:4px solid #ffb6c1;
    object-fit:cover;
    margin-bottom:10px;
}

.profile-card h3{
    color:#6a5acd;
}

.profile-card p{
    color:#555;
}

.logout-btn{
    display:inline-block;
    margin-top:15px;
    padding:10px 20px;
    background:#ff69b4;
    color:white;
    text-decoration:none;
    border-radius:25px;
    font-weight:bold;
}

.logout-btn:hover{
    background:#ff1493;
}

nav{
    background-color:#ffe4e1;
    display:flex;
    justify-content:center;
    gap:30px;
    padding:10px 0;
}

nav a{
    text-decoration:none;
    color:#4b0082;
    font-weight:bold;
    font-size:18px;
}

.hero{
    text-align:center;
    padding:50px 20px;
    background:linear-gradient(120deg,#fcd5ce,#d8f3dc);
}

.hero h2{
    color:#008080;
    font-size:32px;
}

.hero p{
    color:#444;
    font-size:18px;
}

.level{
    font-size:24px;
    color:#6a1b9a;
    font-weight:bold;
    margin-top:15px;
}

.modules{
    background-color:#e8f9fd;
    padding:40px 20px;
    text-align:center;
}

.modules h3{
    color:#ff4081;
    margin-bottom:30px;
}

.card-container{
    display:flex;
    justify-content:center;
    gap:25px;
    flex-wrap:wrap;
}

.card{
    background-color:#fff;
    border-radius:15px;
    width:220px;
    padding:20px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:scale(1.05);
}

.card h4 a{
    color:#6a5acd;
    text-decoration:none;
}

footer{
    background-color:#ffb6c1;
    padding:15px;
    text-align:center;
    font-size:14px;
}

</style>

</head>

<body>

<header>

<h1>🌈 Little Genius Learning Hub 🌈</h1>

<div class="profile-container">

<img
src="https://cdn-icons-png.flaticon.com/512/6997/6997662.png"
class="profile-icon">

<div class="profile-card">

<img
src="https://cdn-icons-png.flaticon.com/512/6997/6997662.png"
class="profile-img">

<h3>
<?php echo $_SESSION['user']; ?>
</h3>

<p>
🎂 Age Group :
<?php echo $age; ?>
</p>

<p>
⭐ Performance : 0
</p>

<a href="logout.php" class="logout-btn">
Logout 🚪
</a>

</div>

</div>

</header>

<nav>

<a href="home.php">Home</a>

<a href="about.php">About</a>

<a href="module.php">Modules</a>

<a href="contact.php">Contact</a>

</nav>

<section class="hero">

<h2>
Welcome <?php echo $_SESSION['user']; ?> 👋
</h2>

<p>
Fun learning activities for kids
</p>

<div class="level">

<?php

if($age == "3-5"){

echo "🌟 Basic Level";

}

elseif($age == "6-8"){

echo "📘 Intermediate Level";

}

elseif($age == "9-10"){

echo "🏆 Advanced Level";

}

else{

echo "⚠ Invalid Age Group";

}

?>

</div>

</section>

<section class="modules">

<?php

// BASIC LEVEL

if($age == "3-5"){

?>

<h3>
🌟 Basic Learning Modules (3-5 Years)
</h3>

<div class="card-container">

<div class="card">

<h4>
<a href="alphawithimg.php">
🔠 Alphabets
</a>
</h4>

<p>
Learn alphabets with images and voice.
</p>

</div>


<div class="card">

<h4>
<a href="numlearn.php">
🔢 Numbers
</a>
</h4>

<p>
Learn numbers and counting fun.
</p>

</div>

</div>

<?php

}

// INTERMEDIATE LEVEL

elseif($age == "6-8"){

?>

<h3>
📘 Intermediate Learning Modules (6-8 Years)
</h3>

<div class="card-container">

<div class="card">

<h4>
<a href="story.php">
📖 Stories
</a>
</h4>

<p>
Enjoy fun and moral stories.
</p>

</div>


<div class="card">

<h4>
<a href="Flowers.html">
🌷 Flowers
</a>
</h4>

<p>
Learn beautiful flowers and nature.
</p>

</div>


<div class="card">

<h4>
<a href="colours.php">
🌈 Colours
</a>
</h4>

<p>
Learn colourful objects and quiz.
</p>

</div>

</div>

<?php

}

// ADVANCED LEVEL

elseif($age == "9-10"){

?>

<h3>
🏆 Advanced Learning Modules (9-10 Years)
</h3>

<div class="card-container">

<div class="card">

<h4>
<a href="alphawithimg.php">
📘 Advanced English
</a>
</h4>

<p>
Improve English vocabulary skills.
</p>

</div>


<div class="card">

<h4>
<a href="numlearn.php">
🧮 Advanced Math
</a>
</h4>

<p>
Practice advanced mathematics.
</p>

</div>


<div class="card">

<h4>
<a href="story.php">
📚 Smart Stories
</a>
</h4>

<p>
Interactive learning stories.
</p>

</div>


<div class="card">

<h4>
<a href="Flowers.php">
🌺 Nature Science
</a>
</h4>

<p>
Explore science and nature learning.
</p>

</div>


<div class="card">

<h4>
<a href="colours.php">
🎨 Creative Activities
</a>
</h4>

<p>
Creative colour and quiz activities.
</p>

</div>

</div>

<?php

}

else{

?>

<h3>
⚠ Invalid Age Group Found
</h3>

<?php

}

?>

</section>

<footer>

2026 Kids Learning System 💖

</footer>

</body>
</html>