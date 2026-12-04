<!DOCTYPE html>
<html>
<head>
<title>Kids Color Learning</title>

<style>
body{
  font-family: Arial;
  text-align:center;
  background:linear-gradient(to right,#ffeaa7,#fab1a0);
}

h1{color:#2d3436;}

/* ✅ HEADER FIXED */
.header {
  position: relative;
  padding: 15px;
}

.header .nav {
  position: absolute;
  top: 50%;
  width: 100%;
  display: flex;
  justify-content: space-between;
  transform: translateY(-50%);
  padding: 0 15px;
  box-sizing: border-box;
}

.header button{
  padding:10px 15px;
  border:none;
  border-radius:50%;
  background:#0984e3;
  color:white;
  font-size:16px;
  cursor:pointer;
}

.header button:hover{
  background:#74b9ff;
}

.container{
  display:grid;
  grid-template-columns:repeat(5,120px);
  gap:20px;
  justify-content:center;
  margin-top:30px;
}

.color-box{
  width:120px;height:120px;border-radius:15px;cursor:pointer;
  transition:transform 0.3s;
  display:flex;flex-direction:column;
  align-items:center;justify-content:center;
  font-weight:bold;color:white;font-size:18px;
}

.color-box:hover{transform:scale(1.2) rotate(5deg);}

.color-name{
  margin-top:5px;
  font-size:14px;
  font-weight:bold;
  color:black;
}

.quiz{
  margin-top:50px;
  padding:20px;
  background:white;
  border-radius:10px;
  width:400px;
  margin-left:auto;
  margin-right:auto;
}

button{
  padding:10px 20px;
  margin:5px;
  border:none;
  border-radius:8px;
  background:#0984e3;
  color:white;
  font-size:16px;
  cursor:pointer;
}

button:hover{background:#74b9ff;}

#quizColor{
  width:150px;
  height:150px;
  margin:auto;
  border-radius:15px;
  margin-bottom:15px;
  animation:bounce 1s infinite alternate;
}

@keyframes bounce{
  from{transform:translateY(0);}
  to{transform:translateY(-15px);}
}
</style>
</head>

<body>

<!-- ✅ FIXED HEADER -->
<div class="header">

  <div class="nav">
    <a href="module.php"><button>⬅</button></a>
    <a href="home.php"><button>➡</button></a>
  </div>

  <h1>🌈 Kids Color Learning 🎨</h1>

</div>

<p>Click a color to hear its name!</p>

<div class="container" id="colorContainer"></div>

<div class="quiz">
<h2>🎮 Color Quiz</h2>

<p><b>Question: <span id="qno">1</span>/10</b></p>
<p><b>Score: <span id="score">0</span></b></p>
<p><b>Time Left: <span id="timer">30</span>s</b></p>

<p><b>What color is this?</b></p>
<div id="quizColor"></div>
<div id="options"></div>
<p id="result"></p>

<button onclick="generateQuiz()">Next Question</button>
</div>

<script>

// Colors
const colors=[
{name:"Red",value:"red",icon:"🍎"},
{name:"Blue",value:"blue",icon:"🦋"},
{name:"Green",value:"green",icon:"🌿"},
{name:"Yellow",value:"yellow",icon:"🌞"},
{name:"Orange",value:"orange",icon:"🍊"},
{name:"Purple",value:"purple",icon:"🍇"},
{name:"Pink",value:"pink",icon:"🌸"},
{name:"Brown",value:"brown",icon:"🐻"},
{name:"Black",value:"black",icon:"⚫"},
{name:"White",value:"white",icon:"⚪"},
{name:"Cyan",value:"cyan",icon:"💧"},
{name:"Magenta",value:"magenta",icon:"💖"},
{name:"Gold",value:"gold",icon:"⭐"},
{name:"Lime",value:"lime",icon:"🍏"},
{name:"Navy",value:"navy",icon:"🌊"}
];

// Boxes
const container=document.getElementById("colorContainer");

colors.forEach(c=>{
  const div=document.createElement("div");
  div.className="color-box";
  div.style.background=c.value;
  div.innerHTML=`<span style="font-size:40px">${c.icon}</span>
  <div class="color-name">${c.name}</div>`;
  div.onclick=()=>speakColor(c.name);
  container.appendChild(div);
});

function speakColor(color){
  speechSynthesis.speak(new SpeechSynthesisUtterance("This is "+color+" color"));
}

// Quiz
let currentColor;
let score=0;
let questionCount=0;
const maxQuestions=10;

let timeLeft=30;
let timerInterval;

function startTimer(){
  clearInterval(timerInterval);
  timeLeft=30;
  document.getElementById("timer").innerText=timeLeft;

  timerInterval=setInterval(()=>{
    timeLeft--;
    document.getElementById("timer").innerText=timeLeft;

    if(timeLeft<=0){
      clearInterval(timerInterval);
      document.getElementById("result").innerHTML="⏰ Time's Up!";
      setTimeout(generateQuiz,1000);
    }
  },1000);
}

function generateQuiz(){

  if(questionCount>=maxQuestions){
    document.getElementById("quizColor").style.display="none";
    document.getElementById("options").innerHTML="";
    document.getElementById("result").innerHTML=
    "🎉 Quiz Finished! Score: "+score+"/"+maxQuestions;
    return;
  }

  questionCount++;
  document.getElementById("qno").innerText=questionCount;

  currentColor=colors[Math.floor(Math.random()*colors.length)];
  document.getElementById("quizColor").style.background=currentColor.value;

  let options=new Set([currentColor.name]);

  while(options.size<4){
    options.add(colors[Math.floor(Math.random()*colors.length)].name);
  }

  let arr=[...options].sort(()=>Math.random()-0.5);

  document.getElementById("options").innerHTML=
  arr.map(o=>`<button onclick="checkAnswer('${o}')">${o}</button>`).join("");

  startTimer();
}

function checkAnswer(ans){
  clearInterval(timerInterval);

  if(ans===currentColor.name){
    score++;
    document.getElementById("result").innerHTML="✅ Correct!";
  }else{
    document.getElementById("result").innerHTML="❌ Wrong!";
  }

  document.getElementById("score").innerText=score;
  setTimeout(generateQuiz,1000);
}

generateQuiz();

</script>

</body>
</html>