// ================= GLOBAL VARIABLES =================

let totalScore = 0;
let spellingScore = 0;
let gkScore = 0;
let matchScore = 0;

let currentSpellingIndex = 0;
let currentGKIndex = 0;
let currentMatchIndex = 0;

let spellingAnswered = false;
let gkAnswered = false;
let matchAnswered = false;


// ================= ANIMAL DATA =================

const petAnimals = [
    { name: "Dog", image: "Dog.png", soundType: "dog" },
    { name: "Cat", image: "Cat.jpeg", soundType: "cat" },
    { name: "Cow", image: "Cow.png", soundType: "cow" },
    { name: "Horse", image: "Horse.png", soundType: "horse" }
];

const wildAnimals = [
    { name: "Lion", image: "Lion.jpg", soundType: "lion" },
    { name: "Tiger", image: "Tiger.jpeg", soundType: "tiger" },
    { name: "Elephant", image: "Elephant.webp", soundType: "elephant" },
    { name: "Monkey", image: "Monkey.jpeg", soundType: "monkey" }
];


// ================= SPELLING QUESTIONS =================

const spellingQuestions = [
    { word: "LION", scrambled: "NOIL" },
    { word: "TIGER", scrambled: "GERTI" },
    { word: "MONKEY", scrambled: "YEKMON" },
    { word: "ELEPHANT", scrambled: "TNAHELPE" },
    { word: "GIRAFFE", scrambled: "EFFIRAG" }
];


// ================= GK QUESTIONS =================

const gkQuestions = [
    {
        question: "Which animal is called King of the Jungle?",
        options: ["Lion", "Tiger", "Elephant"],
        answer: "Lion"
    },
    {
        question: "Which animal has a trunk?",
        options: ["Giraffe", "Elephant", "Monkey"],
        answer: "Elephant"
    },
    {
        question: "Which animal barks?",
        options: ["Dog", "Cat", "Cow"],
        answer: "Dog"
    },
    {
        question: "Which animal meows?",
        options: ["Dog", "Cat", "Cow"],
        answer: "Cat"
    },
    {
        question: 'Which animal says "Moo"?',
        options: ["Sheep", "Cow", "Goat"],
        answer: "Cow"
    }
];


// ================= MATCH SOUND QUESTIONS =================

const matchQuestions = [
    { animal: "Dog", soundType: "dog" },
    { animal: "Cat", soundType: "cat" },
    { animal: "Cow", soundType: "cow" },
    { animal: "Lion", soundType: "lion" },
    { animal: "Horse", soundType: "horse" },
    { animal: "Tiger", soundType: "tiger" },
    { animal: "Elephant", soundType: "elephant" },
    { animal: "Monkey", soundType: "monkey" }
];


// ================= PAGE LOAD =================

document.addEventListener("DOMContentLoaded", function () {

    loadAnimals();

    loadSpellingQuestion();
    loadGKQuestion();
    loadMatchQuestion();

    document.getElementById("checkSpellingBtn")
        .addEventListener("click", checkSpelling);

    document.getElementById("nextSpellingBtn")
        .addEventListener("click", nextSpelling);

    document.getElementById("nextGKBtn")
        .addEventListener("click", nextGK);

    document.getElementById("playMatchBtn")
        .addEventListener("click", playMatchQuestion);

    document.getElementById("nextMatchBtn")
        .addEventListener("click", nextMatch);

    updateScoreDisplay();
});


// ================= LOAD ANIMAL CARDS =================

function loadAnimals() {

    const petContainer = document.getElementById("petContainer");
    const wildContainer = document.getElementById("wildContainer");

    petContainer.innerHTML = "";
    wildContainer.innerHTML = "";

    petAnimals.forEach(animal => {
        createAnimalCard(animal, petContainer);
    });

    wildAnimals.forEach(animal => {
        createAnimalCard(animal, wildContainer);
    });
}


function createAnimalCard(animal, container) {

    const card = document.createElement("div");
    card.className = "animal-card";

    const image = document.createElement("img");
    image.src = animal.image;
    image.alt = animal.name;

    image.onerror = function () {
        this.alt = animal.name + " image not found";
    };

    const heading = document.createElement("h3");
    heading.textContent = animal.name;

    const speakButton = document.createElement("button");
    speakButton.textContent = "🔊 Speak";

    speakButton.addEventListener("click", function () {
        speakAnimal(animal.name);
    });

    const soundButton = document.createElement("button");
    soundButton.textContent = "🎵 Sound";

    soundButton.addEventListener("click", function () {
        playSound(animal.soundType);
    });

    card.appendChild(image);
    card.appendChild(heading);
    card.appendChild(speakButton);
    card.appendChild(soundButton);

    container.appendChild(card);
}


// ================= SPEAK ANIMAL =================

function speakAnimal(animalName) {

    if (!("speechSynthesis" in window)) {
        alert("Speech is not supported by this browser.");
        return;
    }

    window.speechSynthesis.cancel();

    const speech = new SpeechSynthesisUtterance(animalName);

    speech.lang = "en-US";
    speech.rate = 0.8;

    window.speechSynthesis.speak(speech);
}


// ================= ANIMAL SOUND GENERATION =================

function playSound(soundType) {

    const AudioContextClass =
        window.AudioContext || window.webkitAudioContext;

    if (!AudioContextClass) {
        alert("Audio is not supported by this browser.");
        return;
    }

    const audioContext = new AudioContextClass();

    if (audioContext.state === "suspended") {
        audioContext.resume();
    }

    const now = audioContext.currentTime;

    function makeTone(start, duration, startFrequency, endFrequency) {

        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();

        oscillator.connect(gain);
        gain.connect(audioContext.destination);

        oscillator.frequency.setValueAtTime(startFrequency, start);
        oscillator.frequency.exponentialRampToValueAtTime(
            endFrequency,
            start + duration
        );

        gain.gain.setValueAtTime(0.3, start);
        gain.gain.exponentialRampToValueAtTime(
            0.01,
            start + duration
        );

        oscillator.start(start);
        oscillator.stop(start + duration);
    }

    switch (soundType.toLowerCase()) {

        case "dog":
            makeTone(now, 0.15, 600, 150);
            makeTone(now + 0.25, 0.15, 500, 100);
            break;

        case "cat":
            makeTone(now, 0.3, 400, 650);
            break;

        case "cow":
            makeTone(now, 0.6, 200, 100);
            break;

        case "horse":
            makeTone(now, 0.3, 350, 250);
            break;

        case "lion":
            makeTone(now, 0.8, 100, 50);
            break;

        case "tiger":
            makeTone(now, 0.5, 150, 80);
            break;

        case "elephant":
            makeTone(now, 0.8, 120, 60);
            break;

        case "monkey":
            makeTone(now, 0.15, 800, 300);
            makeTone(now + 0.2, 0.15, 900, 300);
            makeTone(now + 0.4, 0.15, 1000, 300);
            break;
    }

    setTimeout(function () {
        audioContext.close();
    }, 2000);
}


// ================= SPELLING QUIZ =================

function loadSpellingQuestion() {

    const question = spellingQuestions[currentSpellingIndex];

    document.getElementById("scrambledWord").textContent =
        question.scrambled;

    document.getElementById("spellingAnswer").value = "";

    document.getElementById("spellingResult").textContent = "";

    spellingAnswered = false;

    document.getElementById("checkSpellingBtn").disabled = false;
}


function checkSpelling() {

    if (spellingAnswered) {
        return;
    }

    const userAnswer = document.getElementById("spellingAnswer")
        .value.toUpperCase().trim();

    const correctAnswer = spellingQuestions[currentSpellingIndex].word;

    const result = document.getElementById("spellingResult");

    if (userAnswer === "") {
        result.textContent = "⚠️ Please enter an answer!";
        return;
    }

    spellingAnswered = true;

    if (userAnswer === correctAnswer) {

        result.textContent = "✅ Correct! Well Done!";

        spellingScore++;
        totalScore++;

    } else {

        result.textContent = "❌ Wrong! Correct answer: " + correctAnswer;
    }

    document.getElementById("checkSpellingBtn").disabled = true;

    updateScoreDisplay();
}


function nextSpelling() {

    currentSpellingIndex =
        (currentSpellingIndex + 1) % spellingQuestions.length;

    loadSpellingQuestion();
}


// ================= GK QUIZ =================

function loadGKQuestion() {

    const question = gkQuestions[currentGKIndex];

    document.getElementById("gkQuestion").textContent =
        question.question;

    const optionsContainer = document.getElementById("gkOptions");

    optionsContainer.innerHTML = "";

    question.options.forEach(option => {

        const button = document.createElement("button");

        button.className = "gk-btn";
        button.textContent = option;

        button.addEventListener("click", function () {
            checkGK(option, button);
        });

        optionsContainer.appendChild(button);
    });

    document.getElementById("gkResult").textContent = "";

    gkAnswered = false;
}


function checkGK(selectedAnswer, selectedButton) {

    if (gkAnswered) {
        return;
    }

    gkAnswered = true;

    const correctAnswer = gkQuestions[currentGKIndex].answer;

    const result = document.getElementById("gkResult");

    if (selectedAnswer === correctAnswer) {

        result.textContent = "✅ Correct Answer!";

        gkScore++;
        totalScore++;

    } else {

        result.textContent =
            "❌ Wrong! Correct answer: " + correctAnswer;
    }

    const buttons = document.querySelectorAll(".gk-btn");

    buttons.forEach(button => {
        button.disabled = true;
    });

    updateScoreDisplay();
}


function nextGK() {

    currentGKIndex =
        (currentGKIndex + 1) % gkQuestions.length;

    loadGKQuestion();
}


// ================= MATCH SOUND QUIZ =================

function loadMatchQuestion() {

    matchAnswered = false;

    document.getElementById("matchResult").textContent = "";

    const optionsContainer = document.getElementById("matchOptions");

    optionsContainer.innerHTML = "";

    const animals = [
        "Dog", "Cat", "Cow", "Horse",
        "Lion", "Tiger", "Elephant", "Monkey"
    ];

    animals.forEach(animal => {

        const button = document.createElement("button");

        button.className = "match-btn";
        button.textContent = animal;

        button.addEventListener("click", function () {
            checkMatch(animal);
        });

        optionsContainer.appendChild(button);
    });
}


function playMatchQuestion() {

    const question = matchQuestions[currentMatchIndex];

    playSound(question.soundType);
}


function checkMatch(selectedAnimal) {

    if (matchAnswered) {
        return;
    }

    matchAnswered = true;

    const correctAnimal = matchQuestions[currentMatchIndex].animal;

    const result = document.getElementById("matchResult");

    if (selectedAnimal === correctAnimal) {

        result.textContent = "✅ Correct! That's the right animal!";

        matchScore++;
        totalScore++;

    } else {

        result.textContent =
            "❌ Wrong! The correct answer is " + correctAnimal;
    }

    const buttons = document.querySelectorAll(".match-btn");

    buttons.forEach(button => {
        button.disabled = true;
    });

    updateScoreDisplay();
}


function nextMatch() {

    currentMatchIndex =
        (currentMatchIndex + 1) % matchQuestions.length;

    loadMatchQuestion();
}


// ================= SCORE MANAGEMENT =================

function updateScoreDisplay() {

    document.getElementById("totalScore").textContent = totalScore;

    document.getElementById("spellingScore").textContent = spellingScore;

    document.getElementById("gkScore").textContent = gkScore;

    document.getElementById("matchScore").textContent = matchScore;
}