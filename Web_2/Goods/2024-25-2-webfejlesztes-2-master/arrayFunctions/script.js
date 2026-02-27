// push() example
function pushExample() {
    let arr = [1, 2, 3];
    arr.push(4);
    document.querySelector('#push-output').innerHTML = 'Output: ' + arr;
}

// pop() example
function popExample() {
    let arr = [1, 2, 3];
    let removed = arr.pop();
    document.querySelector('#pop-output').innerHTML = 'Output: ' + arr + '<br> Removed: ' + removed;
}

// shift() example
function shiftExample() {
    let arr = [1, 2, 3];
    let removed = arr.shift();
    document.querySelector('#shift-output').innerHTML = 'Output: ' + arr + '<br> Removed: ' + removed;
}

// unshift() example
function unshiftExample() {
    let arr = [2, 3];
    arr.unshift(1);
    document.querySelector('#unshift-output').innerHTML = 'Output: ' + arr;
}

// splice() example
function spliceExample() {
    let arr = [1, 2, 3, 4, 5];
    let removed = arr.splice(2, 1, 'a');
    document.querySelector('#splice-output').innerHTML = 'Output: ' + arr + '<br> Removed: ' + removed;
}

// slice() example
function sliceExample() {
    let arr = [1, 2, 3, 4, 5];
    let sliced = arr.slice(1, 3);
    document.querySelector('#slice-output').innerHTML = 'Output: ' + sliced;
}

// concat() example
function concatExample() {
    let arr1 = [1, 2];
    let arr2 = [3, 4];
    let combined = arr1.concat(arr2);
    document.querySelector('#concat-output').innerHTML = 'Output: ' + combined;
}

// map() example
function mapExample() {
    let arr = [1, 2, 3];
    let doubled = arr.map(x => x * 2);
    document.querySelector('#map-output').innerHTML = 'Output: ' + doubled;
}

// filter() example
function filterExample() {
    let arr = [1, 2, 3, 4];
    let filtered = arr.filter(x => x % 2 === 0);
    document.querySelector('#filter-output').innerHTML = 'Output: ' + filtered;
}

// reduce() example
function reduceExample() {
    let arr = [1, 2, 3, 4];
    let sum = arr.reduce((acc, curr) => acc + curr, 0);
    document.querySelector('#reduce-output').innerHTML = 'Output: ' + sum;
}

// find() example
function findExample() {
    let arr = [1, 2, 3, 4];
    let found = arr.find(x => x > 2);
    document.querySelector('#find-output').innerHTML = 'Output: ' + found;
}

// findIndex() example
function findIndexExample() {
    let arr = [1, 2, 3, 4];
    let index = arr.findIndex(x => x > 2);
    document.querySelector('#findIndex-output').innerHTML = 'Output: ' + index;
}

// forEach() example
function forEachExample() {
    let arr = [1, 2, 3];
    let output = '';
    arr.forEach(x => output += (x * 2) + ' ');
    document.querySelector('#forEach-output').innerHTML = 'Output: ' + output.trim();
}

// includes() example
function includesExample() {
    let arr = [1, 2, 3];
    let hasTwo = arr.includes(2);
    document.querySelector('#includes-output').innerHTML = 'Output: ' + hasTwo;
}

// indexOf() example
function indexOfExample() {
    let arr = [1, 2, 3];
    let indexOfTwo = arr.indexOf(2);
    document.querySelector('#indexOf-output').innerHTML = 'Output: ' + indexOfTwo;
}