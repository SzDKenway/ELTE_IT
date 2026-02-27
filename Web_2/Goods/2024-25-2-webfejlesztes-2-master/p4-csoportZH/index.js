// Bevásárló lista elemek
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




function delegate(parent, type, selector, handler) {
    parent.addEventListener(type, function (event) {
        const targetElement = event.target.closest(selector);
        if (this.contains(targetElement)) handler.call(targetElement, event);
    });
}
