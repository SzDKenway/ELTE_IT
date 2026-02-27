// Canvas és kontextus inicializálása
const CANVAS = document.querySelector("canvas");
const CONTEXT = CANVAS.getContext("2d");

// UI elemek (ha majd visszakapcsolod őket)
const SCORE_DIV = document.querySelector("#score");
const START_BUTTON = document.querySelector("button");
const START_DIV = document.querySelector("#start");

// Méretek beállítása
CANVAS.width = window.innerWidth;
CANVAS.height = window.innerHeight;

// Játékállapot változók
let dead = true;
let passed = 0;

// // Felhő kép és pozíció
// let cloudX = 0;
// let cloudY = 50;
// let cloudImg = new Image();
// cloudImg.src = "assets/cloud.png";

// // Ha a kép betöltődött, akkor indítjuk az animációt
// cloudImg.onload = function () {
//     animate(); // ezt majd script.js-ben definiáljuk
// };
