<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kids Flower Learning</title>

<style>
body {
    margin: 0;
    font-family: 'Comic Sans MS', cursive;
    background: linear-gradient(to right, #ff9a9e, #fad0c4);
    text-align: center;
    animation: bgmove 10s infinite alternate;
}

@keyframes bgmove {
    0% { background: linear-gradient(to right, #ff9a9e, #fad0c4); }
    100% { background: linear-gradient(to right, #a18cd1, #fbc2eb); }
}

/* HEADER FIXED */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 25px;
    background: rgba(255,255,255,0.3);
    backdrop-filter: blur(5px);
}

.header h1 {
    flex: 1;
    text-align: center;
    margin: 0;
    color: white;
    font-size: 22px;
    animation: bounce 1s infinite alternate;
}

@keyframes bounce {
    from { transform: translateY(0); }
    to { transform: translateY(-5px); }
}

.header button {
    padding: 10px 15px;
    border-radius: 50%;
    font-size: 18px;
    border: none;
    cursor: pointer;
    background: #ff4081;
    color: white;
}

.header button:hover {
    background: #e91e63;
}

.score {
    font-size: 22px;
    color: yellow;
    font-weight: bold;
}

.container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    padding: 20px;
}

.card {
    background: white;
    border-radius: 20px;
    padding: 12px;
    width: 200px;
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.1) rotate(2deg);
}

.card img {
    width: 150px;
    height: 150px;
    border-radius: 15px;
    cursor: pointer;
}

.name {
    font-size: 20px;
    color: #4CAF50;
    margin: 10px 0;
}

button {
    padding: 8px 12px;
    border: none;
    border-radius: 15px;
    background: #ff4081;
    color: white;
    cursor: pointer;
    margin: 5px;
    font-size: 14px;
}

button:hover {
    background: #e91e63;
}

/* QUIZ */
.quiz-box {
    background:pink;
    padding: 20px;
    margin: 20px;
    border-radius: 20px;
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
}

.options button {
    display: block;
    margin: 10px auto;
    width: 200px;
    font-size: 18px;
}

.options button.correct {
    background-color: #4CAF50 !important;
}

.options button.wrong {
    background-color: #f44336 !important;
}

/* POPUPS */
.popup {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: yellow;
    padding: 20px 40px;
    border-radius: 20px;
    font-size: 24px;
    font-weight: bold;
    border: 4px solid red;
    z-index: 100;
}

.factPopup {
    display:none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 20px;
    border-radius: 15px;
    font-size: 20px;
    border: 4px solid #ff4081;
    z-index: 200;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <a href="module.php"><button>⬅</button></a>
    <h1>🌸 Learn Flowers 🌸</h1>
    <a href="colours.php"><button>➡</button></a>
</div>

<div class="score">Score: <span id="score">0</span> ⭐</div>

<div class="container" id="flowerContainer"></div>

<div class="quiz-box">
    <h2>🎮 Flower Quiz Challenge</h2>
    <p id="quizQuestion"></p>
    <img id="quizImage" width="160" style="border-radius:15px;"><br><br>
    <div class="options" id="quizOptions"></div>
    <button onclick="nextQuestion()">Next Question ➡</button>
</div>

<div id="factPopup" class="factPopup">
    <p id="factText"></p>
    <button onclick="closeFact()">Close</button>
</div>

<script>

/* ✅ FULL FLOWERS LIST (ALL RESTORED) */
const flowers = [
{name:"Rose", image:"Rose.jpeg", fact:"Rose is a symbol of love."},
{name:"Lily", image:"Lily.jpeg", fact:"Lily means purity and beauty."},
{name:"Hibiscus", image:"Hibiscus.jpeg", fact:"Hibiscus can be used for tea."},
{name:"Marigold", image:"Marigold.jpeg", fact:"Bright yellow sunshine flower."},
{name:"Sunflower", image:"Sunflower.jpeg", fact:"Follows the sun."},
{name:"Lotus", image:"Lotus.jpeg", fact:"Grows in mud but blooms clean."},
{name:"Tulip", image:"Tulip.jpeg", fact:"Blooms in spring."},
{name:"Jasmine", image:"Jasmine.jpeg", fact:"Smells sweet and used in perfume."},
{name:"Daisy", image:"Daisy.jpeg", fact:"Closes petals at night."},
{name:"Orchid", image:"Orchid.jpeg", fact:"Can grow on trees."},
{name:"Bluebell", image:"Bluebell.jpeg", fact:"Tiny blue bell-shaped flowers."},
{name:"Chrysanthemum", image:"Chrysanthemum.jpeg", fact:"Comes in many colors."}
];

let score = 0;

/* SPEECH */
function speak(text){
    window.speechSynthesis.cancel();
    let s = new SpeechSynthesisUtterance(text);
    s.rate = 0.7;
    window.speechSynthesis.speak(s);
}

/* FLOWER CARDS */
const container = document.getElementById("flowerContainer");

flowers.forEach(f=>{
    let card=document.createElement("div");
    card.className="card";
    card.innerHTML=`
        <img src="${f.image}" onclick="speak('${f.name}')">
        <div class="name">${f.name}</div>
        <button onclick="showFact('${f.fact}')">📘 Fact</button>
    `;
    container.appendChild(card);
});

function showFact(text){
    document.getElementById("factText").innerText=text;
    document.getElementById("factPopup").style.display="block";
}

function closeFact(){
    document.getElementById("factPopup").style.display="none";
}

/* QUIZ */
let currentFlower={};
let answered=false;

function generateQuestion(){
    answered=false;

    currentFlower = flowers[Math.floor(Math.random()*flowers.length)];

    document.getElementById("quizImage").src=currentFlower.image;
    document.getElementById("quizQuestion").innerText="What flower is this?";
    speak("What flower is this?");

    let options=[currentFlower];

    while(options.length<4){
        let r=flowers[Math.floor(Math.random()*flowers.length)];
        if(!options.includes(r)) options.push(r);
    }

    options.sort(()=>Math.random()-0.5);

    let div=document.getElementById("quizOptions");
    div.innerHTML="";

    options.forEach(o=>{
        let btn=document.createElement("button");
        btn.innerText=o.name;
        btn.onclick=()=>check(btn,o.name);
        div.appendChild(btn);
    });
}

function check(btn,ans){
    if(answered) return;
    answered=true;

    let buttons=document.querySelectorAll("#quizOptions button");

    buttons.forEach(b=>{
        if(b.innerText===currentFlower.name) b.classList.add("correct");
        else b.classList.add("wrong");
        b.disabled=true;
    });

    if(ans===currentFlower.name){
        score+=10;
        document.getElementById("score").innerText=score;
        speak("Correct!");
    } else {
        speak("Wrong!");
    }
}

function nextQuestion(){
    generateQuestion();
}

generateQuestion();

</script>

</body>
</html>