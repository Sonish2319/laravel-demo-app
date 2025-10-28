function toggleAnswer(answerId, toggleId) {
    var answer = document.getElementById(answerId);
    var toggle = document.getElementById(toggleId);
    if (answer.classList.contains('expanded')) {
        answer.classList.remove('expanded');
        toggle.textContent = "+";
    } else {
        answer.classList.add('expanded');
        toggle.textContent = "-";
    }
}