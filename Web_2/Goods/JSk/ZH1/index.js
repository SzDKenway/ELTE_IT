const shoppingList = document.querySelector("#shoppingList")

function createOwnElement(type,id,className,innerText) {
    let element = document.createElement(type)
    element.id = id
    element.className = className
    element.innerText = innerText

    return element
}

const totalOriginalPrice = document.querySelector("#totalOriginalPrice")
const totalDiscountedPrice = document.querySelector("#totalDiscountedPrice")
const totalDiscountPercentage = document.querySelector("#totalDiscountPercentage")
const highestDiscount = document.querySelector("#highestDiscount")

let összeg = 0
let összeg2 = 0
let MaxKedv = 0



for (const item of items) {

    let li = createOwnElement("li", item.id, "", "")
    let span = createOwnElement("span", "", "item-name", `${item.name} (${item.category})`)
    let span1 = createOwnElement("span", "", "price", "")

    if (item.discountedPrice === null) {
        let s = createOwnElement("span", "", "", `$${item.originalPrice}`)
        span1.appendChild(s) //beleteszem a price spanbe
        összeg2 = összeg2 + item.originalPrice
    }
    else {
        let s = createOwnElement("s", "", "", `$${item.originalPrice}`)
        let span2 = createOwnElement("span", "", "discounted-price", ` $${item.discountedPrice}`)
        span1.append(s, span2)
        összeg2 = összeg2 + item.discountedPrice //akciós ár
        if (((item.originalPrice - item.discountedPrice) /item.originalPrice) * 100 > MaxKedv) {
            MaxKedv = ((item.originalPrice - item.discountedPrice) /item.originalPrice) * 100
        }
    }
    li.append(span, span1)
    shoppingList.appendChild(li)
    összeg = összeg + item.originalPrice //eredeti ár
    }
    
    // ((Összesített eredeti ár - Összesített akciós ár) / Összesített eredeti ár) * 100
    let kedvezmény = ((összeg - összeg2) / összeg) * 100

    totalOriginalPrice.innerText = "Eredeti ár összesen: $" + összeg.toFixed(2) // toFixed(2) -> 2 tizedesjegyig kerekít
    totalDiscountedPrice.innerText = "Akciós ár összesen: $" + összeg2.toFixed(2)
    totalDiscountPercentage.innerText = "Össz kedvezmény (%): " + kedvezmény.toFixed(2) + "%"
    highestDiscount.innerText = "Legmagasabb kedvezmény (%): " + MaxKedv.toFixed(2) + "%"

    function clickDelegateHandler() {
        this.classList.toggle("crossed")
    }

    delegate(shoppingList,'click','li',clickDelegateHandler)

function delegate(parent, type, selector, handler) { 
    parent.addEventListener(type, function (event) { // Ahol figyeljük az eseményt, TYPE: Esemény típusa (itt: "click")
        const targetElement = event.target.closest(selector); // SELECTOR: Melyik elemekre figyelünk (itt: "li")
        if (this.contains(targetElement)) handler.call(targetElement, event); // HANDLER: Mit csináljunk, ha rákattintanak (itt: clickDelegateHandler)
    });
}
