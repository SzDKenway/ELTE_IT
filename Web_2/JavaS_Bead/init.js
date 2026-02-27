const SCREEN = document.querySelector('#screen')
const h1 = createElement("h1","mainTitle","")
const InputDiv = createElement("div","inputDiv")
const PlayerName = createElement("input","Player","","text")
const Difficulty = createElement("select", "difficulty")
const Startbutton = createElement("button","Start","play")
const DrawButton = createElement("button", "draw", "DRAW")
const Stats = createElement("div", "stats")
const TIMER = createElement("div", "timer")
const GameOver = createElement("div", "gameover")
const RestartButton = createElement("button", "restart", "Restart")
const ToolTipsDiv = createElement("div", "tooltipsdiv")

const h2 = createElement("h2", "ScoreBoardTitle")
const h2P = createElement("h2", "PointsTitle")
const SCOREStats = createElement("div", "scoreboardstats")

//divs 2nd screen
const GameStatsDIV = createElement("div", "gamestats")
const PointsDIV = createElement("div", "pointdiv")
const GridDIV = createElement("div", "griddiv")
const LeaderBDIV = createElement("div", "leaderbdiv")

const GridTable = createElement("table", "gridtable") 

const BackToMenuButton = createElement('button', 'BackToMenu', 'Back to Menu')
const Pointtable = createElement("ul", "pointtable")

let PlayerString = ""
let SelectedDif = "medium"
let time
let score = 0
let timeLenght
let board = []
let selectedTiles = [];

const IMAGE_PATH = 'assets/logos/';
