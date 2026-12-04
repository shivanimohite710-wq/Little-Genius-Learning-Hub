<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Alphabet Quiz | Kids Learning App</title>

<style>
body{
font-family:'Comic Sans MS',cursive;
background-color:#fff6fb;
color:#333;
text-align:center;
margin:0;
padding:0;
}

header{
background-color:#ffd6e0;
padding:20px;
border-bottom:4px solid #ff9ecf;
}

h1{
color:#ff69b4;
font-size:36px;
margin:0;
}

.quiz-container{
background-color:#d8f3dc;
border-radius:20px;
padding:30px;
width:85%;
max-width:500px;
margin:40px auto;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.question{
font-size:24px;
margin-bottom:20px;
}

.options button{
display:block;
background-color:#ffb6c1;
border:none;
border-radius:15px;
padding:12px;
margin:10px auto;
width:80%;
cursor:pointer;
font-size:18px;
transition:0.3s;
}

.options button:hover{
background-color:#ff85a1;
color:white;
}

#nextBtn{
background-color:#80ed99;
border:none;
padding:10px 25px;
border-radius:15px;
font-size:18px;
cursor:pointer;
margin-top:15px;
display:none;
}

#result{
font-size:22px;
margin-top:15px;
color:#ff69b4;
font-weight:bold;
}

footer{
background-color:#ffd6e0;
padding:15px;
margin-top:30px;
font-size:14px;
}

img{
width:90px;
margin:10px;
}
</style>
</head>

<body>

<header>
<h1>🎨 Alphabet Fun Quiz 🎈</h1>
</header>

<div class="quiz-container">
<img src="https://cdn-icons-png.flaticon.com/512/992/992700.png" alt="Cartoon">

<div class="question" id="question">Loading question...</div>

<div class="options" id="options"></div>

<div id="result"></div>

<button id="nextBtn" onclick="nextQuestion()">Next</button>
</div>

<footer>© 2025 Learn With Fun | All rights reserved 🌈</footer>

<script>

// Quiz Questions
const quizData = [
{ question:"Which letter comes after A?", options:["B","C","D","E"], answer:"B" },
{ question:"Which letter comes before D?", options:["B","C","E","F"], answer:"C" },
{ question:"What is the first letter of the alphabet?", options:["C","B","A","D"], answer:"A" },
{ question:"Which letter comes after E?", options:["D","F","H","G"], answer:"F" },
{ question:"Which is the last letter in the alphabet?", options:["X","Y","Z","A"], answer:"Z" }
];

let currentQuestion=0;
let score=0;

function loadQuestion(){

const questionData=quizData[currentQuestion];

document.getElementById("question").textContent=questionData.question;

const optionsContainer=document.getElementById("options");
optionsContainer.innerHTML="";

questionData.options.forEach(option=>{
const button=document.createElement("button");
button.textContent=option;
button.onclick=()=>checkAnswer(option);
optionsContainer.appendChild(button);
});

document.getElementById("result").textContent="";
document.getElementById("nextBtn").style.display="none";

}

function checkAnswer(selected){

const correct=quizData[currentQuestion].answer;
const result=document.getElementById("result");

if(selected===correct){

result.textContent="🎉 Correct! Great job!";
result.style.color="#2ecc71";
score++;

}else{

result.textContent=`❌ Oops! The correct answer is ${correct}`;   // FIXED LINE
result.style.color="#e74c3c";

}

document.getElementById("nextBtn").style.display="inline-block";

}

function nextQuestion(){

currentQuestion++;

if(currentQuestion<quizData.length){

loadQuestion();

}else{

document.getElementById("question").textContent="You finished! 🎊";  // FIXED LINE
document.getElementById("options").innerHTML="";
document.getElementById("result").textContent=`Your Score: ${score}/${quizData.length}`;
document.getElementById("nextBtn").style.display="none";

}

}

window.onload=loadQuestion;

</script>

</body>
</html>