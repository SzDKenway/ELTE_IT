const CANVAS = document.querySelector("CANVAS");
const CONTEXT = CANVAS.getContext('2d')
const SCORE_DIV = document.querySelector("#score")
const START_BUTTON = document.querySelector("button")
const START_DIV = document.querySelector("#start")

CANVAS.width = window.innerWidth;
CANVAS.height = window.innerHeight;

let dead = true;
let passed = 0;

let img = new Image()
img.src = "cloud.png"