const shoppingList = document.querySelector('#shoppingList');
const totalOriginalPriceElement = document.querySelector('#totalOriginalPrice');
const totalDiscountedPriceElement = document.querySelector('#totalDiscountedPrice');
const totalDiscountPercentageElement = document.querySelector('#totalDiscountPercentage');
const highestDiscountElement = document.querySelector('#highestDiscount');

// Sample shopping list with original and discounted prices
let items = [
    { id: 1, name: "Bread", category: "Bakery", originalPrice: 3.50, discountedPrice: 3.00 },
    { id: 2, name: "Milk", category: "Dairy", originalPrice: 2.80, discountedPrice: null },
    { id: 3, name: "Eggs", category: "Staples", originalPrice: 5.00, discountedPrice: 4.50 },
    { id: 4, name: "Cheese", category: "Dairy", originalPrice: 6.00, discountedPrice: 4.80 },
    { id: 5, name: "Apples", category: "Fruits", originalPrice: 4.00, discountedPrice: 3.00 },
    { id: 6, name: "Chicken", category: "Meat", originalPrice: 10.00, discountedPrice: null },
    { id: 7, name: "Rice", category: "Grains", originalPrice: 2.50, discountedPrice: 2.00 },
    { id: 8, name: "Pasta", category: "Grains", originalPrice: 3.20, discountedPrice: 2.50 },
    { id: 9, name: "Yogurt", category: "Dairy", originalPrice: 1.50, discountedPrice: 1.20 },
    { id: 10, name: "Salmon", category: "Seafood", originalPrice: 12.00, discountedPrice: 9.60 }
];

function createListItem(item) {
    const li = document.createElement('li')
    li.dataset.id = item.id

    const nameSpan = document.createElement('span')
    nameSpan.className = 'item-name'
    nameSpan.innerText = `${item.name} (${item.category})`

    const priceSpan = document.createElement('span')
    priceSpan.className = 'price'

    if (item.discountedPrice !== null) {
        const priceS = document.createElement('s')
        priceS.innerHTML = `$${item.originalPrice.toFixed(2)}`

        const discountedPriceSpan = document.createElement('span')
        discountedPriceSpan.className = 'discounted-price'
        discountedPriceSpan.innerText = `$${item.discountedPrice.toFixed(2)}`

        priceSpan.append(priceS,discountedPriceSpan)
    } else {
        priceSpan.innerText = `$${item.originalPrice.toFixed(2)}`
    }

    li.append(nameSpan, priceSpan);

    return li;
}

function renderList() {
    shoppingList.innerHTML = '';
    items.forEach(item => {
        shoppingList.appendChild(createListItem(item));
    });
    updateTotals();
}

// ToDo: Reduce example....
function updateTotals() {
    const totalOriginal = items.reduce((sum, item) => sum + item.originalPrice, 0);
    const totalDiscounted = items.reduce((sum, item) => sum + (item.discountedPrice || item.originalPrice), 0);
    const totalDiscount = ((totalOriginal - totalDiscounted) / totalOriginal) * 100;
    const highestDiscount = Math.max(...items.map(item => item.discountedPrice ? ((item.originalPrice - item.discountedPrice) / item.originalPrice) * 100 : 0));

    totalOriginalPriceElement.textContent = `Eredeti ár összesen: $${totalOriginal.toFixed(2)}`;
    totalDiscountedPriceElement.textContent = `Akciós ár összesen: $${totalDiscounted.toFixed(2)}`;
    totalDiscountPercentageElement.textContent = `Össz kedvezmény (%): ${totalDiscount.toFixed(2)}%`;
    highestDiscountElement.textContent = `Legmagasabb kedvezmény (%): ${highestDiscount.toFixed(2)}%`;
}

function toggleCrossItem(event) {
    const li = event.target.closest('li');
    if (li) {
        li.classList.toggle('crossed');
    }
}

function delegate(parent, type, selector, handler) {
    parent.addEventListener(type, function (event) {
        const targetElement = event.target.closest(selector);
        if (this.contains(targetElement)) handler.call(targetElement, event);
    });
}

delegate(shoppingList, 'click', 'li', toggleCrossItem);

renderList();
