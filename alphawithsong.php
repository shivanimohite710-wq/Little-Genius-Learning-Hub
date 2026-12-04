<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Learn Alphabets | Kids Learning System</title>
<style>
  body {
    font-family: 'Comic Sans MS', sans-serif;
    margin: 0;
    background-color: #fff5fa;
    color: #333;
  }
  header {
    background-color: #ffb6c1;
    padding: 15px 0;
    text-align: center;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
  }
  header h1 {
    color: #4b0082;
    font-size: 36px;
  }
  nav {
    background-color: #ffe4e1;
    display: flex;
    justify-content: center;
    gap: 30px;
    padding: 10px 0;
  }
  nav a {
    text-decoration: none;
    color: #4b0082;
    font-weight: bold;
  }
  nav a:hover {
    color: #ff1493;
  }
  .alphabet-section {
    background: linear-gradient(120deg, #fcd5ce, #d8f3dc);
    text-align: center;
    padding: 50px 20px;
  }
  .alphabet-section h2 {
    color: #008080;
    font-size: 32px;
    margin-bottom: 10px;
  }
  .alphabet-section p {
    font-size: 18px;
    color: #444;
    max-width: 800px;
    margin: 0 auto 40px;
  }
  .alphabet-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(60px, 1fr));
    gap: 15px;
    max-width: 700px;
    margin: 0 auto;
  }
  .alphabet {
    background-color: #fff;
    border: 3px solid #ffd6d6;
    border-radius: 15px;
    font-size: 28px;
    padding: 20px;
    color: #ff1493;
    cursor: pointer;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.2s, background-color 0.2s;
  }
  .alphabet:hover {
    background-color: #ffebf0;
    transform: scale(1.1);
  }
  .cartoon {
    display: flex;
    justify-content: center;
    margin: 40px 0;
  }
  .cartoon img {
    width: 220px;
    border-radius: 20px;
  }
  footer {
    background-color: #ffb6c1;
    padding: 15px;
    text-align: center;
    font-size: 14px;
  }
</style>
</head>
<body>

<header>
  <h1>🌈 Kids Learning System 🌈</h1>
</header>


<section class="alphabet-section">
  <h2>🔤 Learn Alphabets</h2>
  <p>
    Tap on any letter below to hear how it sounds!  
    Learning alphabets becomes fun when it talks to you 💬🎶
  </p>

  <div class="alphabet-grid">
    <!-- Alphabets A–Z -->
    <button class="alphabet" onclick="speak('A for Apple')">A</button>
    <button class="alphabet" onclick="speak('B for Ball')">B</button>
    <button class="alphabet" onclick="speak('C for Cat')">C</button>
    <button class="alphabet" onclick="speak('D for Dog')">D</button>
    <button class="alphabet" onclick="speak('E for Elephant')">E</button>
    <button class="alphabet" onclick="speak('F for Fish')">F</button>
    <button class="alphabet" onclick="speak('G for Grapes')">G</button>
    <button class="alphabet" onclick="speak('H for Hat')">H</button>
    <button class="alphabet" onclick="speak('I for Ice cream')">I</button>
    <button class="alphabet" onclick="speak('J for Joker')">J</button>
    <button class="alphabet" onclick="speak('K for Kite')">K</button>
    <button class="alphabet" onclick="speak('L for Lion')">L</button>
    <button class="alphabet" onclick="speak('M for Mango')">M</button>
    <button class="alphabet" onclick="speak('N for Nest')">N</button>
    <button class="alphabet" onclick="speak('O for Orange')">O</button>
    <button class="alphabet" onclick="speak('P for Parrot')">P</button>
    <button class="alphabet" onclick="speak('Q for Queen')">Q</button>
    <button class="alphabet" onclick="speak('R for Rabbit')">R</button>
    <button class="alphabet" onclick="speak('S for Sun')">S</button>
    <button class="alphabet" onclick="speak('T for Tiger')">T</button>
    <button class="alphabet" onclick="speak('U for Umbrella')">U</button>
    <button class="alphabet" onclick="speak('V for Van')">V</button>
    <button class="alphabet" onclick="speak('W for Watch')">W</button>
    <button class="alphabet" onclick="speak('X for Xylophone')">X</button>
    <button class="alphabet" onclick="speak('Y for Yak')">Y</button>
    <button class="alphabet" onclick="speak('Z for Zebra')">Z</button>
  </div>

  <div class="cartoon">
    <img src="https://cdn.pixabay.com/photo/2014/04/03/00/42/children-309330_960_720.png" alt="Kids Learning">
  </div>
</section>

<footer>
  2025 Kids Learning System | Designed with Love for Little Learners 💖
</footer>

<script>
  function speak(text) {
    let utterance = new SpeechSynthesisUtterance(text);
    utterance.pitch = 1;
    utterance.rate = 0.9;
    utterance.voice = speechSynthesis.getVoices().find(voice => voice.name.includes('Google'));
    speechSynthesis.speak(utterance);
  }
</script>

</body>
</html>