function cubeArray(array) {
    return array.map(num => num ** 3);
}
function sortAndReverseArray(array) {
    let sortedArray = array.slice().sort((a, b) => a - b);
    return sortedArray.reverse();
}
function findIndexOfElement(array, target) {
    return array.indexOf(target);
}
function processInput() {
    let arrayInput = document.getElementById('arrayInput').value;
    let targetNumber = parseInt(document.getElementById('targetNumber').value, 10);
    let array = arrayInput.split(',').map(num => parseInt(num.trim(), 10));
    let cubedArray = cubeArray(array);
    let sortedReversedArray = sortAndReverseArray(array);
    let indexOfElement = findIndexOfElement(array, targetNumber);
    document.getElementById('originalArray').textContent = array.join(', ');
    document.getElementById('cubedArray').textContent = cubedArray.join(', ');
    document.getElementById('sortedReversedArray').textContent = sortedReversedArray.join(', ');
    document.getElementById('indexOfElement').textContent = indexOfElement;
}