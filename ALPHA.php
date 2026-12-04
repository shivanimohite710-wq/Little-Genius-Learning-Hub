<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Kids Learning System</title>
<style>
body {
    text-align: center;
    background-color: #fff8e1;
    font-family: 'Comic Sans MS';
}
h1 {
    background-color: #ff9800;
    color: white;
    padding: 15px;
}
.card {
    display: inline-block;
    background: #ffe0b2;
    padding: 20px;
    border-radius: 20px;
    margin: 10px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
}
img {
    width: 120px;
    height: 120px;
    border-radius: 15px;
}
button {
    margin-top: 8px;
    padding: 5px 10px;
    border: none;
    background-color: #ff9800;
    color: white;
    border-radius: 10px;
    cursor: pointer;
}
.quiz {
    margin-top: 40px;
    background-color: #fff3e0;
    padding: 20px;
    border-radius: 20px;
    width: 70%;
    margin-left: auto;
    margin-right: auto;
}
.option {
    margin: 10px;
    padding: 10px;
    display: inline-block;
    background-color: #ffe0b2;
    border-radius: 10px;
    cursor: pointer;
}
.option:hover {
    background-color: #ffcc80;
}
</style>
</head>
<body>

<h1>Kids Learning System - Alphabets</h1>

<?php
$alphabets = [
    "A" => ["Apple", "https://upload.wikimedia.org/wikipedia/commons/1/15/Red_Apple.jpg"],
    "B" => ["Ball", "https://upload.wikimedia.org/wikipedia/commons/3/3e/Soccerball.svg"],
    "C" => ["Cat", "https://upload.wikimedia.org/wikipedia/commons/3/3a/Cat03.jpg"],
    "D" => ["Dog", "https://upload.wikimedia.org/wikipedia/commons/6/6e/Golde33443.jpg"],
    "E" => ["Elephant", "https://upload.wikimedia.org/wikipedia/commons/3/37/African_Bush_Elephant.jpg"],
    "F" => ["Fish", "https://upload.wikimedia.org/wikipedia/commons/0/09/Goldfish3.jpg"]
];
?>

<h2>Learn Alphabets</h2>
<?php foreach ($alphabets as $letter => $data): ?>
<div class="card">
    <img src="<?php echo $data[1]; ?>" alt="<?php echo $data[0]; ?>">
    <h3><?php echo $letter; ?> for <?php echo $data[0]; ?></h3>
    <button onclick="speak('<?php echo $letter; ?> for <?php echo $data[0]; ?>')">🔊 Speak</button>
</div>
<?php endforeach; ?>

<!-- Quiz Section -->
<div class="quiz">
    <h2>Alphabet Quiz</h2>
    <h3 id="question"></h3>
    <div id="options"></div>
    <p id="result" style="font-weight:bold;color:#d84315;"></p>
    <button onclick="nextQuestion()">Next ➡</button>
<button onclick="finishQuiz()">Finish Quiz</button>
</div>

<script>
const data = {
    "A": ["Apple", "https://upload.wikimedia.org/wikipedia/commons/1/15/Red_Apple.jpg"],
    "B": ["Ball", "https://upload.wikimedia.org/wikipedia/commons/3/3e/Soccerball.svg"],
    "C": ["Cat", "https://upload.wikimedia.org/wikipedia/commons/3/3a/Cat03.jpg"],
    "D": ["Dog", "https://upload.wikimedia.org/wikipedia/commons/6/6e/Golde33443.jpg"],
    "E": ["Elephant", "https://upload.wikimedia.org/wikipedia/commons/3/37/African_Bush_Elephant.jpg"],
    "F": ["Fish", "https://upload.wikimedia.org/wikipedia/commons/0/09/Goldfish3.jpg"]
};

let keys = Object.keys(data);
let current = null;
let score = 0;
let totalQuestions = 0;
let answered = false;

function speak(text) {
    let utter = new SpeechSynthesisUtterance(text);
    utter.lang = "en-US";
    window.speechSynthesis.speak(utter);
}

function nextQuestion() {
    answered = false;
    document.getElementById("result").innerText = "";
    const rand = Math.floor(Math.random() * keys.length);
    current = keys[rand];
    totalQuestions++;
    const questionWord = data[current][0];
    document.getElementById("question").innerText = Which image shows "${questionWord}"?;

    let optKeys = [...keys].sort(() => 0.5 - Math.random()).slice(0, 3);
    if (!optKeys.includes(current)) optKeys[0] = current;
    optKeys = optKeys.sort(() => 0.5 - Math.random());

    const optDiv = document.getElementById("options");
    optDiv.innerHTML = "";
    optKeys.forEach(k => {
        let img = document.createElement("img");
        img.src = data[k][1];
        img.className = "option";
        img.onclick = () => checkAnswer(k);
        optDiv.appendChild(img);
    });
}

function checkAnswer(k) {
    if (answered) return;
    if (k === current) {
    answered = true;
    score++;
        document.getElementById("result").innerText = "🎉 Correct!";
        speak("Correct!");
    } else {
        document.getElementById("result").innerText = "❌ Wrong! Try again.";
        speak("Wrong! Try again.");
    }
}
function finishQuiz() {
    fetch("save_score.php", {
    method: "POST",
    headers: {
        "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "score=" + score +
          "&total_questions=" + totalQuestions +
          "&quiz_name=Alphabet Quiz"
})
.then(response => response.text())
.then(data => alert(data))
.catch(error => alert("Error saving score"));
}

window.onload = nextQuestion;
</script>

</body>
</html>