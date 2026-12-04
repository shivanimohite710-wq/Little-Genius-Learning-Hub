
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kids Color Learning</title>

<style>
body {
    font-family: Arial;
    text-align: center;
    background: linear-gradient(to right,#ffeaa7,#fab1a0);
    margin: 0;
}

h1 {
    color: #2d3436;
}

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

.header button {
    padding: 10px 15px;
    border: none;
    border-radius: 50%;
    background: #0984e3;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

.header button:hover {
    background: #74b9ff;
}

.container {
    display: grid;
    grid-template-columns: repeat(auto-fit,120px);
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
    padding: 10px;
}

.color-box {
    width: 120px;
    height: 120px;
    border-radius: 15px;
    cursor: pointer;
    transition: transform 0.3s;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: white;
    font-size: 18px;
}

.color-box:hover {
    transform: scale(1.2) rotate(5deg);
}

.color-name {
    margin-top: 5px;
    font-size: 14px;
    font-weight: bold;
    color: black;
}

.quiz {
    margin: 50px auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    width: 400px;
    max-width: calc(100% - 60px);
    box-sizing: border-box;
}

button {
    padding: 10px 20px;
    margin: 5px;
    border: none;
    border-radius: 8px;
    background: #0984e3;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #74b9ff;
}

button:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

#quizColor {
    width: 150px;
    height: 150px;
    margin: auto auto 15px;
    border-radius: 15px;
    animation: bounce 1s infinite alternate;
}

@keyframes bounce {
    from { transform: translateY(0); }
    to { transform: translateY(-15px); }
}

#options button {
    display: block;
    width: 180px;
    margin: 10px auto;
}

#options button.correct {
    background: #27ae60;
}

#options button.wrong {
    background: #e74c3c;
}

#result {
    font-weight: bold;
    font-size: 18px;
}

#finalResult {
    color: green;
    font-size: 23px;
    font-weight: bold;
}
</style>
</head>

<body>

<!-- HEADER -->

<div class="header">

    <div class="nav">
        <a href="module.php"><button>⬅</button></a>
        <a href="home.php"><button>➡</button></a>
    </div>

    <h1>🌈 Kids Color Learning 🎨</h1>

</div>

<p>Click a color to hear its name!</p>

<div class="container" id="colorContainer"></div>

<!-- QUIZ -->

<div class="quiz">

    <h2>🎮 Color Quiz</h2>

    <p><b>Question: <span id="qno">1</span>/10</b></p>

    <p><b>Score: <span id="score">0</span>/100</b></p>

    <p><b>Time Left: <span id="timer">30</span>s</b></p>

    <p><b>What color is this?</b></p>

    <div id="quizColor"></div>

    <div id="options"></div>

    <p id="result"></p>

    <button id="nextBtn" onclick="nextQuestion()">
        Next Question ➡
    </button>

    <div id="finalResult"></div>

    <button id="restartBtn" onclick="restartQuiz()" style="display:none;">
        🔄 Play Again
    </button>

</div>

<script>

/* COLORS */

const colors = [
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

/* DISPLAY COLOR BOXES */

const container = document.getElementById("colorContainer");

colors.forEach(c => {

    const div = document.createElement("div");

    div.className = "color-box";
    div.style.background = c.value;

    div.innerHTML = `
        <span style="font-size:40px">${c.icon}</span>
        <div class="color-name">${c.name}</div>
    `;

    div.onclick = () => speakColor(c.name);

    container.appendChild(div);

});

/* SPEECH */

function speakColor(color) {

    speechSynthesis.cancel();

    let speech = new SpeechSynthesisUtterance(
        "This is " + color + " color"
    );

    speechSynthesis.speak(speech);

}

/* QUIZ VARIABLES */

let currentColor;
let score = 0;
let questionCount = 0;
let timeLeft = 30;

const maxQuestions = 10;

let answered = false;
let quizFinished = false;
let timerInterval;

/* START TIMER */

function startTimer() {

    clearInterval(timerInterval);

    timeLeft = 30;

    document.getElementById("timer").innerText = timeLeft;

    timerInterval = setInterval(() => {

        if (answered || quizFinished) {
            clearInterval(timerInterval);
            return;
        }

        timeLeft--;

        document.getElementById("timer").innerText = timeLeft;

        if (timeLeft <= 0) {

            clearInterval(timerInterval);

            answered = true;

            document.getElementById("result").innerText =
                "⏰ Time's Up! Correct answer: " + currentColor.name;

            speakColor(currentColor.name);

            disableOptions();

        }

    }, 1000);

}

/* DISABLE OPTIONS */

function disableOptions() {

    let buttons = document.querySelectorAll("#options button");

    buttons.forEach(button => {

        if (button.innerText === currentColor.name) {
            button.classList.add("correct");
        }

        button.disabled = true;

    });

}

/* GENERATE QUIZ */

function generateQuiz() {

    if (questionCount >= maxQuestions) {
        finishQuiz();
        return;
    }

    answered = false;

    document.getElementById("result").innerText = "";

    questionCount++;

    document.getElementById("qno").innerText = questionCount;

    currentColor = colors[
        Math.floor(Math.random() * colors.length)
    ];

    document.getElementById("quizColor").style.background =
        currentColor.value;

    let options = new Set([currentColor.name]);

    while (options.size < 4) {

        let randomColor =
            colors[Math.floor(Math.random() * colors.length)];

        options.add(randomColor.name);

    }

    let arr = [...options].sort(() => Math.random() - 0.5);

    document.getElementById("options").innerHTML = "";

    arr.forEach(option => {

        let btn = document.createElement("button");

        btn.innerText = option;

        btn.onclick = () => checkAnswer(btn, option);

        document.getElementById("options").appendChild(btn);

    });

    startTimer();

}

/* CHECK ANSWER */

function checkAnswer(btn, answer) {

    if (answered || quizFinished) {
        return;
    }

    answered = true;

    clearInterval(timerInterval);

    let buttons = document.querySelectorAll("#options button");

    buttons.forEach(button => {

        if (button.innerText === currentColor.name) {
            button.classList.add("correct");
        } else if (button === btn) {
            button.classList.add("wrong");
        }

        button.disabled = true;

    });

    if (answer === currentColor.name) {

        score += 10;

        document.getElementById("result").innerText =
            "🎉 Correct Answer! +10 Marks";

        speakColor("Correct");

    } else {

        document.getElementById("result").innerText =
            "❌ Wrong! Correct answer is " + currentColor.name;

        speakColor("Wrong answer");

    }

    document.getElementById("score").innerText = score;

}

/* NEXT QUESTION */

function nextQuestion() {

    if (quizFinished) {
        return;
    }

    if (!answered) {

        alert("Please select an answer first!");

        return;

    }

    if (questionCount < maxQuestions) {

        generateQuiz();

    } else {

        finishQuiz();

    }

}

/* FINISH QUIZ */

function finishQuiz() {

    if (quizFinished) {
        return;
    }

    quizFinished = true;

    clearInterval(timerInterval);

    document.getElementById("quizColor").style.display = "none";

    document.getElementById("options").innerHTML = "";

    document.getElementById("result").innerText = "";

    document.getElementById("nextBtn").style.display = "none";

    document.getElementById("finalResult").innerText =
        "🎉 Quiz Finished! Final Score: " + score + " / 100";

    document.getElementById("restartBtn").style.display = "inline-block";

    speakColor("Quiz completed. Your final score is " + score);

    /* SAVE SCORE IN DATABASE */

    fetch("save_score.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },

        body:
            "score=" + score +
            "&total_questions=10" +
            "&quiz_name=Colours Quiz"

    })

    .then(response => response.text())

    .then(data => {

        alert(data);

    })

    .catch(error => {

        alert("Error saving score: " + error);

    });

}

/* RESTART QUIZ */

function restartQuiz() {

    score = 0;
    questionCount = 0;
    answered = false;
    quizFinished = false;

    clearInterval(timerInterval);

    document.getElementById("score").innerText = "0";

    document.getElementById("quizColor").style.display = "block";

    document.getElementById("finalResult").innerText = "";

    document.getElementById("nextBtn").style.display = "inline-block";

    document.getElementById("restartBtn").style.display = "none";

    generateQuiz();

}

/* START QUIZ */

generateQuiz();

</script>

</body>
</html>
