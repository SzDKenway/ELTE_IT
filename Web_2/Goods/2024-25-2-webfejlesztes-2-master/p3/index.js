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

const carListDiv = document.querySelector("#carListDiv")
for (const key in cars) {

    let div = createOwnElement('div',key,"card","")

    div.append(
        createOwnElement('p',"","brand",cars[key].brand),
        createOwnElement('p',"","brand",cars[key].model),
        createOwnElement('p',"","brand",cars[key].year),
        table = createOwnElement('table',"","rentals",""),
    )
    
    for (const rentalKey in cars[key].rentals) {
        let tr = document.createElement('tr')
        for (const dataKey in data = cars[key].rentals[rentalKey]) {
            let td = createOwnElement('td',"","",data[dataKey])
            tr.appendChild(td)
        }
        table.appendChild(tr)
    }
    
    carListDiv.appendChild(div)
}

carListDiv.addEventListener('click',carListClickHandler)

delegate(carListDiv,'click','tr',clickDelegateHandler)