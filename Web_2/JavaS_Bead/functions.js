function createElement(type, id, value, inputType) {
    let element = document.createElement(type);
    element.setAttribute("id", id);
    if (value) element.innerHTML = value;
    if (inputType) element.type = inputType;
    return element;
}

function clearGrid() {
    GridTable.innerHTML = '';
    GridDIV.innerHTML = '';
    board = [];
}

function menuScreen() {
    clearGrid();
    SCREEN.innerHTML = '';
    h1.innerHTML = 'Merge JS Terminal';
    InputDiv.innerHTML = '';
    Difficulty.innerHTML = '';

    InputDiv.appendChild(createElement('label', "labelName", "Name"));
    InputDiv.appendChild(PlayerName);
    InputDiv.appendChild(createElement('label', "labelDifficult", "Difficulty"));
    InputDiv.appendChild(Difficulty);

    for (const DifOption in levels) {
        const option = createElement("option", `LevelDif_${DifOption}`, levels[DifOption].name);
        option.value = DifOption;
        Difficulty.appendChild(option);
    }

    InputDiv.appendChild(Startbutton);
    SCREEN.append(h1, InputDiv);
}

function PlayButton() {
    PlayerString = PlayerName.value;
    SelectedDif = Difficulty.value;
    GameScreen(PlayerString, SelectedDif);
    StartTime();
    PointsLoad();
}

function GameScreen(player, difficulty) {
    SCREEN.innerHTML = '';
    clearGrid();
    score = 0; 

    h1.innerHTML = 'WEB PROG EVOLUTION';
    h2.innerHTML = 'ScoreBoard';
    h2P.innerHTML = 'Points:';
    InputDiv.innerHTML = '';

    time = levels[difficulty].time;
    SCOREStats.innerHTML = `Name: ${player} Score: ${score.toString()}`;
    Stats.innerHTML = `Name: ${player}<br>Difficulty: ${difficulty}<br>Score: ${score.toString()}`;
    TIMER.textContent = `TIME : ${formatTime(time * 60)}`;

    PointsDIV.appendChild(h2P);
    LeaderBDIV.append(h2, SCOREStats);
    GameStatsDIV.append(h1, Stats, TIMER, DrawButton);
    SCREEN.append(GameStatsDIV, PointsDIV, GridDIV, LeaderBDIV);

    GenerateGrid(levels[difficulty].cols, levels[difficulty].rows);
    StarterRandoms();
}

function showLostOptions(message) {
    clearInterval(timeLenght);
    clearGrid();

    GameOver.innerHTML = `${message}<br>Your Score: ${score.toString()}`;
    SCREEN.innerHTML = '';
    SCREEN.append(h1, GameOver, RestartButton, BackToMenuButton);
}

function GenerateGrid(width, height) {
    board = [];
    GridTable.innerHTML = '';
    for (let y = 0; y < height; y++) {
        let tr = document.createElement('tr');
        for (let x = 0; x < width; x++) {
            let td = document.createElement('td');
            td.addEventListener('click', function() {
                handleTileClick(td);
            });
            tr.appendChild(td);
        }
        GridTable.appendChild(tr);
    }
    GridDIV.appendChild(GridTable);
}

function PointsLoad() {
    PointsDIV.innerHTML = ''; 
    PointsDIV.appendChild(h2P); 

    let validEvolutions = [];

    for (let i = 0; i < evolutions.length; i++) {
        if (SelectedDif === 'easy' && evolutions[i].difficulty === 'easy') {
            validEvolutions.push(evolutions[i]);
        } else if (SelectedDif === 'medium' && (evolutions[i].difficulty === 'easy' || evolutions[i].difficulty === 'medium')) {
            validEvolutions.push(evolutions[i]);
        } else if (SelectedDif === 'hard' && (evolutions[i].difficulty === 'easy' || evolutions[i].difficulty === 'medium' || evolutions[i].difficulty === 'hard')) {
            validEvolutions.push(evolutions[i]);
        }
    }

    for (let i = 0; i < validEvolutions.length; i++) {
        let listItem = document.createElement("li");
        listItem.textContent = validEvolutions[i].name + " * " + validEvolutions[i].points.toString();
        PointsDIV.appendChild(listItem);
    }
}

function DrawLanguage() {
    let validEvos = [];

    for (let i = 0; i < evolutions.length; i++) {
        if (SelectedDif === 'medium') {
            if (evolutions[i].difficulty === 'easy' || evolutions[i].difficulty === 'medium') {
                validEvos.push(evolutions[i]);
            }
        } else if (SelectedDif === 'hard') {
            validEvos.push(evolutions[i]);
        } else {
            if (evolutions[i].difficulty === SelectedDif) {
                validEvos.push(evolutions[i]);
            }
        }
    }

    let imageList = [];
    for (let i = 0; i < validEvos.length; i++) {
        let obj = {
            img: validEvos[i].steps[0].img,
            evoName: validEvos[i].name,
            step: validEvos[i].steps[0].step
        };
        imageList.push(obj);
    }

    let tableCells = GridTable.querySelectorAll('td');
    let emptyCells = [];

    for (let i = 0; i < tableCells.length; i++) {
        let cell = tableCells[i];
        let hasImage = cell.querySelector('img');
        if (!hasImage) {
            emptyCells.push(cell);
        }
    }

    if (emptyCells.length > 0) {
        let randomCell = emptyCells[Math.floor(Math.random() * emptyCells.length)];
        let randomImage = imageList[Math.floor(Math.random() * imageList.length)];

        let newImage = document.createElement('img');
        newImage.src = `assets/logos/${randomImage.img}`;
        newImage.setAttribute('data-evo', randomImage.evoName);
        newImage.setAttribute('data-step', randomImage.step);
        newImage.style.width = '100%';
        newImage.style.height = '100%';

        randomCell.appendChild(newImage);
    }
}

function StartTime() {
    clearInterval(timeLenght);
    let totalSeconds = time * 60;

    timeLenght = setInterval(function() {
        let minutes = Math.floor(totalSeconds / 60);
        let seconds = totalSeconds % 60;
        TIMER.textContent = "Time: " + minutes + ":" + seconds;
        if (totalSeconds <= 0) {
            clearInterval(timeLenght);
            showLostOptions("Time's up! GAME OVER!");
        }
        totalSeconds = totalSeconds - 1;
    }, 1000);
}

function formatTime(seconds) {
    let minutes = Math.floor(seconds / 60);
    let sec = seconds % 60;
    return minutes.toString().padStart(2, '0') + ":" + sec.toString();
}

function StarterRandoms() {
    let validEvolutions = [];
    for (let i = 0; i < evolutions.length; i++) {
        if (evolutions[i].difficulty === SelectedDif) {
            validEvolutions.push(evolutions[i]);
        }
    }

    let imagesToPlace = [];
    for (let i = 0; i < validEvolutions.length; i++) {
        let imgObject = {
            img: validEvolutions[i].steps[0].img,
            evoName: validEvolutions[i].name,
            step: validEvolutions[i].steps[0].step
        };
        imagesToPlace.push(imgObject);
    }

    let allCells = Array.from(GridTable.querySelectorAll('td'));
    allCells.sort(function() {
        return Math.random() - 0.5;
    });

    let placedImages = 0;
    let maxImages = levels[SelectedDif].rows;

    for (let i = 0; i < allCells.length; i++) {
        if (placedImages >= maxImages) {
            break;
        }

        let cell = allCells[i];
        if (!cell.querySelector('img')) {
            let randomImage = imagesToPlace[Math.floor(Math.random() * imagesToPlace.length)];
            let imgElement = document.createElement('img');
            imgElement.src = IMAGE_PATH + randomImage.img;
            imgElement.dataset.evo = randomImage.evoName;
            imgElement.dataset.step = randomImage.step;
            imgElement.style.width = "100%";
            imgElement.style.height = "100%";
            cell.appendChild(imgElement);
            placedImages++;
        }
    }
}

function handleTileClick(cell) {
    let imageInCell = cell.querySelector('img');

    if (!imageInCell) {
        let validEvos = [];
        for (let i = 0; i < evolutions.length; i++) {
            let currentDifficulty = evolutions[i].difficulty;
            if (SelectedDif === 'easy') {
                if (currentDifficulty === 'easy') {
                    validEvos.push(evolutions[i]);
                }
            }  else if (SelectedDif === 'medium') {
                    if (currentDifficulty === 'easy' || currentDifficulty === 'medium') {
                        validEvos.push(evolutions[i]);
                    }
            }
            else if (SelectedDif === 'hard') {
                if (currentDifficulty === 'easy' || currentDifficulty === 'medium' || currentDifficulty === 'hard') {
                    validEvos.push(evolutions[i]);
                }
            }
        }        

        if (validEvos.length > 0) {
            let randomEvo = validEvos[Math.floor(Math.random() * validEvos.length)];
            let stepData = randomEvo.steps[0];
            let newImage = document.createElement('img');
            newImage.src = `assets/logos/${stepData.img}`;
            newImage.setAttribute('data-evo', randomEvo.name);
            newImage.setAttribute('data-step', stepData.step);
            newImage.style.width = '100%';
            newImage.style.height = '100%';
            cell.appendChild(newImage);
        }
        return;
    }

    if (!cell.classList.contains('selected')) {
        cell.classList.add('selected');
        selectedTiles.push(cell);
    }

    if (selectedTiles.length === 2) {
        let firstCell = selectedTiles[0];
        let secondCell = selectedTiles[1];
        let firstImage = firstCell.querySelector('img');
        let secondImage = secondCell.querySelector('img');

        if (!firstImage || !secondImage) {
            for (let i = 0; i < selectedTiles.length; i++) {
                selectedTiles[i].classList.remove('selected');
            }
            selectedTiles = [];
            return;
        }

        let firstEvo = firstImage.getAttribute('data-evo');
        let secondEvo = secondImage.getAttribute('data-evo');
        let firstStep = firstImage.getAttribute('data-step');
        let secondStep = secondImage.getAttribute('data-step');

        if (firstEvo === secondEvo && firstStep === secondStep) {
            let currentStep = parseInt(firstStep);
            let evolutionData = null;
            for (let i = 0; i < evolutions.length; i++) {
                if (evolutions[i].name === firstEvo) {
                    evolutionData = evolutions[i];
                    break;
                }
            }
            if (currentStep === evolutionData.steps.length) {
                firstCell.removeChild(firstImage);
                secondCell.removeChild(secondImage);
                score += evolutionData.points;
            } else {
                let nextStepData = null;
                for (let i = 0; i < evolutionData.steps.length; i++) {
                    if (evolutionData.steps[i].step === currentStep + 1) {
                        nextStepData = evolutionData.steps[i];
                        break;
                    }
                }
                if (nextStepData) {
                    firstImage.src = IMAGE_PATH + nextStepData.img;
                    firstImage.dataset.step = nextStepData.step;
                    if (secondCell.contains(secondImage)) {
                        secondCell.removeChild(secondImage);
                    }
                    score = score + evolutionData.points;
                }
            }
            Stats.innerHTML = `Name: ${PlayerString}<br>Difficulty: ${SelectedDif}<br>Score: ${score.toString()}`;
        }

        for (let i = 0; i < selectedTiles.length; i++) {
            selectedTiles[i].classList.remove('selected');
        }
        selectedTiles = [];
    }
}