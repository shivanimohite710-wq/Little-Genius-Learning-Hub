
<?php
session_start();

include("db.php");

// Check whether user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: home.php");
    exit();
}

// Get logged-in username
$username = $_SESSION['user'];

// Find user ID using username
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");

if (!$stmt) {
    die("User query error: " . $conn->error);
}

$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found. Please login again.");
}

$user_id = $user['id'];


// ================= SAVE QUIZ SCORE =================

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['score']) &&
    isset($_POST['total'])) {

    $score = (int)$_POST['score'];
    $total = (int)$_POST['total'];

    $quiz_name = 'bodyparts';

    if ($score < 0 || $score > 100 || $total != 10) {
        http_response_code(400);
        exit("Invalid quiz score.");
    }

    $stmt = $conn->prepare(
        "INSERT INTO quiz_scores
        (user_id, quiz_name, score, total_questions)
        VALUES (?, ?, ?, ?)"
    );

    if (!$stmt) {
        http_response_code(500);
        exit("Insert query error: " . $conn->error);
    }

    $stmt->bind_param("isii", $user_id, $quiz_name, $score, $total);

    if (!$stmt->execute()) {
        http_response_code(500);
        exit("Score saving error: " . $stmt->error);
    }

    $stmt->close();
    exit("Score saved successfully.");
}


// ================= FETCH QUIZ HISTORY =================

$chart_data = [];

$stmt = $conn->prepare(
    "SELECT created_at, score
     FROM quiz_scores
     WHERE user_id = ? AND quiz_name = ?
     ORDER BY id ASC"
);

if (!$stmt) {
    die("History query error: " . $conn->error);
}

$quiz_name = 'bodyparts';

$stmt->bind_param("is", $user_id, $quiz_name);
$stmt->execute();

$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {

    $chart_data[] = [
        'date' => date('M d, H:i', strtotime($row['created_at'])),
        'score' => (int)$row['score']
    ];
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Learn Body Parts | Little Genius</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  body {
    font-family: 'Comic Sans MS', sans-serif;
    margin: 0;
    background-color: #f0f3ff;
    color: #333;
    text-align: center;
  }

  header {
    background-color: #6c5ce7;
    padding: 20px 0;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    position: relative;
  }

  header h1 {
    color: white;
    font-size: 36px;
    margin: 0;
  }

  .nav-btn {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    background: white;
    color: #6c5ce7;
    border: none;
    padding: 10px 15px;
    border-radius: 50%;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    text-decoration: none;
  }

  .nav-btn:hover {
    background: #e6e6e6;
  }

  nav {
    background-color: #a29bfe;
    display: flex;
    justify-content: center;
    gap: 30px;
    padding: 10px 0;
  }

  nav a {
    text-decoration: none;
    color: white;
    font-weight: bold;
    font-size: 18px;
    transition: 0.3s;
  }

  nav a:hover {
    text-decoration: underline;
  }

  .container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 0 20px;
  }

  .intro {
    background: linear-gradient(135deg, #dff9fb, #c7ecee);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
  }

  .intro h2 {
    color: #30336b;
    margin: 0 0 10px 0;
  }

  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
  }

  .card {
    background: white;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    cursor: pointer;
    border: 3px solid transparent;
  }

  .card:hover {
    transform: translateY(-5px) scale(1.03);
    border-color: #a29bfe;
    box-shadow: 0 10px 20px rgba(108, 92, 231, 0.2);
  }

  .card-icon {
    font-size: 60px;
    margin-bottom: 10px;
  }

  .card-name {
    font-size: 22px;
    color: #4834d4;
    font-weight: bold;
  }

  .quiz-section {
    background: #ffeaa7;
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    margin-bottom: 40px;
    position: relative;
  }

  .quiz-section h2 {
    color: #d35400;
    margin-bottom: 25px;
  }

  .quiz-question {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 20px;
  }

  .quiz-icon {
    font-size: 80px;
    margin-bottom: 20px;
    animation: pulse 1.5s infinite alternate;
  }

  @keyframes pulse {
    from { transform: scale(1); }
    to { transform: scale(1.1); }
  }

  .options-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    max-width: 500px;
    margin: 0 auto 20px;
  }

  .option-btn {
    background: white;
    border: 3px solid #ffbe76;
    border-radius: 15px;
    padding: 15px;
    font-size: 20px;
    font-weight: bold;
    color: #d35400;
    cursor: pointer;
    transition: 0.2s;
  }

  .option-btn:hover:not(:disabled) {
    background: #ffbe76;
    color: white;
    transform: translateY(-2px);
  }

  .option-btn:disabled {
    cursor: default;
  }

  .option-btn.correct {
    background-color: #2ecc71 !important;
    color: white !important;
    border-color: #27ae60 !important;
  }

  .option-btn.wrong {
    background-color: #ff7675 !important;
    color: white !important;
    border-color: #d63031 !important;
  }

  .quiz-stats {
    display: flex;
    justify-content: space-around;
    font-size: 20px;
    font-weight: bold;
    margin-top: 25px;
    background: rgba(255,255,255,0.5);
    padding: 10px;
    border-radius: 15px;
  }

  .btn {
    background: #ff7675;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 30px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 15px;
  }

  .btn:hover {
    background: #ff5252;
    transform: scale(1.05);
  }

  .chart-box {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 40px;
  }

  .chart-container {
    position: relative;
    height: 300px;
    width: 100%;
  }

  #confetti-canvas {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    pointer-events: none;
    z-index: 1000;
  }

  footer {
    background-color: #6c5ce7;
    color: white;
    padding: 20px 0;
    margin-top: 50px;
  }
</style>
</head>
<body>

<canvas id="confetti-canvas"></canvas>

<header>
  <a href="home.php" class="nav-btn">🏠</a>
  <h1>💪 Learn Human Body Parts 👀</h1>
</header>

<nav>
  <a href="home.php">Home</a>
  <a href="about.php">About</a>
  <a href="module.php">Modules</a>
  <a href="contact.php">Contact</a>
</nav>

<div class="container">

  <div class="intro">
    <h2>Let's Learn Body Parts! 🧑👧</h2>
    <p>Click on any card to see its picture, hear how it sounds, and learn about your body parts!</p>
  </div>

  <!-- Body Parts Grid -->
  <div class="grid">
    <div class="card" onclick="speakBodyPart('Head', 'Your head is where your brain sits, helping you think and feel!')">
      <div class="card-icon">🧠</div>
      <div class="card-name">Head</div>
    </div>
    <div class="card" onclick="speakBodyPart('Eyes', 'You use your eyes to see all the beautiful colors around you!')">
      <div class="card-icon">👀</div>
      <div class="card-name">Eyes</div>
    </div>
    <div class="card" onclick="speakBodyPart('Ears', 'Your ears help you listen to music, stories, and the voices of your friends!')">
      <div class="card-icon">👂</div>
      <div class="card-name">Ears</div>
    </div>
    <div class="card" onclick="speakBodyPart('Nose', 'Your nose helps you smell yummy food and sweet flowers!')">
      <div class="card-icon">👃</div>
      <div class="card-name">Nose</div>
    </div>
    <div class="card" onclick="speakBodyPart('Mouth', 'You use your mouth to eat delicious food, talk, and smile!')">
      <div class="card-icon">👄</div>
      <div class="card-name">Mouth</div>
    </div>
    <div class="card" onclick="speakBodyPart('Hands', 'Your hands help you write, draw, hold toys, and clap with joy!')">
      <div class="card-icon">🖐️</div>
      <div class="card-name">Hands</div>
    </div>
    <div class="card" onclick="speakBodyPart('Feet', 'Your feet help you walk, run, jump, and dance around!')">
      <div class="card-icon">🦶</div>
      <div class="card-name">Feet</div>
    </div>
    <div class="card" onclick="speakBodyPart('Shoulders', 'Your shoulders connect your arms to your body and help you carry a backpack!')">
      <div class="card-icon">💪</div>
      <div class="card-name">Shoulders</div>
    </div>
  </div>

  <!-- Interactive Quiz Box -->
  <div class="quiz-section">
    <h2>🎮 Body Parts Quiz Challenge</h2>
    
    <div id="quiz-intro">
      <p style="font-size: 20px;">Ready to test your knowledge? Click below to start the game! 🚀</p>
      <button class="btn" onclick="startQuiz()">Start Quiz Game</button>
    </div>

    <div id="quiz-content" style="display: none;">
      <div class="quiz-question" id="quiz-question-text">Which body part is this?</div>
      <div class="quiz-icon" id="quiz-question-icon">👀</div>
      
      <div class="options-container" id="options-container">
        <!-- Option buttons dynamically generated -->
      </div>
      
      <div id="quiz-feedback" style="font-size: 22px; font-weight: bold; margin-top: 15px; min-height: 30px;"></div>
      
      <div class="quiz-stats">
        <div>Score: <span id="quiz-score" style="color: #27ae60;">0</span> ⭐</div>
        <div>Time Left: <span id="quiz-timer" style="color: #e74c3c;">30</span>s ⏰</div>
        <div>Question: <span id="quiz-progress">1</span>/10 📝</div>
      </div>
      
      <button class="btn" id="next-btn" style="display: none;" onclick="nextQuestion()">Next Question ➡️</button>
      <button class="btn" id="save-btn" style="display: none; background-color: #2ecc71;" onclick="saveQuizScore()">Save Score 💾</button>
    </div>
  </div>

  <!-- Performance Progress Chart -->
  <div class="chart-box">
    <h2>📈 Your Progress History</h2>
    <div class="chart-container">
      <canvas id="progressChart"></canvas>
    </div>
  </div>

</div>

<footer>
  <p>🌈 Kids Learning System | Smart Learning for Little Minds 💖</p>
</footer>

<script>
// --- Pronunciation & Speech ---
function speakBodyPart(name, description) {
    window.speechSynthesis.cancel();
    
    let speechName = new SpeechSynthesisUtterance(name);
    speechName.rate = 0.8;
    speechName.pitch = 1.2;
    
    let speechDesc = new SpeechSynthesisUtterance(description);
    speechDesc.rate = 0.9;
    speechDesc.pitch = 1.1;
    
    window.speechSynthesis.speak(speechName);
    
    setTimeout(() => {
        window.speechSynthesis.speak(speechDesc);
    }, 1000);
}

// --- Quiz Logic ---
const quizData = [
  { name: 'Head', icon: '🧠' },
  { name: 'Eyes', icon: '👀' },
  { name: 'Ears', icon: '👂' },
  { name: 'Nose', icon: '👃' },
  { name: 'Mouth', icon: '👄' },
  { name: 'Hands', icon: '🖐️' },
  { name: 'Feet', icon: '🦶' },
  { name: 'Shoulders', icon: '💪' }
];

let score = 0;
let currentQuestionIndex = 0;
let quizQuestions = [];
let quizTimerInterval;
let timeLeft = 30;
let canAnswer = true;
let totalQuizQuestions = 10;

function startQuiz() {
    document.getElementById('quiz-intro').style.display = 'none';
    document.getElementById('quiz-content').style.display = 'block';
    
    score = 0;
    currentQuestionIndex = 0;
    document.getElementById('quiz-score').innerText = score;
    
    // Generate 10 random questions from quizData
    quizQuestions = [];
    for(let i = 0; i < totalQuizQuestions; i++) {
        let rand = quizData[Math.floor(Math.random() * quizData.length)];
        quizQuestions.push({
            correct: rand,
            options: generateOptions(rand.name)
        });
    }
    
    loadQuestion();
}

function generateOptions(correctName) {
    let opts = new Set();
    opts.add(correctName);
    while(opts.size < 4) {
        let randName = quizData[Math.floor(Math.random() * quizData.length)].name;
        opts.add(randName);
    }
    return Array.from(opts).sort(() => 0.5 - Math.random());
}

function loadQuestion() {
    clearInterval(quizTimerInterval);
    canAnswer = true;
    document.getElementById('next-btn').style.display = 'none';
    document.getElementById('save-btn').style.display = 'none';
    document.getElementById('quiz-feedback').innerText = '';
    
    let currentQ = quizQuestions[currentQuestionIndex];
    document.getElementById('quiz-question-icon').innerText = currentQ.correct.icon;
    document.getElementById('quiz-progress').innerText = currentQuestionIndex + 1;
    
    let optionsContainer = document.getElementById('options-container');
    optionsContainer.innerHTML = '';
    
    currentQ.options.forEach(opt => {
        let btn = document.createElement('button');
        btn.className = 'option-btn';
        btn.innerText = opt;
        btn.onclick = () => checkAnswer(btn, opt);
        optionsContainer.appendChild(btn);
    });
    
    startTimer();
    speakText("What body part is this?");
}

function startTimer() {
    timeLeft = 30;
    document.getElementById('quiz-timer').innerText = timeLeft;
    
    quizTimerInterval = setInterval(() => {
        timeLeft--;
        document.getElementById('quiz-timer').innerText = timeLeft;
        if(timeLeft <= 0) {
            clearInterval(quizTimerInterval);
            revealAnswers(false);
            document.getElementById('quiz-feedback').innerHTML = "<span style='color: #e74c3c;'>⏰ Time's Up!</span>";
            speakText("Oops, time is up!");
            showNextOrSave();
        }
    }, 1000);
}

function checkAnswer(selectedBtn, answer) {
    if(!canAnswer) return;
    canAnswer = false;
    clearInterval(quizTimerInterval);
    
    let currentQ = quizQuestions[currentQuestionIndex];
    let isCorrect = (answer === currentQ.correct.name);
    
    revealAnswers(isCorrect, selectedBtn);
    
    if(isCorrect) {
        score += 10;
        document.getElementById('quiz-score').innerText = score;
        document.getElementById('quiz-feedback').innerHTML = "<span style='color: #2ecc71;'>🎉 Correct! Outstanding!</span>";
        speakText("Correct! Well done!");
        triggerConfetti();
    } else {
        document.getElementById('quiz-feedback').innerHTML = `<span style='color: #e74c3c;'>❌ Try again! Correct was ${currentQ.correct.name}</span>`;
        speakText("Oops! Try again!");
    }
    
    showNextOrSave();
}

function revealAnswers(isCorrect, selectedBtn) {
    let currentQ = quizQuestions[currentQuestionIndex];
    let buttons = document.querySelectorAll('.option-btn');
    
    buttons.forEach(btn => {
        btn.disabled = true;
        if(btn.innerText === currentQ.correct.name) {
            btn.classList.add('correct');
        } else if(selectedBtn && btn === selectedBtn && !isCorrect) {
            btn.classList.add('wrong');
        }
    });
}

function showNextOrSave() {
    if(currentQuestionIndex < totalQuizQuestions - 1) {
        document.getElementById('next-btn').style.display = 'inline-block';
    } else {
        document.getElementById('save-btn').style.display = 'inline-block';
        speakText(`Quiz finished! You scored ${score} points!`);
    }
}

function nextQuestion() {
    currentQuestionIndex++;
    loadQuestion();
}

function saveQuizScore() {
    let formData = new FormData();
    formData.append('score', score);
formData.append('total', totalQuizQuestions);    
    fetch('bodyparts.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Reload page to update chart and total performance score
        window.location.reload();
    })
    .catch(error => {
        console.error('Error saving score:', error);
    });
}

function speakText(text) {
    window.speechSynthesis.cancel();
    let speech = new SpeechSynthesisUtterance(text);
    speech.rate = 0.9;
    speech.pitch = 1.2;
    window.speechSynthesis.speak(speech);
}

// --- Confetti ---
function triggerConfetti() {
    const canvas = document.getElementById('confetti-canvas');
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    
    let pieces = [];
    for(let i = 0; i < 75; i++) {
        pieces.push({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height - canvas.height,
            r: Math.random() * 6 + 4,
            d: Math.random() * canvas.height,
            color: `hsl(${Math.random() * 360}, 100%, 50%)`,
            tilt: Math.random() * 10 - 5
        });
    }
    
    let animationFrame;
    function draw() {
        ctx.clearRect(0,0,canvas.width,canvas.height);
        pieces.forEach(p => {
            ctx.beginPath();
            ctx.lineWidth = p.r;
            ctx.strokeStyle = p.color;
            ctx.moveTo(p.x + p.tilt + p.r/2, p.y);
            ctx.lineTo(p.x + p.tilt, p.y + p.tilt + p.r/2);
            ctx.stroke();
            
            p.y += Math.random() * 4 + 2;
            p.x += Math.sin(p.y/30);
        });
        
        let stillFalling = pieces.some(p => p.y < canvas.height);
        if(stillFalling) {
            animationFrame = requestAnimationFrame(draw);
        } else {
            cancelAnimationFrame(animationFrame);
            ctx.clearRect(0,0,canvas.width,canvas.height);
        }
    }
    draw();
}

// --- Progress Chart ---
const chartData = <?php echo json_encode($chart_data); ?>;
const ctx = document.getElementById('progressChart').getContext('2d');
const labels = chartData.map(item => item.date);
const scores = chartData.map(item => item.score);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Score History (Max 100)',
            data: scores,
            borderColor: '#6c5ce7',
            backgroundColor: 'rgba(108, 92, 231, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.3,
            pointBackgroundColor: '#ff7675',
            pointRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    stepSize: 10
                }
            }
        },
        plugins: {
            legend: {
                labels: {
                    font: {
                        family: 'Comic Sans MS',
                        size: 14
                    }
                }
            }
        }
    }
});
</script>

</body>
</html>