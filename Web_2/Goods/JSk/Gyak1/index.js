// I.
const GyumiNevLista = document.querySelector('#GyumiNevLista')
const GyumiNevInput = document.querySelector('#GyumiNevInput')
const GyumiHozzaadasButton = document.querySelector('#GyumiHozzaadasButton')

// II.
function GyumiNevListazo() {
    GyumiNevLista.innerText = " "
    for(const gyumi of gyumik) {
        // let li = document.createElement('li')
        console.log(gyumi)
        GyumiNevLista.innerHTML += '<li>' + gyumi + '</li>'
    }
}
GyumiNevListazo()

//Hozzádja a gyümölcsökhöz a GyumiNevInput értékét
function GyumiNevHozzaadas() {
    gyumik.push(GyumiNevInput.value)
    GyumiNevListazo()
}

// III.
GyumiHozzaadasButton.addEventListener('click', GyumiNevHozzaadas) 