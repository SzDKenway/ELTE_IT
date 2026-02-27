// Kép betöltése
let img = new Image()
// Helyesen: kép forrását beállítjuk (felhő)
img.src = "assets/cloud.png"

let cloudX = 128; // kezdeti felhőpozíció
let cloudY = 50;

img.onload = function () {
    animate(); // animáció indítása a kép betöltése után
}

function animate() {
    // Vászon törlése minden frame előtt
    CONTEXT.clearRect(0, 0, CANVAS.width, CANVAS.height)

    // Beállítjuk az alakzat körvonalának színét pirosra
    CONTEXT.strokeStyle = "red"
    // Beállítjuk az alakzat kitöltési színét sárgára
    CONTEXT.fillStyle = "yellow"
    // A körvonal vastagságát 5 pixelesre állítjuk
    CONTEXT.lineWidth = 5

    // Új útvonalat kezdünk
    CONTEXT.beginPath()
    // Kiindulási pont: (70, 200)
    CONTEXT.moveTo(70, 200)
    // Egyenes vonal (felfelé) (irány: ↑) (70, 200) → (70, 20)
    CONTEXT.lineTo(70,20)
    // Egyenes vonal (jobbra lefelé) (irány: ↘) (70, 20) → (250, 200)
    CONTEXT.lineTo(250,200)
    // (Ez a vonal most ki van kommentelve, tehát nem rajzolódik)
    // Egyenes vonal (balra) (irány: ←) (250, 200) → (20, 200)
    // CONTEXT.lineTo(20,200)
    // Befejezzük az útvonalat (automatikusan visszazár az első pontra) (irány: ↖)
    CONTEXT.closePath()
    // Kitöltjük az alakzatot sárgával
    CONTEXT.fill()
    // Kirajzoljuk a piros körvonalat
    CONTEXT.stroke()

    // Beállítjuk az új alakzat körvonalát zöldre
    CONTEXT.strokeStyle = "green"
    // A kitöltési színt narancssárgára állítjuk
    CONTEXT.fillStyle = "orange"
    // A körvonal vastagságát 10 pixelesre állítjuk
    CONTEXT.lineWidth = 10

    // Téglalap kirajzolása (72,200) bal felső sarokból kiindulva, 180 széles, 50 magas
    CONTEXT.beginPath()
    CONTEXT.fillRect(72,200,180,50)
    CONTEXT.strokeRect(72,200,180,50)

    // Új útvonal a kerekekhez
    CONTEXT.beginPath()
    CONTEXT.strokeStyle = "black"
    CONTEXT.fillStyle = "gray"
    // Első kerék: kör (irány: teljes kör)
    CONTEXT.arc(122,250,25,0,Math.PI*2)
    CONTEXT.fill()
    // Második kerék: kör (irány: teljes kör)
    CONTEXT.arc(202,250,25,0,Math.PI*2)
    CONTEXT.fill()
    CONTEXT.stroke()

    // Szöveg: "Helyzet? MÁV moments:"
    CONTEXT.fillStyle = "blue"
    CONTEXT.beginPath()
    CONTEXT.font = "70px Consolas"
    CONTEXT.fillText("Helyzet? MÁV moments:", 50,500, 1000)

    // Sínek: hosszú vízszintes fekete vonal
    CONTEXT.beginPath()
    CONTEXT.strokeStyle = "black"
    CONTEXT.lineWidth = 10
    // Vonal (irány: →) balról jobbra (0, 280) → (2600, 280)
    CONTEXT.moveTo(0, 280)
    CONTEXT.lineTo(2600, 280)
    CONTEXT.stroke()

    // Felhő pozíció frissítése
    cloudX += 2 //x tengelyhez 2 px hozzáadása, igy a felhő jobbra mozog
    if (cloudX > CANVAS.width) cloudX = -200 // ha a felhő elérte a vászon jobb szélét, akkor visszaállítjuk a bal szélre

    //  img       → maga a betöltött kép (cloud.png)
    //  cloudX    → x: vízszintes pozíció (bal széltől ennyi pixelre)
    //  50        → y: függőleges pozíció (felső széltől 50 pixelre)
    //  200       → szélesség: a kép 200 pixel széles lesz
    //  125       → magasság: a kép 125 pixel magas lesz

    // Kép kirajzolása
    CONTEXT.beginPath()
    CONTEXT.drawImage(img, cloudX, cloudY, 200, 125)
    CONTEXT.fill()  // Ez itt nem csinál semmit, mivel nincs útvonal

    // Következő frame kérése
    requestAnimationFrame(animate) // ez hivja meg a animate() függvényt újra 60 fps sebességgel
}
