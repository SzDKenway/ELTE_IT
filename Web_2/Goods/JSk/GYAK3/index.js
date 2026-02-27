

function carListClickHandler(kiscica) {
    console.log(kiscica)
}

function clickDelegateHandler() {
    this.classList.toggle("selected")
}


function createOwnElement(type,id,className,innerText) {
    let element = document.createElement(type)
    element.id = id
    element.className = className
    element.innerText = innerText

    return element
}

const carListDiv = document.querySelector("#carListDiv") //hivatkozom a html fájlban lévő carListDiv div-re

for (const key in cars) {

    let div = createOwnElement('div',key,"card","") //típus: div, id: az autó kulcsa (car1), class: card, szöveg: üres

    let element = document.createElement("p") //Létrehozunk egy új <p> elemet
    element.id = "" // nem adunk neki HTML id-t
    element.className = "id" // Hozzárendeljük a "id" nevű CSS osztályt
    element.innerText = cars[key].id // Ide kerül az autó tényleges id értéke (pl. 1)

    div.append(
        element, // fenti element (autó ID-vel)
        createOwnElement('p',"","brand",cars[key].brand),
        createOwnElement('p',"","model",cars[key].model),
        createOwnElement('p',"","year",cars[key].year),
        table = createOwnElement('table',"","rentals",""),
    )
    
    for (const rentalKey in cars[key].rentals) { //Ez a belső ciklus a cars[key].rentals tömbön megy végig. Minden rental objektum például ilyen lehet:
        let tr = document.createElement('tr') //új sor (egy bérléshez)
        for (const dataKey in data = cars[key].rentals[rentalKey]) { //végigmegy az egyes kulcsokon (pl. date, customer)
            let td = createOwnElement('td',"","",data[dataKey])
            tr.appendChild(td)
        }
        table.appendChild(tr)
    }
    
    carListDiv.appendChild(div)
}

carListDiv.addEventListener('click',carListClickHandler)

delegate(carListDiv,'click','tr',clickDelegateHandler)
