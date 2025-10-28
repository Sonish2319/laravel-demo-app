// Function to toggle the color inversion
function toggleInvert() {
    var body = document.body;
    // Toggle the invert filter
    if (body.style.filter === 'invert(1)') {
        body.style.filter = 'invert(0)';
    } else {
        body.style.filter = 'invert(1)';
    }
}