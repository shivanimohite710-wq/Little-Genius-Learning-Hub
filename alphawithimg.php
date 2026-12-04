
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Kids Learning System - Image Quiz</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    font-family:'Comic Sans MS',cursive;
    background:#fff8e1;
    margin:0;
    padding:0;
    text-align:center;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#ff9800;
    padding:10px 20px;
}

h1{
    color:white;
    margin:0;
}

h2{
    color:#ff5722;
    margin-top:20px;
}

.alphabet-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin:30px;
}

.card{
    background:#fff3e0;
    border-radius:20px;
    padding:20px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
    transition:0.3s;
    cursor:pointer;
}

.card:hover{
    transform:scale(1.05);
    background:#ffe0b2;
}

img{
    width:120px;
    height:120px;
    border-radius:15px;
    object-fit:cover;
}

.letter{
    font-size:2.5em;
    color:#ff5722;
    margin-top:10px;
}

.word{
    font-size:1.3em;
    color:#4e342e;
}

button{
    margin:8px 5px;
    padding:10px 15px;
    background:#ff9800;
    border:none;
    border-radius:10px;
    color:white;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#f57c00;
}

.quiz-container{
    display:flex;
    justify-content:center;
    align-items:flex-start;
    gap:30px;
    margin-top:20px;
    flex-wrap:wrap;
}

.quiz-box{
    background:#d8f3dc;
    border-radius:20px;
    padding:30px;
    width:320px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.options button{
    display:block;
    width:80%;
    margin:10px auto;
    font-size:18px;
    padding:10px;
    border-radius:15px;
    background-color:#ffb6c1;
    transition:0.3s;
}

.options button:hover{
    background-color:#ff85a1;
    color:white;
}

#iResult{
    font-size:20px;
    margin-top:10px;
    font-weight:bold;
}

#scoreBox{
    font-size:28px;
    color:#ff5722;
    margin-top:20px;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="header">
    <a href="module.php"><button>⬅</button></a>

    <h1>Learn Alphabets with Pictures & Voice</h1>

    <a href="numlearn.php"><button>➡</button></a>
</div>

<!-- Alphabet Cards -->

<div class="alphabet-grid">

<?php

$alphabets = [

"A"=>["Apple","apple.jpeg"],
"B"=>["Ball","ball.jpg"],
"C"=>["Cat","Cat.jpeg"],
"D"=>["Dog","Dog.jpeg"],

"E"=>["Elephant","https://upload.wikimedia.org/wikipedia/commons/3/37/African_Bush_Elephant.jpg"],

"F"=>["Fish","fish.jpeg"],
"G"=>["Goat","Goat.jpeg"],
"H"=>["Hat","Hat.jpeg"],

"I"=>["Ice Cream","Ice-cream.jpeg"],
"J"=>["Juice","Juice.jpeg"],
"K"=>["Kite","kite.jpeg"],

"L"=>["Lion","https://upload.wikimedia.org/wikipedia/commons/7/73/Lion_waiting_in_Namibia.jpg"],

"M"=>["Monkey","Monkey.jpeg"],
"N"=>["Nest","Nest.jpeg"],

"O"=>["Orange","https://upload.wikimedia.org/wikipedia/commons/c/c4/Orange-Fruit-Pieces.jpg"],

"P"=>["Parrot","parrot.jpeg"],
"Q"=>["Queen","queen.jpeg"],
"R"=>["Rabbit","rabbit.webp"],

"S"=>["Sun","sun.jpeg"],
"T"=>["Tiger","Tiger.jpeg"],
"U"=>["Umbrella","umbrella.jpeg"],

"V"=>["Van","van.png"],
"W"=>["Watch","watch.jpeg"],
"X"=>["Xylophone","xylophone.jpeg"],

"Y"=>["Yak","yak.jpeg"],
"Z"=>["Zebra","zebra.jpeg"]

];

foreach($alphabets as $letter=>$data){

    $word=$data[0];
    $image=$data[1];

    echo "
    <div class='card' onclick=\"speak('$letter for $word')\">

        <img src='$image'>

        <div class='letter'>$letter</div>

        <div class='word'>$word</div>

    </div>
    ";

}

?>

</div>

<!-- Score -->

<div id="scoreBox">
    Score : <span id="score">0</span>
</div>

<!-- Quiz Start Button -->

<div style="margin-top:20px;">
    <button onclick="startImageQuiz()">Start Image Quiz</button>
</div>

<!-- Quiz Box -->

<div class="quiz-container">

    <div class="quiz-box" id="imageQuiz" style="display:none;">

        <img id="quizImage" width="150">

        <br><br>

        <div class="options" id="iOptions"></div>

        <div id="iResult"></div>

        <button id="iNextBtn" onclick="nextImage()">
            Next
        </button>

    </div>

</div>

<script>

// User Data

let userData = {
    imageAttempts:{}
};

// Score

let score = 0;

// Quiz Variables

let iIndex = 0;
let iQuiz = [];
let answered = false;
let quizFinished = false;

// Voice Function

function speak(text){

    let s = new SpeechSynthesisUtterance(text);

    s.lang='en-US';
    s.rate=0.9;
    s.pitch=1;

    window.speechSynthesis.speak(s);
}

// Start Quiz

function startImageQuiz(){

    iIndex = 0;
    iQuiz = [];
    score = 0;
    answered = false;
    quizFinished = false;

    document.getElementById("score").textContent = score;

    const alph = <?php echo json_encode($alphabets); ?>;

    const keys = Object.keys(alph);

    while(iQuiz.length < 10){

        let letter =
        keys[Math.floor(Math.random()*keys.length)];

        if(!iQuiz.find(q => q.letter === letter)){

            let options = [alph[letter][0]];

            while(options.length < 4){

                let optLetter =
                keys[Math.floor(Math.random()*keys.length)];

                let optWord = alph[optLetter][0];

                if(!options.includes(optWord)){

                    options.push(optWord);
                }
            }

            options.sort(() => Math.random()-0.5);

            iQuiz.push({

                letter:letter,
                word:alph[letter][0],
                img:alph[letter][1],
                options:options

            });
        }
    }

    document.getElementById("imageQuiz").style.display="block";

    loadImageQuiz();
}

// Load Quiz

function loadImageQuiz(){

    let q = iQuiz[iIndex];

    answered = false;

    document.getElementById("quizImage").src = q.img;

    document.getElementById("iOptions").innerHTML = "";

    q.options.forEach(opt => {

        document.getElementById("iOptions").innerHTML +=

        `<button onclick="checkImage('${opt}')">
            ${opt}
        </button>`;

    });

    document.getElementById("iResult").textContent="";

    document.getElementById("iNextBtn").style.display="none";
}

// Check Answer

function checkImage(ans){

    // Prevent multiple answers

    if(answered || quizFinished){
        return;
    }

    answered = true;

    let correct = iQuiz[iIndex].word;

    if(!userData.imageAttempts[correct]){

        userData.imageAttempts[correct] = {

            correct:0,
            wrong:0
        };
    }

    if(ans === correct){

        userData.imageAttempts[correct].correct++;

        score += 10;

        document.getElementById("score").textContent = score;

        document.getElementById("iResult").textContent =
        "✅ Correct! +10 Marks";

        speak("Correct Answer");

    }
    else{

        userData.imageAttempts[correct].wrong++;

        document.getElementById("iResult").textContent =
        `❌ Wrong! Correct Answer is ${correct}`;

        speak("Wrong Answer");
    }

    document.getElementById("iNextBtn").style.display =
    "inline-block";
}

// Next Question

function nextImage(){

    if(!answered || quizFinished){
        return;
    }

    iIndex++;

    if(iIndex < iQuiz.length){

        loadImageQuiz();

    }
    else{

        quizFinished = true;

        document.getElementById("iOptions").innerHTML = "";

        document.getElementById("iResult").innerHTML =

        `🎉 Quiz Finished! <br><br>
        Final Score : ${score} / 100`;

        document.getElementById("iNextBtn").style.display =
        "none";

        speak("Quiz Finished");

        // Save Score in Database

        fetch("save_score.php",{

            method:"POST",

            headers:{
                "Content-Type":"application/x-www-form-urlencoded"
            },

            body:"score="+score+
                 "&total_questions=10"+
                 "&quiz_name=Image Quiz"

        })

        .then(response => response.text())

        .then(data => {

            alert(data);

        })

        .catch(error => {

            alert("Error saving score: " + error);

        });

    }
}

</script>

</body>
</html>
