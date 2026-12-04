<!DOCTYPE html>  
<html lang="en">  
<head>  
<meta charset="UTF-8">  
<meta name="viewport" content="width=device-width, initial-scale=1.0">  
<title>Kids Story Time</title>  

<style>  
body {  
    margin: 0;  
    font-family: 'Comic Sans MS', sans-serif;  
    background-color: #fff5fa;  
}  

header {  
    background-color: #ffb6c1;  
    padding: 20px 0;  
    text-align: center;  
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);  
    position: relative;  
}  

header h1 {  
    font-size: 40px;  
    color: #4b0082;  
}  

/* ✅ FIXED BACK & NEXT BUTTON POSITION */
.nav-buttons button {
    padding: 8px 12px;
    border-radius: 50%;
    border: none;
    background-color: #ff69b4;
    color: white;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
}

.nav-buttons {
    position: absolute;
    top: 50%;
    left: 0;
    width: 100%;
    transform: translateY(-50%);
    display: flex;
    justify-content: space-between;
    padding: 0 15px;
    box-sizing: border-box;
}

.nav-buttons button:hover {  
    background-color: #ff1493;  
}  

nav {  
    background-color: #ffe4e1;  
    display: flex;  
    justify-content: center;  
    gap: 30px;  
    padding: 10px;  
    font-size: 18px;  
    font-weight: bold;  
}  

nav a {  
    text-decoration: none;  
    color: #4b0082;  
}  

.hero {  
    text-align: center;  
    padding: 50px 20px;  
    background: linear-gradient(120deg, #fcd5ce, #d8f3dc);  
}  

.hero h2 {  
    color: #008080;  
    font-size: 36px;  
}  

.story-container {  
    padding: 40px;  
    display: flex;  
    flex-wrap: wrap;  
    justify-content: center;  
    gap: 30px;  
}  

.story-card {  
    width: 320px;  
    background: #ffffff;  
    border-radius: 20px;  
    padding: 20px;  
    text-align: center;  
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);  
}  

.story-card img {  
    width: 100%;  
    border-radius: 15px;  
}  

.story-card h3 {  
    color: #6a5acd;  
    font-size: 24px;  
}  

.story-text-box {  
    background: #fff0f6;  
    padding: 20px;  
    margin-top: 10px;  
    border-radius: 15px;  
    font-size: 16px;  
    color: #333;  
    text-align: left;  
    display: none;  
}  

.btn-read, .btn-stop {  
    margin-top: 12px;  
    padding: 10px 20px;  
    border-radius: 25px;  
    font-weight: bold;  
    cursor: pointer;  
    border: none;  
    font-size: 16px;  
}  

.btn-read {  
    background-color: #ff69b4;  
    color: white;  
}  

.btn-stop {  
    background-color: #ff4444;  
    color: white;  
}  

.sticker {  
    width: 80px;  
    position: absolute;  
}  

.sticker1 { top: 20px; left: 20px; }  
.sticker2 { bottom: 20px; right: 20px; }  

</style>  
</head>  

<body>  

<header>  
    <h1>📚 Kids Story Time 📚</h1>  

    <!-- ✅ FIXED NAV BUTTONS -->  
    <div class="nav-buttons">  
        <a href="module.php"><button>⬅</button></a>  
        <a href="Flowers.php"><button>➡</button></a>  
    </div>  
</header>  

<section class="hero">  
    <h2>Let’s Dive Into Magical Stories! ✨</h2>  
    <p>Read, Listen & Enjoy beautiful tales 🌈</p>  
</section>  

<section class="story-container">  

    <!-- STORY 1 -->  
    <div class="story-card">  
        <h3>🌟 The Brave Little Star</h3>  

        <button class="btn-read" onclick="readStory('story1')">Read Aloud 🎤</button>  
        <button class="btn-stop" onclick="stopStory()">Stop ❌</button>  

        <div class="story-text-box" id="story1">  
            Once upon a time in a quiet night sky, there lived a tiny little star.  
            The bigger stars laughed at him because he was small and dim.  
            <br><br>  
            But one night, a thick blanket of darkness covered the sky.  
            All the big stars were hidden.  
            Only the tiny star's soft glow remained.  
            <br><br>  
            His little light helped travelers find their way.  
            He learned that even small things can make a BIG difference.  
            🌟  
        </div>  
    </div>  

    <!-- STORY 2 -->  
    <div class="story-card">    
        <h3>🐰 Bunny Who Found a Rainbow</h3>  

        <button class="btn-read" onclick="readStory('story2')">Read Aloud 🎤</button>  
        <button class="btn-stop" onclick="stopStory()">Stop ❌</button>  

        <div class="story-text-box" id="story2">  
            A curious little bunny loved colors.  
            One day he saw a rainbow and excitedly followed it.  
            <br><br>  
            He hopped over hills, crossed rivers, and finally reached its end.  
            But instead of gold, he found new friends waiting for him!  
            <br><br>  
            He learned that true treasure is friendship. 🌈💕  
        </div>  
    </div>  

    <!-- STORY 3 -->  
    <div class="story-card">    
        <h3>🦁 Leo The Kind Lion</h3>  

        <button class="btn-read" onclick="readStory('story3')">Read Aloud 🎤</button>  
        <button class="btn-stop" onclick="stopStory()">Stop ❌</button>  

        <div class="story-text-box" id="story3">  
            Leo was a strong lion who thought strength meant being scary.  
            <br><br>  
            One day he saw a little bird hurt on the ground.  
            Leo gently helped the bird heal.  
            <br><br>  
            All animals thanked him.  
            He learned kindness is the REAL strength. 💛  
        </div>  
    </div>  

</section>  

<script>  
let indianVoice = null;  
speechSynthesis.onvoiceschanged = loadVoices;  

function loadVoices() {  
    let voices = speechSynthesis.getVoices();  
    indianVoice = voices.find(v => v.lang === "en-IN") || voices.find(v => v.lang.includes("en"));  
}  

function readStory(id) {  
    stopStory();  
    let text = document.getElementById(id).innerText;  
    document.getElementById(id).style.display = "block";  

    let speech = new SpeechSynthesisUtterance(text);  
    speech.rate = 1;  
    speech.pitch = 1;  
    speech.voice = indianVoice;  
    window.speechSynthesis.speak(speech);  
}  

function stopStory() {  
    window.speechSynthesis.cancel();  
}  
</script>  

</body>  
</html>