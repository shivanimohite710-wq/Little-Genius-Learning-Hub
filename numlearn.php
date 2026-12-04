<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Learn Numbers + Fun Quiz</title>

<style>
body {
  background: linear-gradient(135deg, #fff9c4, #ffccbc);
  font-family: 'Comic Sans MS', cursive;
  text-align: center;
  margin: 0;
}

/* ===== HEADER FIXED ===== */
header {
  background-color: #f48fb1;
  padding: 15px 20px;
  color: white;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

header h1 {
  font-size: 20px;
  margin: 0;
  flex: 1;
  text-align: center;
}

/* NAV BUTTONS */
.nav-buttons {
  display: flex;
  gap: 10px;
}

.nav-buttons a button {
  padding: 10px 14px;
  border: none;
  border-radius: 50%;
  background: white;
  color: #f48fb1;
  font-size: 16px;
  cursor: pointer;
  font-weight: bold;
  transition: 0.2s;
}

.nav-buttons a button:hover {
  background: #ffe0e6;
  transform: scale(1.1);
}

/* ===== NUMBER GRID ===== */
.numbers-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(70px, 1fr));
  gap: 10px;
  margin: 20px;
}

.number-card {
  background: #ffe0b2;
  border: 2px solid #ff9800;
  border-radius: 10px;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3em;
  cursor: pointer;
}

/* ===== BUTTONS ===== */
button {
  padding: 10px 20px;
  border: none;
  border-radius: 10px;
  background: #f06292;
  color: white;
  cursor: pointer;
  margin: 10px;
}

/* ===== QUIZ ===== */
.quiz-box {
  display: none;
  margin: 20px;
}

#finalScreen {
  display: none;
  background: white;
  padding: 20px;
  margin: 20px;
  border-radius: 15px;
  font-size: 22px;
}
</style>
</head>

<body>

<!-- ===== HEADER ===== -->
<header>

  <div class="nav-buttons">
    <a href="module.php"><button>⬅</button></a>
  </div>

  <h1>🎵 Learn Numbers + Fun Quiz 🎵</h1>

  <div class="nav-buttons">
    <a href="story.php"><button>➡</button></a>
  </div>

</header>

<!-- ===== MAIN BUTTONS ===== -->
<button onclick="showNumbers()">Learn Numbers</button>
<button onclick="startQuiz()">Start Quiz</button>

<!-- ===== NUMBERS ===== -->
<div id="numbersSection" class="numbers-container"></div>

<!-- ===== QUIZ ===== -->
<div class="quiz-box" id="quizBox">
  <h2>Count the images 👇</h2>

  <div id="imageContainer" style="font-size:2.5em"></div>
  <div id="options"></div>

  <h3 id="timer">Time: 15</h3>
  <h3 id="score">Score: 0</h3>
</div>

<!-- ===== FINAL SCREEN ===== -->
<div id="finalScreen">
  🎉 Quiz Finished 🎉
  <p id="finalScore"></p>
  <button onclick="startQuiz()">Restart Quiz 🔁</button>
</div>

<script>

/* ===== SETTINGS ===== */
const LEARN_MAX = 100;
const QUIZ_MAX = 15;

/* ===== LEARN NUMBERS ===== */
const numbersContainer = document.getElementById("numbersSection");

function showNumbers() {
  document.getElementById("quizBox").style.display = "none";
  document.getElementById("finalScreen").style.display = "none";

  numbersContainer.innerHTML = "";
  numbersContainer.style.display = "grid";

  for (let i = 1; i <= LEARN_MAX; i++) {
    let d = document.createElement("div");
    d.className = "number-card";
    d.innerText = i;
    d.onclick = () =>
      speechSynthesis.speak(new SpeechSynthesisUtterance(i));
    numbersContainer.appendChild(d);
  }
}

/* ===== QUIZ VARIABLES ===== */
let correctAnswer;
let score = 0;
let time = 15;
let timer = null;
let questionCount = 0;
const maxQuestions = 10;
let usedQuestions = [];

/* ===== START QUIZ ===== */
function startQuiz() {
  numbersContainer.style.display = "none";
  document.getElementById("finalScreen").style.display = "none";
  document.getElementById("quizBox").style.display = "block";

  score = 0;
  questionCount = 0;
  usedQuestions = [];

  document.getElementById("score").innerText = "Score: 0";

  nextQuestion();
}

/* ===== UNIQUE QUESTION (1–15) ===== */
function getUniqueNumber() {
  if (usedQuestions.length >= QUIZ_MAX) return null;

  let num;
  do {
    num = Math.floor(Math.random() * QUIZ_MAX) + 1;
  } while (usedQuestions.includes(num));

  usedQuestions.push(num);
  return num;
}

/* ===== NEXT QUESTION ===== */
function nextQuestion() {
  if (questionCount >= maxQuestions) {
    endQuiz();
    return;
  }

  questionCount++;

  clearInterval(timer);
  time = 15;
  document.getElementById("timer").innerText = "Time: " + time;

  let count = getUniqueNumber();
  if (count === null)
    count = Math.floor(Math.random() * QUIZ_MAX) + 1;

  correctAnswer = count;

  document.getElementById("imageContainer").innerText =
    "🍎 ".repeat(count);

  let options = [count, count + 1, count - 1, count + 2]
    .filter(n => n > 0 && n <= QUIZ_MAX);

  options = [...new Set(options)];
  options.sort(() => Math.random() - 0.5);

  let optDiv = document.getElementById("options");
  optDiv.innerHTML = "";

  options.forEach(o => {
    let b = document.createElement("button");
    b.innerText = o;
    b.onclick = () => checkAnswer(o);
    optDiv.appendChild(b);
  });

  startTimer();
}

/* ===== TIMER ===== */
function startTimer() {
  clearInterval(timer);

  timer = setInterval(() => {
    time--;
    document.getElementById("timer").innerText = "Time: " + time;

    if (time <= 0) {
      clearInterval(timer);
      setTimeout(nextQuestion, 800);
    }
  }, 1000);
}

/* ===== CHECK ANSWER ===== */
function checkAnswer(ans) {
  clearInterval(timer);

  if (ans === correctAnswer) {
    score++;
  }

  document.getElementById("score").innerText = "Score: " + score;

  setTimeout(nextQuestion, 800);
}

/* ===== END QUIZ ===== */
function endQuiz() {
  document.getElementById("quizBox").style.display = "none";
  document.getElementById("finalScreen").style.display = "block";

  document.getElementById("finalScore").innerText =
    "Your Score: " + score + " / " + maxQuestions;
}

</script>

</body>
</html>