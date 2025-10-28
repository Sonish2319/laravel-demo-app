function getOrdinalSuffix(day) {
    if (day >= 11 && day <= 13) {
        return day + "th";
    }
    switch (day % 10) {
        case 1:
            return day + "st";
        case 2:
            return day + "nd";
        case 3:
            return day + "rd";
        default:
            return day + "th";
    }
}

function updateClock() {
    const now = new Date();
    const day = now.getDate();
    const month = now.toLocaleString("default", { month: "long" });
    const year = now.getFullYear();
    let hours = now.getHours();
    let minutes = now.getMinutes();
    let seconds = now.getSeconds();

    // Add leading zeros if needed
    minutes = minutes < 10 ? "0" + minutes : minutes;
    seconds = seconds < 10 ? "0" + seconds : seconds;

    // Convert to 12-hour format and determine AM/PM
    const period = hours >= 12 ? "P.M." : "A.M.";
    hours = hours % 12;
    hours = hours ? hours : 12; // Adjust 0 to 12 for 12-hour format

    // Format the date and time with seconds
    // const timeString = `${getOrdinalSuffix(
    //     day
    // )} ${month} ${year}, ${hours}:${minutes}:${seconds} ${period}`;
    const timeString = `${hours}:${minutes}:${seconds} ${period}`;
    document.getElementById("time").textContent = timeString;
}

// Update the clock every second
setInterval(updateClock, 1000);

// Initial call to display the clock immediately
updateClock();
