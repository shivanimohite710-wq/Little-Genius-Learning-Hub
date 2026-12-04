
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title> Fruits Learning</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:linear-gradient(135deg,#ffe0b2,#ffccbc,#f8bbd0);
    min-height:100vh;
}

/* HEADER */

header{
    background:linear-gradient(to right,#ff5722,#ff9800);
    color:white;
    text-align:center;
    padding:20px;
    font-size:38px;
    font-weight:bold;
    box-shadow:0px 4px 10px rgba(0,0,0,0.3);
    animation:slideDown 1s ease;
}

@keyframes slideDown{
    from{
        transform:translateY(-100px);
        opacity:0;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}

/* FRUIT CONTAINER */

.container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:25px;
    padding:30px;
}

/* CARD */

.card{
    width:220px;
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0px 5px 15px rgba(0,0,0,0.2);
    transition:0.4s;
    animation:fadeIn 1s ease;
}

.card:hover{
    transform:translateY(-10px) scale(1.05);
}

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

.card h2{
    text-align:center;
    color:#ff5722;
    margin-top:10px;
}

.card p{
    text-align:center;
    padding:10px;
    color:#444;
}

/* BUTTON */

button{
    background:linear-gradient(to right,#ff5722,#ff9800);
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:30px;
    cursor:pointer;
    margin:10px;
    font-size:15px;
    transition:0.3s;
}

button:hover{
    transform:scale(1.1);
}

/* QUIZ */

.quiz{
    width:85%;
    max-width:700px;
    background:white;
    margin:40px auto;
    padding:30px;
    border-radius:20px;
    box-shadow:0px 5px 15px rgba(0,0,0,0.2);
    text-align:center;
}

.quiz h2{
    color:#ff5722;
    margin-bottom:20px;
}

#question{
    font-size:24px;
    margin-bottom:20px;
}

#result{
    font-size:22px;
    margin-top:20px;
    font-weight:bold;
}

#scoreBox{
    margin-top:20px;
    font-size:24px;
    color:#ff5722;
    font-weight:bold;
}

/* FOOTER */

footer{
    background:#ff5722;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:30px;
    font-size:18px;
}

/* ANIMATION */

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

</style>

</head>

<body>

<header>
🍓 Little Geniuses - Fruits Learning Hub 🍍
</header>

<!-- FRUITS SECTION -->

<div class="container">

<!-- APPLE -->

<div class="card">
<img src="https://upload.wikimedia.org/wikipedia/commons/1/15/Red_Apple.jpg">

<h2>🍎 Apple</h2>

<p>Apple is red and healthy.</p>

<center>
<button onclick="speak('Apple')">🔊 Hear Name</button>
</center>

</div>

<!-- BANANA -->

<div class="card">
<img src="https://upload.wikimedia.org/wikipedia/commons/8/8a/Banana-Single.jpg">

<h2>🍌 Banana</h2>

<p>Banana is yellow and sweet.</p>

<center>
<button onclick="speak('Banana')">🔊 Hear Name</button>
</center>

</div>

<!-- MANGO -->

<div class="card">
<img src="https://upload.wikimedia.org/wikipedia/commons/9/90/Hapus_Mango.jpg">

<h2>🥭 Mango</h2>

<p>Mango is the king of fruits.</p>

<center>
<button onclick="speak('Mango')">🔊 Hear Name</button>
</center>

</div>

<!-- ORANGE -->

<div class="card">
<img src="https://upload.wikimedia.org/wikipedia/commons/c/c4/Orange-Fruit-Pieces.jpg">

<h2>🍊 Orange</h2>

<p>Orange is rich in Vitamin C.</p>

<center>
<button onclick="speak('Orange')">🔊 Hear Name</button>
</center>

</div>

<!-- GRAPES -->

<div class="card">
<img src="https://upload.wikimedia.org/wikipedia/commons/b/bb/Table_grapes_on_white.jpg">

<h2>🍇 Grapes</h2>

<p>Grapes grow in bunches.</p>

<center>
<button onclick="speak('Grapes')">🔊 Hear Name</button>
</center>

</div>

<!-- STRAWBERRY -->

<div class="card">
<img src="https://upload.wikimedia.org/wikipedia/commons/2/29/PerfectStrawberry.jpg">

<h2>🍓 Strawberry</h2>

<p>Strawberry is sweet and tasty.</p>

<center>
<button onclick="speak('Strawberry')">🔊 Hear Name</button>
</center>

</div>

<!-- WATERMELON -->

<div class="card">
<img src="watermeon.jpg">

<h2>🍉 Watermelon</h2>

<p>Watermelon is juicy in summer.</p>

<center>
<button onclick="speak('Watermelon')">🔊 Hear Name</button>
</center>

</div>

<!-- LEMON -->

<div class="card">
<img src="Lemon.jpeg">

<h2>🍋 Lemon</h2>

<p>Lemon tastes sour.</p>

<center>
<button onclick="speak('Lemon')">🔊 Hear Name</button>
</center>

</div>

<!-- PEAR -->

<div class="card">
<img src="Pear.jpeg">

<h2>🍐 Pear</h2>

<p>Pear is soft and juicy.</p>

<center>
<button onclick="speak('Pear')">🔊 Hear Name</button>
</center>

</div>

<!-- CHERRY -->

<div class="card">
<img src="https://upload.wikimedia.org/wikipedia/commons/b/bb/Cherry_Stella444.jpg">

<h2>🍒 Cherry</h2>

<p>Cherry is small and red.</p>

<center>
<button onclick="speak('Cherry')">🔊 Hear Name</button>
</center>

</div>

</div>

<!-- QUIZ -->

<div class="quiz">

<h2>🎯 Fruits Quiz</h2>

<h3 id="question"></h3>

<div id="options"></div>

<h2 id="result"></h2>

<div id="scoreBox">
⭐ Score: <span id="score">0</span>/10
</div>

</div>

<footer>
✨ Fun Learning for Kids ✨
</footer>

<script>

/* SPEAK FUNCTION */

function speak(text){

let speech = new SpeechSynthesisUtterance(text);

speech.rate = 0.9;
speech.pitch = 1;

speechSynthesis.speak(speech);

}

/* QUIZ DATA */

const quizData = [

{
question:"Which fruit is yellow?",
options:["Apple","Banana","Orange"],
answer:"Banana"
},

{
question:"Which fruit is called king of fruits?",
options:["Mango","Apple","Lemon"],
answer:"Mango"
},

{
question:"Which fruit is red?",
options:["Apple","Pear","Banana"],
answer:"Apple"
},

{
question:"Which fruit tastes sour?",
options:["Lemon","Cherry","Grapes"],
answer:"Lemon"
},

{
question:"Which fruit grows in bunches?",
options:["Grapes","Apple","Pear"],
answer:"Grapes"
},

{
question:"Which fruit is juicy in summer?",
options:["Watermelon","Lemon","Apple"],
answer:"Watermelon"
},

{
question:"Which fruit is rich in Vitamin C?",
options:["Orange","Banana","Cherry"],
answer:"Orange"
},

{
question:"Which fruit is small and red?",
options:["Cherry","Mango","Pear"],
answer:"Cherry"
},

{
question:"Which fruit is soft and juicy?",
options:["Pear","Banana","Lemon"],
answer:"Pear"
},

{
question:"Which fruit is sweet and tasty?",
options:["Strawberry","Apple","Orange"],
answer:"Strawberry"
}

];

let currentQuestion = 0;
let score = 0;

/* LOAD QUESTION */

function loadQuestion(){

let q = quizData[currentQuestion];

document.getElementById("question").innerHTML =
(currentQuestion + 1) + ". " + q.question;

speak(q.question);

let optionsHTML = "";

q.options.forEach(option => {

optionsHTML += `
<button onclick="checkAnswer('${option}')">
${option}
</button>
`;

});

document.getElementById("options").innerHTML = optionsHTML;

}

/* CHECK ANSWER */

function checkAnswer(selected){

let correct = quizData[currentQuestion].answer;

if(selected === correct){

document.getElementById("result").innerHTML =
"✅ Correct Answer!";

speak("Correct Answer");

score++;

}
else{

document.getElementById("result").innerHTML =
"❌ Wrong Answer! Correct Answer is " + correct;

speak("Wrong Answer. Correct Answer is " + correct);

}

document.getElementById("score").innerHTML = score;

currentQuestion++;

setTimeout(() => {

document.getElementById("result").innerHTML = "";

if(currentQuestion < quizData.length){

loadQuestion();

}
else{

document.getElementById("question").innerHTML =
"🎉 Quiz Completed!";

document.getElementById("options").innerHTML = "";

document.getElementById("result").innerHTML =
"🏆 Final Score: " + score + "/10";

speak("Quiz Completed. Your final score is " + score);

}

},2000);

}

/* START QUIZ */

loadQuestion();

</script>

</body>

</html>
