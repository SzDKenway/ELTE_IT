// I.
const gyumiNevLista = document.querySelector('#gyumiNevLista')
const gyumiNevInput = document.querySelector('#gyumiNevInput')
const gyumiHozzadasButton = document.querySelector('#gyumiHozzadasButton')
const gyumiHozzaadasError = document.querySelector('#gyumiHozzaadasError')

// II.
// Oldalbetöltéskor kilistázza a gyümölcsöket
function gyumiNevListazo() {
    // gyumiNevLista ürítése
    gyumiNevLista.innerText = " "
    for (const gyumi of gyumik) {
        // gyumiNevLista = gyumiNevLista + '<li>' + gyumi + '</li>'
        gyumiNevLista.innerHTML += '<li>' + gyumi + '</li>'
    }
    
}
gyumiNevListazo()

// Hozzáadja a gyümölcsökhöz a gyumiNevInput értékét
function gyumiNevHozzaadas() {
    let ujGyumi = gyumiNevInput.value.trim()
    if (ujGyumi !== "" && ujGyumi.length >= 3) {
        for (const gyumi of gyumik) {
            if(gyumi.toLowerCase() === ujGyumi.toLowerCase()){
                gyumiHozzaadasError.innerText = "A gyümölcs már szerepel a listában"
                return false
            }
        }
        gyumik.push(ujGyumi)
        gyumiNevListazo()
    } else {
        gyumiHozzaadasError.innerText = "A gyümölcs neve legalább 3 karakter hosszú kell legyen"
    }
    gyumiHozzaadasError.style.color = 'red'
    gyumiHozzaadasError.style.backgroundColor = 'pink'
}

// III.
gyumiHozzadasButton.addEventListener('click',gyumiNevHozzaadas)
